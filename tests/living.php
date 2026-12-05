<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\{ContentRepository,CampaignEngine,LivingWorldEngine,StudioValidator,SaveRepository};
function checkLiving(bool $ok,string $label): void {if(!$ok)throw new RuntimeException($label);}
function rejectLiving(callable $fn): void {try{$fn();}catch(DomainException $e){return;}throw new RuntimeException('Invalid living action accepted');}
$r=new ContentRepository();$bundle=$r->bundle();$report=(new StudioValidator())->validate($bundle);checkLiving($report['valid'],implode('; ',$report['errors']));
$catalog=$r->living();checkLiving(count($catalog)===10,'ten events');
$world=new LivingWorldEngine($catalog);$count=0;
foreach($bundle['levels'] as $room=>$level){
 foreach($level['nodes'] as $nid=>$node){
  if(!isset($node['ending']))continue;$count++;
  // Reconstruct only the recorded first ending. No retroactive player dialogue is invented.
  $old=['active'=>null,'completed'=>[$room=>['node'=>$nid,'label'=>$node['ending']]]];
  $w=$world->synchronize($old);$old['living']=$w;$old['living']=$world->synchronize($old,true);
  checkLiving($old['living']['occurred'][$room.'_aftermath']['variant']===$nid,'correct ending consequence '.$room.'/'.$nid);
  $view=$world->view($old);checkLiving(count($view['updates'][$room])>=1,'physical trace '.$room.'/'.$nid);
  $id=$room.'_aftermath';$v=$catalog[$id]['variants'][$nid];
  checkLiving($view['updates'][$room][0]['text']===$v['scene']['text']||in_array($v['scene']['text'],array_column($view['updates'][$room],'text'),true),'specific text');
  checkLiving($old['living']===$world->synchronize($old),'no duplicate on reload');
 }
}
checkLiving($count===31,'31 authored consequences');
$c=new CampaignEngine($r);$s=$c->start(0,'living');
$v=$c->view($s);checkLiving($v['campaign']['living']['clock']===0&&$v['campaign']['living']['pending']===1,'initial pending');
checkLiving($c->view($s)===$v,'read is stable');
rejectLiving(fn()=>$c->dispatch($s,'read_world','office_aftermath'));
rejectLiving(fn()=>$c->dispatch($s,'reply_world','office_aftermath:note'));
$s=$c->dispatch($s,'advance_world');$v=$c->view($s)['campaign']['living'];
checkLiving($v['unread']===1&&$v['events'][0]['id']==='house_preparations'&&$v['events'][0]['message']===null,'unread public data');
checkLiving(count($v['links'])===1&&!isset($v['links'][0]['coordination'],$v['links'][0]['rapport']),'peer data redacted');
rejectLiving(fn()=>$c->dispatch($s,'advance_world'));
$s=$c->dispatch($s,'read_world','house_preparations');checkLiving($c->view($s)['campaign']['living']['events'][0]['dialogue'][0]['actor']==='Noor','read dialogue');
$s=$c->dispatch($s,'enter','office');rejectLiving(fn()=>$c->dispatch($s,'advance_world'));
$s=$c->dispatch($s,'choose','ask');$s=$c->dispatch($s,'choose','help');
$first=$s['completed']['office'];$rel=$s['relationships']['alex'];$clock=$s['living']['clock'];
$s=$c->dispatch($s,'reset');$s=$c->dispatch($s,'choose','yes');$s=$c->dispatch($s,'choose','all');
checkLiving($s['living']['clock']===$clock&&$s['completed']['office']===$first&&$s['relationships']['alex']===$rel,'replay not canonical');
$s=$c->dispatch($s,'lobby');$s=$c->dispatch($s,'advance_world');
checkLiving($s['living']['occurred']['office_aftermath']['variant']==='helped','canonical variant after replay');
rejectLiving(fn()=>$c->dispatch($s,'reply_world','office_aftermath:note'));
$s=$c->dispatch($s,'read_world','office_aftermath');$s=$c->dispatch($s,'reply_world','office_aftermath:note');
rejectLiving(fn()=>$c->dispatch($s,'reply_world','office_aftermath:quiet'));
checkLiving($s['relationships']['alex']===$rel,'reply not a player evaluation');
$s=$c->dispatch($s,'enter','office');checkLiving($c->view($s)['worldUpdates'][0]['label']==='Ergänzte Notiz','reply changes physical room');
$before=$s['living'];$s=$c->dispatch($s,'lobby');$s=$c->dispatch($s,'enter','office');
checkLiving($s['living']===$before,'room revisit does not advance');
foreach(['family','cafe','apartment','university','party'] as $id){$s=$c->dispatch($s,'enter',$id);$s=$c->dispatch($s,'leave');}
$s=$c->dispatch($s,'lobby');$steps=0;
while($c->view($s)['campaign']['living']['canAdvance']&&$steps++<5)$s=$c->dispatch($s,'advance_world');
$v=$c->view($s)['campaign']['living'];
checkLiving(count($v['events'])===10&&count($v['links'])===3&&!$v['canAdvance'],'all events and all three peer pairs');
checkLiving($s['living']['occurred']['project_exchange']['variant']==='linked','peer history influences later action');
checkLiving(!isset($v['pendingIds'],$v['occurred'],$v['variants']),'private state not exposed');
$dir=sys_get_temp_dir().'/living-'.bin2hex(random_bytes(6));$token=bin2hex(random_bytes(32));
try{$store=new SaveRepository($dir);$store->transact($token,fn($p)=>[$s,null]);checkLiving((new SaveRepository($dir))->transact($token,fn($p)=>[null,$p])===$s,'durable living state');}
finally{foreach(glob($dir.'/*')?:[] as $p)unlink($p);rmdir($dir);}
$legacy=$s;unset($legacy['living']);$lv=$c->view($legacy)['campaign']['living'];
checkLiving($lv['clock']===0&&$lv['pending']===10&&$lv['events']===[],'old campaign schedules without fabricating events');
$legacy=$c->dispatch($legacy,'advance_world');checkLiving($legacy['completed']===$s['completed']&&$legacy['relationships']===$s['relationships'],'legacy progress retained');
$reset=$c->dispatch($s,'restart_campaign');checkLiving($c->view($reset)['campaign']['living']['events']===[],'reset clears living world');
// Alternate canonical outcomes genuinely change a subsequent peer-selected version.
foreach(['helped'=>'linked','overload'=>'default'] as $ending=>$expected){
 $x=['active'=>null,'completed'=>['office'=>['node'=>$ending],'cafe'=>['node'=>'left']]];
 $x['living']=$world->synchronize($x);
 for($i=0;$i<2;$i++)$x['living']=$world->synchronize($x,true);
 checkLiving($x['living']['occurred']['project_exchange']['variant']===$expected,'peer branch '.$ending);
}
$oldBundle=$bundle;unset($oldBundle['living']);$oldEngine=new CampaignEngine(new ContentRepository($oldBundle));
checkLiving($oldEngine->view($oldEngine->start())['campaign']['living']===null,'legacy custom bundle');
foreach(['room','actor','ending','delay','delta','scene','choice'] as $case){
 $bad=$bundle;$e=&$bad['living']['office_aftermath'];
 if($case==='room')$e['after'][]='missing';
 if($case==='actor')$e['cast'][0]='missing';
 if($case==='ending')unset($e['variants']['left']);
 if($case==='delay')$e['delay']=0;
 if($case==='delta')$e['variants']['left']['linkDelta']['coordination']=100;
 if($case==='scene')$e['variants']['left']['scene']['x']=101;
 if($case==='choice')$e['variants']['left']['choices']['note']['reply']=[];
 unset($e);checkLiving(!(new StudioValidator())->validate($bad)['valid'],'reject invalid event '.$case);
}
echo "Living world tests passed: 31 ending consequences, 10 events, peer selection, persistence and safe replies\n";
