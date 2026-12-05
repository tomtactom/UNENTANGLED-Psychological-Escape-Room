<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\{ContentRepository,CampaignEngine,GameEngine,SaveRepository};
function verify(bool $ok,string $label): void {if(!$ok)throw new RuntimeException($label);}
function reject(callable $fn): void {try{$fn();}catch(DomainException $e){return;}throw new RuntimeException('Invalid campaign action accepted');}
$r=new ContentRepository();$c=new CampaignEngine($r);$s=$c->start();
verify($c->view($s)['mode']==='lobby','initial lobby');
verify(count($r->world())===6,'six rooms');
reject(fn()=>$c->dispatch($s,'enter','party'));
reject(fn()=>$c->dispatch($s,'enter','../office'));
reject(fn()=>$c->dispatch($s,'choose','ask'));
$s=$c->dispatch($s,'enter','office');
$s=$c->dispatch($s,'inspect','computer');
$revision=$s['revision'];$s=$c->dispatch($s,'lobby');$s=$c->dispatch($s,'enter','office');
verify($s['revision']===$revision+2&&$s['rooms']['office']['state']['clues']===['plan'],'suspend and resume');
$s=$c->dispatch($s,'choose','ask');$s=$c->dispatch($s,'choose','help');
verify($c->view($s)['campaign']['completed']===1,'first ending');
verify($c->view($s)['campaign']['rooms'][1]['status']==='available','unlock family');
$credit=$s['relationships']['alex']['state'];$first=$s['completed']['office'];
$s=$c->dispatch($s,'reset');$s=$c->dispatch($s,'choose','yes');$s=$c->dispatch($s,'choose','all');
verify($s['relationships']['alex']['state']===$credit&&$s['completed']['office']===$first,'replay isolated');
verify(count($s['endings']['office'])===2,'alternative endings');
foreach(['family','cafe','apartment'] as $id){$s=$c->dispatch($s,'enter',$id);$s=$c->dispatch($s,'choose','ask');$s=$c->dispatch($s,'choose','negotiate');}
reject(fn()=>$c->dispatch($s,'enter','party'));
$s=$c->dispatch($s,'enter','university');
verify($s['rooms']['university']['state']['npc']['relationship']===$credit,'cross-room relationship');
verify($s['rooms']['university']['state']['npc']['strategy']==='negotiate','past relationship changes new opening');
verify(count($c->view($s)['previousEncounters'])===1,'past encounter shown');
$s=$c->dispatch($s,'leave');$s=$c->dispatch($s,'enter','party');
verify($s['rooms']['party']['state']['npc']['relationship']===$s['relationships']['noor']['state'],'Noor memory');
$s=$c->dispatch($s,'leave');$s=$c->dispatch($s,'lobby');
$v=$c->view($s);
verify($v['campaign']['finished']&&$v['campaign']['completed']===6,'campaign finished');
verify(count($v['campaign']['relationships'])===3,'three characters');
verify(!isset($v['relationships'],$v['rooms'],$v['npc'])&&!str_contains(json_encode($v),'reciprocity'),'private model not exposed');
$reset=$c->dispatch($s,'restart_campaign');
verify($reset['completed']===[]&&$reset['relationships']===[]&&$reset['rooms']===[],'campaign reset');
$legacy=(new GameEngine($r->level('office')))->start(7);
$legacy['clues']=['plan'];$m=$c->migrate($legacy);
verify($m['active']==='office'&&$m['rooms']['office']['state']['clues']===['plan']&&$m['revision']===8,'legacy migration');
// Enumerate actual reachable dialogue paths with and without clues, including every authored ending.
$total=0;
foreach($r->world() as $id=>$meta){
 $level=$r->level($id);$engine=new GameEngine($level);$initial=$engine->start();
 foreach($level['objects'] as $oid=>$o)$initial=$engine->dispatch($initial,'inspect',$oid);
 foreach($level['puzzles'] as $pid=>$p)$initial=isset($p['challenge'])?$engine->dispatch($initial,'solve',json_encode(['puzzle'=>$pid,'answer'=>$p['challenge']['answer']])):$engine->dispatch($initial,'combine',$pid);
 $queue=[$initial];$seen=[];$ends=[];
 while($queue){
  $x=array_shift($queue);$node=$x['node'];if(isset($seen[$node]))continue;$seen[$node]=true;
  $view=$engine->view($x);if($view['ending']!==null){$ends[$node]=true;continue;}
  foreach($view['choices'] as $choice)$queue[]=$engine->dispatch($x,'choose',$choice['id']);
  $queue[]=$engine->dispatch($x,'leave');
 }
 $expected=count(array_filter($level['nodes'],fn($n)=>isset($n['ending'])));
 verify(count($ends)===$expected,'all endings '.$id);verify(count($seen)===count($level['nodes']),'all nodes '.$id);$total+=$expected;
 foreach([$level['scene'],$level['presentation']['actor']['asset'],...array_values($level['presentation']['actor']['variants'])] as $path)verify(is_file(dirname(__DIR__).'/'.$path),'asset '.$path);
}
verify($total===31,'31 authored endings');
// Storage across repository instances, expired files, token isolation and reset persistence.
$dir=sys_get_temp_dir().'/unentangled-test-'.bin2hex(random_bytes(8));$token=bin2hex(random_bytes(32));$other=bin2hex(random_bytes(32));
try{
 $store=new SaveRepository($dir);$store->transact($token,fn($saved)=>[$s,null]);
 $loaded=(new SaveRepository($dir))->transact($token,fn($saved)=>[null,$saved]);
 verify($loaded===$s,'durable state round trip');
 verify($store->transact($other,fn($saved)=>[null,$saved])===null,'token isolation');
 $store->transact($token,fn($saved)=>[$reset,null]);
 verify($store->transact($token,fn($saved)=>[null,$saved])===$reset,'reset persisted');
 $path=$dir.'/save-'.hash('sha256',$token).'.php';touch($path,time()-SaveRepository::TTL-10);
 verify($store->purgeExpired()===1,'expired save cleanup');
 verify($store->transact($token,fn($saved)=>[null,$saved])===null,'expired save gone');
}finally{foreach(glob($dir.'/*')?:[] as $file)unlink($file);rmdir($dir);}
echo "Campaign tests passed: 6 rooms, 31 reachable endings, 3 recurring characters\n";
