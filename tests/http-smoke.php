<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$base = $argv[1] ?? 'http://127.0.0.1:8080';
$cookie = '';
function req(string $path, ?array $body=null, string $csrf=''): array {
    global $base, $cookie;
    $headers = ['Accept: application/json'];
    if ($cookie !== '') $headers[] = 'Cookie: '.$cookie;
    $opts = ['method'=>$body===null?'GET':'POST','ignore_errors'=>true,'timeout'=>5];
    if ($body!==null) {
        $headers[]='Content-Type: application/json'; $headers[]='X-CSRF-Token: '.$csrf;
        $opts['content']=json_encode($body,JSON_THROW_ON_ERROR);
    }
    $opts['header']=implode("\r\n",$headers);
    $response=file_get_contents($base.$path,false,stream_context_create(['http'=>$opts]));
    $status=(int)explode(' ',$http_response_header[0] ?? 'HTTP/1.1 0')[1];
    foreach($http_response_header ?? [] as $h) if (stripos($h,'Set-Cookie: ')===0) $cookie=explode(';',substr($h,12))[0];
    return [$status,$response];
}
function expect(bool $ok,string $label): void { if(!$ok)throw new RuntimeException($label); }
[$code,$html]=req('/');expect($code===200 && str_contains($html,'0.3 · PSYCHOLOGICAL ENGINE'),'index');
[$code,$raw]=req('/api/game.php');expect($code===200,'GET');
$d=json_decode($raw,true,512,JSON_THROW_ON_ERROR);$revision=$d['state']['revision'];$csrf=$d['csrf'];
expect(count($d['state']['objects'])===4,'objects');
expect($d['state']['debrief']===null && !isset($d['state']['npc']) && !isset($d['state']['history']),'privacy before ending');
[$code]=req('/api/game.php',['type'=>'inspect','id'=>'computer','revision'=>$revision]);expect($code===403,'CSRF');
[$code,$raw]=req('/api/game.php',['type'=>'inspect','id'=>'computer','revision'=>$revision],$csrf);expect($code===200,'inspect');
$d=json_decode($raw,true,512,JSON_THROW_ON_ERROR);expect(count($d['state']['clues'][0]['detail'])===3,'detail');
[$code]=req('/api/game.php',['type'=>'inspect','id'=>'folder','revision'=>$revision],$csrf);expect($code===409,'stale revision');
[$code,$raw]=req('/api/game.php',['type'=>'leave','revision'=>$d['state']['revision']],$csrf);expect($code===200,'leave');
$ended=json_decode($raw,true)['state'];expect($ended['ending']==='Unterbrechung','exit');expect(is_array($ended['debrief']) && !isset($ended['npc']),'debrief privacy');
foreach(['/app/GameEngine.php','/content/office.php','/tests/smoke.php','/.git/config','/docs/architecture.md'] as $path){[$code]=req($path);expect($code===404||$code===403,'private path '.$path);}
foreach(['/assets/js/game.js','/assets/js/scene.js','/assets/js/audio.js','/assets/js/preferences.js','/assets/svg/office.svg','/assets/svg/alex.svg','/assets/svg/alex-reflective.svg','/assets/svg/alex-tense.svg'] as $path){[$code]=req($path);expect($code===200,'asset '.$path);}
echo "HTTP smoke tests passed\n";
