<?php
declare(strict_types=1);
// CLI: validate and write a new, immutable release file. No in-place overwrite.
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
if($argc!==3){fwrite(STDERR,"Usage: php tests/studio-release.php input.json /private/path/release.json\n");exit(2);}
try{
 $raw=file_get_contents($argv[1],false,null,0,Unentangled\StudioValidator::MAX_BYTES+1);
 if(!is_string($raw)||strlen($raw)>Unentangled\StudioValidator::MAX_BYTES)throw new RuntimeException('Invalid input size');
 $b=json_decode($raw,true,128,JSON_THROW_ON_ERROR);$v=(new Unentangled\StudioValidator())->validate($b);
 if(!$v['valid'])throw new RuntimeException(implode("\n",$v['errors']));
 $target=$argv[2];$parent=realpath(dirname($target));$web=realpath(dirname(__DIR__));
 if($parent===false||$parent===$web||str_starts_with($parent,$web.DIRECTORY_SEPARATOR))throw new RuntimeException('Choose an existing private directory outside the webroot');
 $mask=umask(0077);
 try{$h=fopen($target,'xb');if(!$h)throw new RuntimeException('Release already exists or path is not writable');
  try{if(fwrite($h,$raw)!==strlen($raw))throw new RuntimeException('Incomplete write');}catch(Throwable $e){fclose($h);unlink($target);throw $e;}fclose($h);
 }finally{umask($mask);}
 echo "Validated release: ".$target."\nSet UNENTANGLED_CONTENT_BUNDLE to this file to activate it.\n";
}catch(Throwable $e){fwrite(STDERR,$e->getMessage()."\n");exit(1);}
