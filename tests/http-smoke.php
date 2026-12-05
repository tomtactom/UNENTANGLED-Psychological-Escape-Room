<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$base = $argv[1] ?? 'http://127.0.0.1:8080';
$cookies = [];
function req(string $path, ?array $body=null, string $csrf=''): array {
    global $base, $cookies;
    $headers = ['Accept: application/json'];
    if ($cookies) $headers[] = 'Cookie: '.implode('; ',array_map(fn($k,$v)=>$k.'='.$v,array_keys($cookies),array_values($cookies)));
    $opts = ['method'=>$body===null?'GET':'POST','ignore_errors'=>true,'timeout'=>5];
    if ($body!==null) {
        $headers[]='Content-Type: application/json'; $headers[]='X-CSRF-Token: '.$csrf;
        $opts['content']=json_encode($body,JSON_THROW_ON_ERROR);
    }
    $opts['header']=implode("\r\n",$headers);
    $response=file_get_contents($base.$path,false,stream_context_create(['http'=>$opts]));
    $status=(int)explode(' ',$http_response_header[0] ?? 'HTTP/1.1 0')[1];
    foreach($http_response_header ?? [] as $h) if (stripos($h,'Set-Cookie: ')===0) {[$k,$v]=explode('=',explode(';',substr($h,12))[0],2);$cookies[$k]=$v;}
    return [$status,$response];
}
function expect(bool $ok,string $label): void { if(!$ok)throw new RuntimeException($label); }
[$code,$html]=req('/');expect($code===200 && str_contains($html,'0.9 · THE SEVENTH WINDOW'),'index');
[$code,$raw]=req('/api/game.php');expect($code===200,'GET');
$d=json_decode($raw,true,512,JSON_THROW_ON_ERROR);$revision=$d['state']['revision'];$csrf=$d['csrf'];
expect($d['state']['mode']==='lobby'&&count($d['state']['campaign']['rooms'])===6,'lobby');
expect($d['state']['campaign']['archive']['found']===0&&!$d['state']['campaign']['archive']['available'],'archive locked');
expect(isset($cookies['UNENTANGLED_SAVE']),'persistent cookie');
[$code]=req('/api/game.php',['type'=>'enter','id'=>'party','revision'=>$revision],$csrf);expect($code===422,'locked room');
[$code,$raw]=req('/api/game.php',['type'=>'enter','id'=>'office','revision'=>$revision],$csrf);expect($code===200,'enter');
$d=json_decode($raw,true,512,JSON_THROW_ON_ERROR);$revision=$d['state']['revision'];
expect(count($d['state']['objects'])===4,'objects');
expect($d['state']['canPause'],'pause available');
[$code,$raw]=req('/api/game.php',['type'=>'pause','revision'=>$revision],$csrf);expect($code===200,'pause');
$d=json_decode($raw,true,512,JSON_THROW_ON_ERROR);$revision=$d['state']['revision'];
expect(in_array('npc_offer',array_column($d['state']['choices'],'id'),true),'autonomous offer');
expect(!isset($d['state']['decision'])&&!isset($d['state']['seed'])&&!isset($d['state']['learning']),'utility privacy');
expect($d['state']['debrief']===null && !isset($d['state']['npc']) && !isset($d['state']['history']),'privacy before ending');
[$code]=req('/api/game.php',['type'=>'inspect','id'=>'computer','revision'=>$revision]);expect($code===403,'CSRF');
[$code,$raw]=req('/api/game.php',['type'=>'inspect','id'=>'computer','revision'=>$revision],$csrf);expect($code===200,'inspect');
$d=json_decode($raw,true,512,JSON_THROW_ON_ERROR);expect(count($d['state']['clues'][0]['detail'])===3,'detail');
[$code]=req('/api/game.php',['type'=>'inspect','id'=>'folder','revision'=>$revision],$csrf);expect($code===409,'stale revision');
foreach(['folder','calendar','note'] as $id){[$code,$raw]=req('/api/game.php',['type'=>'inspect','id'=>$id,'revision'=>$d['state']['revision']],$csrf);expect($code===200,'inspect '.$id);$d=json_decode($raw,true);}
expect(isset($d['state']['puzzles'][0]['challenge'])&&!isset($d['state']['puzzles'][0]['challenge']['answer']),'public puzzle hides answer');
[$code]=req('/api/game.php',['type'=>'combine','id'=>'responsibility','revision'=>$d['state']['revision']],$csrf);expect($code===422,'legacy bypass rejected');
[$code,$raw]=req('/api/game.php',['type'=>'solve','id'=>json_encode(['puzzle'=>'responsibility','answer'=>['calendar','agreement']]),'revision'=>$d['state']['revision']],$csrf);expect($code===200,'wrong attempt');$d=json_decode($raw,true);
expect(!$d['state']['investigation']['solved'],'wrong answer does not unlock');
[$code,$raw]=req('/api/game.php',['type'=>'compare','id'=>'plan:done','revision'=>$d['state']['revision']],$csrf);expect($code===200,'compare');$d=json_decode($raw,true);
[$code,$raw]=req('/api/game.php',['type'=>'solve','id'=>json_encode(['puzzle'=>'responsibility','answer'=>['plan','done']]),'revision'=>$d['state']['revision']],$csrf);expect($code===200,'correct answer');$d=json_decode($raw,true);
expect($d['state']['investigation']['solved']&&$d['state']['campaign']['archive']['found']===1,'trace earned');
[$code,$raw]=req('/api/game.php',['type'=>'leave','revision'=>$d['state']['revision']],$csrf);expect($code===200,'leave');
$ended=json_decode($raw,true)['state'];expect($ended['ending']==='Unterbrechung','exit');expect(is_array($ended['debrief']) && !isset($ended['npc']),'debrief privacy');
$save=$cookies['UNENTANGLED_SAVE'];$cookies=['UNENTANGLED_SAVE'=>$save];
[$code,$raw]=req('/api/game.php');expect($code===200,'new session with save');
$d=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
expect($d['state']['ending']==='Unterbrechung'&&$d['state']['campaign']['completed']===1,'restored across sessions');
$csrf=$d['csrf'];$revision=$d['state']['revision'];
[$code,$raw]=req('/api/game.php',['type'=>'lobby','revision'=>$revision],$csrf);expect($code===200,'lobby return');
$d=json_decode($raw,true);expect($d['state']['campaign']['rooms'][1]['status']==='available','unlocked');
$rev=$d['state']['revision'];
[$code]=req('/api/game.php',['type'=>'reply_world','id'=>'office_aftermath:note','revision'=>$rev],$csrf);expect($code===422,'future or unread world reply rejected');
[$code,$raw]=req('/api/game.php',['type'=>'advance_world','revision'=>$rev],$csrf);expect($code===200,'advance living clock');$d=json_decode($raw,true);$rev=$d['state']['revision'];
$events=array_column($d['state']['campaign']['living']['events'],null,'id');expect(isset($events['office_aftermath'])&&$events['office_aftermath']['message']===null,'unread consequence');
[$code]=req('/api/game.php',['type'=>'read_world','id'=>'office_aftermath','revision'=>$rev-1],$csrf);expect($code===409,'world stale revision');
[$code,$raw]=req('/api/game.php',['type'=>'read_world','id'=>'office_aftermath','revision'=>$rev],$csrf);expect($code===200,'read world message');$d=json_decode($raw,true);$rev=$d['state']['revision'];
[$code,$raw]=req('/api/game.php',['type'=>'reply_world','id'=>'office_aftermath:note','revision'=>$rev],$csrf);expect($code===200,'world reply');$d=json_decode($raw,true);
expect($d['state']['campaign']['living']['updates']['office'][0]['label']==='Ergänzte Notiz','scene consequence');
expect($d['state']['campaign']['narrative']['found']===1&&$d['state']['campaign']['narrative']['reveal']===null,'story fragment and no spoiler');
[$code]=req('/api/game.php',['type'=>'solve_finale','id'=>json_encode(['puzzle'=>'finale','answer'=>[]]),'revision'=>$d['state']['revision']],$csrf);expect($code===422,'premature finale');
[$code]=req('/api/game.php',['type'=>'reply_world','id'=>'office_aftermath:quiet','revision'=>$d['state']['revision']],$csrf);expect($code===422,'duplicate reply');
[$code,$raw]=req('/api/game.php',['type'=>'restart_campaign','revision'=>$d['state']['revision']],$csrf);expect($code===200,'campaign reset');
expect(json_decode($raw,true)['state']['campaign']['completed']===0,'reset persisted');
foreach(['/app/storage/save-'.hash('sha256',$save).'.php','/content/characters.php','/app/GameEngine.php','/content/office.php','/tests/smoke.php','/.git/config','/docs/architecture.md'] as $path){[$code]=req($path);expect($code===404||$code===403,'private path '.$path);}
foreach(['/assets/js/world.js','/assets/svg/lobby.svg','/assets/svg/family.svg','/assets/svg/cafe.svg','/assets/svg/apartment.svg','/assets/svg/university.svg','/assets/svg/party.svg','/assets/js/game.js','/assets/js/scene.js','/assets/js/audio.js','/assets/js/preferences.js','/assets/svg/office.svg','/assets/svg/alex.svg','/assets/svg/alex-reflective.svg','/assets/svg/alex-tense.svg'] as $path){[$code]=req($path);expect($code===200,'asset '.$path);}
[$code,$html]=req('/mystery.php');expect($code===200&&str_contains($html,'DIE LICHTPROBE'),'mystery page');
[$code,$raw]=req('/api/mystery.php');expect($code===200,'mystery load');$m=json_decode($raw,true);
expect($m['state']['mode']==='mystery'&&$m['state']['roomId']==='hall'&&isset($cookies['UNENTANGLED_MYSTERY_SAVE'],$cookies['UNENTANGLED_MYSTERY_SESSION']),'separate mystery session');
[$code]=req('/api/mystery.php',['type'=>'move','id'=>'office','revision'=>$m['state']['revision']],$csrf);expect($code===403,'separate csrf');
$mc=$m['csrf'];
[$code,$raw]=req('/api/mystery.php',['type'=>'move','id'=>'office','revision'=>$m['state']['revision']],$mc);expect($code===200,'mystery move');$m=json_decode($raw,true);
[$code]=req('/api/mystery.php',['type'=>'take','id'=>'crate','revision'=>$m['state']['revision']],$mc);expect($code===422,'remote object forbidden');
[$code]=req('/api/mystery.php',['type'=>'take','id'=>'hook','revision'=>$m['state']['revision']-1],$mc);expect($code===409,'mystery stale');
[$code,$raw]=req('/api/mystery.php',['type'=>'take','id'=>'hook','revision'=>$m['state']['revision']],$mc);expect($code===200,'take key');$m=json_decode($raw,true);
unset($cookies['UNENTANGLED_MYSTERY_SESSION']);
[$code,$raw]=req('/api/mystery.php');expect($code===200&&json_decode($raw,true)['state']===$m['state'],'mystery persists');
[$code,$raw]=req('/api/game.php');expect(json_decode($raw,true)['state']['campaign']['completed']===0,'classic save unaffected');
[$code]=req('/content/mystery.php');expect(in_array($code,[403,404],true),'mystery private content');
echo "HTTP smoke tests passed\n";
