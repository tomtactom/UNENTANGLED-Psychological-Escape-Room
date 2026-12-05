<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$base=$argv[1]??'http://127.0.0.1:8080';$cookies=[];
function requestStudio(string $path,?array $body=null,string $csrf=''): array {
 global $base,$cookies;
 $headers=['Accept: application/json'];
 if($cookies)$headers[]='Cookie: '.implode('; ',array_map(fn($k,$v)=>$k.'='.$v,array_keys($cookies),array_values($cookies)));
 $opts=['method'=>$body===null?'GET':'POST','ignore_errors'=>true,'timeout'=>15];
 if($body!==null){$headers[]='Content-Type: application/json';$headers[]='X-CSRF-Token: '.$csrf;$opts['content']=json_encode($body,JSON_THROW_ON_ERROR);}
 $opts['header']=implode("\r\n",$headers);
 $raw=file_get_contents($base.$path,false,stream_context_create(['http'=>$opts]));
 $status=(int)explode(' ',$http_response_header[0]??'HTTP/1.1 0')[1];
 foreach($http_response_header??[] as $h)if(stripos($h,'Set-Cookie: ')===0){[$k,$v]=explode('=',explode(';',substr($h,12))[0],2);$cookies[$k]=$v;}
 return [$status,json_decode($raw,true),$raw];
}
function expectStudio(bool $ok,string $label): void {if(!$ok)throw new RuntimeException($label);}
[$code,$d]=requestStudio('/api/game.php');expectStudio($code===200&&$d['state']['mode']==='lobby','game initial');$game=$d['state'];
[$code,$d]=requestStudio('/api/studio.php');expectStudio($code===200&&!$d['authenticated']&&!isset($d['bundle']),'unauthenticated');
$csrf=$d['csrf'];
[$code]=requestStudio('/api/studio.php',['action'=>'login','password'=>'studio-ci-test']);expectStudio($code===403,'CSRF');
[$code]=requestStudio('/api/studio.php',['action'=>'save','bundle'=>[],'revision'=>0],$csrf);expectStudio($code===401,'unauthorized save');
[$code]=requestStudio('/api/studio.php',['action'=>'login','password'=>'wrong'],$csrf);expectStudio($code===401,'wrong password');
[$code,$d]=requestStudio('/api/studio.php',['action'=>'login','password'=>'studio-ci-test'],$csrf);expectStudio($code===200&&$d['authenticated'],'login');$csrf=$d['csrf'];$b=$d['bundle'];$revision=$d['revision'];
expectStudio(isset($cookies['UNENTANGLED_STUDIO'],$cookies['UNENTANGLED_SESSION']),'separate cookies');
$bad=$b;$bad['world'][0]['requires']=['party'];
[$code,$d]=requestStudio('/api/studio.php',['action'=>'save','bundle'=>$bad,'revision'=>$revision],$csrf);expectStudio($code===422&&!$d['validation']['valid'],'invalid save');
$b['levels']['office']['objects']['computer']['x']=31;
[$code,$d]=requestStudio('/api/studio.php',['action'=>'save','bundle'=>$b,'revision'=>$revision],$csrf);expectStudio($code===200&&$d['revision']===$revision+1,'save');
[$code]=requestStudio('/api/studio.php',['action'=>'save','bundle'=>$b,'revision'=>$revision],$csrf);expectStudio($code===409,'optimistic conflict');
[$code,$d]=requestStudio('/api/studio.php',['action'=>'preview_start','bundle'=>$b,'room'=>'office','seed'=>'studio-test-seed'],$csrf);expectStudio($code===200&&isset($d['debug']['motives'])&&$d['debug']['seed']==='studio-test-seed'&&$d['debug']['decision']['mode']==='utility','room preview debug');
[$code,$d]=requestStudio('/api/studio.php',['action'=>'preview_action','type'=>'pause','revision'=>$d['preview']['revision']],$csrf);expectStudio($code===200&&$d['debug']['strategy']==='reflect'&&isset($d['debug']['decision']['candidates']['reflect']),'utility preview');
[$code,$d]=requestStudio('/api/studio.php',['action'=>'preview_action','type'=>'leave','revision'=>$d['preview']['revision']],$csrf);expectStudio($code===200&&$d['preview']['ending']!==null,'preview action');
[$code,$d]=requestStudio('/api/game.php');expectStudio($d['state']===$game,'production unchanged');
[$code,$d]=requestStudio('/api/studio.php',['action'=>'release','bundle'=>$b],$csrf);expectStudio($code===200&&$d['bundle']===$b,'validated release');
[$code,$d]=requestStudio('/api/studio.php',['action'=>'preview_start','bundle'=>$b],$csrf);expectStudio($code===200&&$d['preview']['mode']==='lobby','campaign preview');expectStudio($d['preview']['campaign']['narrative']['title']==='Das siebte Fenster','story preview');
[$code,$d]=requestStudio('/api/studio.php',['action'=>'preview_action','type'=>'advance_world','revision'=>$d['preview']['revision']],$csrf);expectStudio($code===200&&$d['preview']['campaign']['living']['unread']===1,'living preview');
[$code,$d]=requestStudio('/api/studio.php',['action'=>'preview_action','type'=>'enter','id'=>'office','revision'=>$d['preview']['revision']],$csrf);expectStudio($code===200&&$d['preview']['mode']==='room','preview entry');
[$code,$d]=requestStudio('/api/studio.php',['action'=>'preview_start','bundle'=>$b,'mode'=>'mystery','seed'=>'mystery-studio'],$csrf);expectStudio($code===200&&$d['preview']['mode']==='mystery','mystery preview');
[$code,$d]=requestStudio('/api/studio.php',['action'=>'preview_action','type'=>'move','id'=>'office','revision'=>$d['preview']['revision']],$csrf);expectStudio($code===200&&$d['preview']['roomId']==='office'&&isset($d['debug']['alex']),'mystery preview action');
[$code]=requestStudio('/app/storage/studio/draft.php');expectStudio(in_array($code,[403,404],true),'draft protected');
[$code]=requestStudio('/api/studio.php',['action'=>'logout'],$csrf);expectStudio($code===200,'logout');
[$code]=requestStudio('/api/studio.php',['action'=>'release','bundle'=>$b],$csrf);expectStudio($code===401,'logged out');
echo "Studio HTTP tests passed\n";
