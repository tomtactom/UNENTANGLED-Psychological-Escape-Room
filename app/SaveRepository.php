<?php
declare(strict_types=1);
namespace Unentangled;

/** Opaque bearer cookie, hashed filename, bounded retention, atomic writes under a shard lock.
 * PHP envelope prevents direct execution from printing private data; deny web access as well.
 */
final class SaveRepository {
    public const TTL=7776000;
    private const PREFIX="<?php http_response_code(404); exit; __halt_compiler();\n";
    private string $directory;
    public function __construct(?string $directory=null){
        $this->directory=$directory ?? (getenv('UNENTANGLED_SAVE_DIR') ?: __DIR__.'/storage');
        $release=getenv('UNENTANGLED_CONTENT_BUNDLE');
        if($directory===null&&$release!==false&&$release!==''){
            $digest=hash_file('sha256',$release);
            if($digest===false)throw new \RuntimeException('Content release unavailable');
            $this->directory.='/release-'.$digest;
        }
        if(!is_dir($this->directory)&&!@mkdir($this->directory,0700,true)&&!is_dir($this->directory))throw new \RuntimeException('Save directory unavailable');
        if(!is_writable($this->directory))throw new \RuntimeException('Save directory not writable');
    }
    public static function validToken(mixed $token): bool {return is_string($token)&&preg_match('/^[a-f0-9]{64}$/D',$token)===1;}
    private function locked(string $hash,callable $fn): mixed {
        $lock=fopen($this->directory.'/lock-'.substr($hash,0,2).'.php','c+b');
        if(!$lock)throw new \RuntimeException('Save lock unavailable');
        try{
            if(!flock($lock,LOCK_EX))throw new \RuntimeException('Save lock failed');
            return $fn($this->directory.'/save-'.$hash.'.php');
        }finally{flock($lock,LOCK_UN);fclose($lock);}
    }
    private function read(string $path): ?array {
        clearstatcache(true,$path);
        if(!is_file($path))return null;
        if(filemtime($path)<time()-self::TTL){if(!unlink($path))throw new \RuntimeException('Expired save cleanup failed');return null;}
        $raw=file_get_contents($path);
        if(!is_string($raw)||!str_starts_with($raw,self::PREFIX))throw new \RuntimeException('Save format invalid');
        $state=json_decode(substr($raw,strlen(self::PREFIX)),true,512,JSON_THROW_ON_ERROR);
        if(!is_array($state)||($state['version'] ?? null)!==1)throw new \RuntimeException('Unsupported campaign save');
        return $state;
    }
    private function write(string $path,array $state): void {
        $tmp=$this->directory.'/tmp-'.bin2hex(random_bytes(16)).'.php';
        $bytes=self::PREFIX.json_encode($state,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_PRESERVE_ZERO_FRACTION);
        try{
            $previousMask=umask(0077);
            try{
                if(file_put_contents($tmp,$bytes,LOCK_EX)!==strlen($bytes))throw new \RuntimeException('Save write failed');
            }finally{umask($previousMask);}
            if(!rename($tmp,$path))throw new \RuntimeException('Save replace failed');
        }finally{if(is_file($tmp))@unlink($tmp);}
    }
    /** Callback receives saved state or null, returns [stateToPersistOrNull, response]. */
    public function transact(string $token,callable $fn): mixed {
        if(!self::validToken($token))throw new \InvalidArgumentException('Invalid save token');
        return $this->locked(hash('sha256',$token),function($path)use($fn){
            [$next,$response]=$fn($this->read($path));
            if($next!==null)$this->write($path,$next);
            return $response;
        });
    }
    public function purgeExpired(): int {
        $removed=0;
        foreach(glob($this->directory.'/save-*.php') ?: [] as $path){
            if(!preg_match('/^save-([a-f0-9]{64})\.php$/D',basename($path),$m))continue;
            $removed+=$this->locked($m[1],function($file){
                clearstatcache(true,$file);
                return is_file($file)&&filemtime($file)<time()-self::TTL&&unlink($file)?1:0;
            });
        }
        return $removed;
    }
}
