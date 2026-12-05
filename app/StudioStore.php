<?php
declare(strict_types=1);
namespace Unentangled;
/** Shared editor draft, optimistic revision, private atomic file. */
final class StudioStore {
    private const PREFIX="<?php http_response_code(404); exit; __halt_compiler();\n";
    private string $dir;
    public function __construct(?string $dir=null){
        $this->dir=$dir ?? (getenv('UNENTANGLED_STUDIO_DIR') ?: __DIR__.'/storage/studio');
        if(!is_dir($this->dir)&&!@mkdir($this->dir,0700,true)&&!is_dir($this->dir))throw new \RuntimeException('Studio-Speicher nicht verfügbar');
        if(!is_writable($this->dir))throw new \RuntimeException('Studio-Speicher nicht beschreibbar');
    }
    private function lock(callable $fn): mixed {
        $h=fopen($this->dir.'/studio-lock.php','c+b');
        if(!$h)throw new \RuntimeException('Studio-Sperre nicht verfügbar');
        try{if(!flock($h,LOCK_EX))throw new \RuntimeException('Studio-Sperre fehlgeschlagen');return $fn();}finally{flock($h,LOCK_UN);fclose($h);}
    }
    private function read(string $name,?array $fallback=null): ?array {
        $p=$this->dir.'/'.$name.'.php';if(!is_file($p))return $fallback;
        $raw=file_get_contents($p);
        if(!is_string($raw)||!str_starts_with($raw,self::PREFIX))throw new \RuntimeException('Ungültiger Studio-Speicher');
        return json_decode(substr($raw,strlen(self::PREFIX)),true,128,JSON_THROW_ON_ERROR);
    }
    private function write(string $name,array $data): void {
        $p=$this->dir.'/'.$name.'.php';$tmp=$this->dir.'/tmp-'.bin2hex(random_bytes(16)).'.php';
        $raw=self::PREFIX.json_encode($data,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE);$mask=umask(0077);
        try{if(file_put_contents($tmp,$raw)!==strlen($raw)||!rename($tmp,$p))throw new \RuntimeException('Studio-Speicherung fehlgeschlagen');}
        finally{umask($mask);if(is_file($tmp))unlink($tmp);}
    }
    public function load(): array {return $this->lock(fn()=>$this->read('draft',['revision'=>0,'bundle'=>(new ContentRepository())->bundle()]));}
    public function save(array $bundle,int $revision): array {
        return $this->lock(function()use($bundle,$revision){
            $old=$this->read('draft',['revision'=>0]);
            if($old['revision']!==$revision)throw new \DomainException('Der Entwurf wurde inzwischen geändert. Exportiere deine lokale Fassung und lade neu.');
            $next=['revision'=>$revision+1,'bundle'=>$bundle];$this->write('draft',$next);return $next;
        });
    }
    public function allowLogin(): bool {
        return $this->lock(function(){
            $a=$this->read('attempts',['start'=>time(),'count'=>0]);
            if(time()-$a['start']>=600)$a=['start'=>time(),'count'=>0];
            if($a['count']>=15)return false;
            $a['count']++;$this->write('attempts',$a);return true;
        });
    }
}
