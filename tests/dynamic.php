<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\{ContentRepository,GameEngine,UtilityEngine,RegulationEngine,CampaignEngine,StudioValidator};
function verifyDynamic(bool $ok,string $label): void {if(!$ok)throw new RuntimeException($label);}
function rejectDynamic(callable $fn): void {try{$fn();}catch(DomainException $e){return;}throw new RuntimeException('Invalid action accepted');}
$r=new ContentRepository();$level=$r->level('office');$engine=new GameEngine($level);
$a=$engine->start(0,null,'fixed-seed');$b=$engine->start(0,null,'fixed-seed');
verifyDynamic($a===$b,'deterministic initial state');
verifyDynamic($a['npc']['decision']['mode']==='utility','utility active');
verifyDynamic(count($a['npc']['decision']['candidates'])>=3,'candidate ranking');
verifyDynamic($engine->view($a)['canPause'],'pause enabled');
rejectDynamic(fn()=>$engine->dispatch($a,'choose','npc_offer'));
$before=$a['npc']['relationship'];$a=$engine->dispatch($a,'pause');$b=$engine->dispatch($b,'pause');
verifyDynamic($a===$b,'reproducible pause');
verifyDynamic($a['node']===$level['start']&&$a['revision']===1,'pause does not advance node');
verifyDynamic($a['npc']['relationship']===$before,'pause no relationship reward');
verifyDynamic($a['npc']['strategy']==='reflect','reflection at low tension');
verifyDynamic($engine->view($a)['line']!==$level['nodes']['start']['line'],'autonomous response');
verifyDynamic(in_array('npc_offer',array_column($engine->view($a)['choices'],'id'),true),'autonomous offer available');
$offered=$engine->dispatch($a,'choose','npc_offer');
verifyDynamic($offered['node']==='clarify'&&$offered['npc']['pauseCount']===0,'NPC offer followed');
verifyDynamic(isset($offered['npc']['learning']['reflect']),'experience updated');
$a=$engine->dispatch($a,'pause');
verifyDynamic(!$engine->view($a)['canPause'],'pause limit');
rejectDynamic(fn()=>$engine->dispatch($a,'pause'));
verifyDynamic($engine->view($engine->dispatch($a,'leave'))['ending']!==null,'exit remains available');
$view=$engine->view($a);
foreach(['npc','decision','seed','learning','decisions','history','utility'] as $key)verifyDynamic(!array_key_exists($key,$view),'private '.$key);
// Same eligible alternatives, different weights and state: utility, not first-match ordering.
$node=$level['nodes']['start'];$s=$a['npc'];$s['event']='pause';$s['tension']=0;$s['pressure']=0;$s['relationship']['trust']=80;
$u=new UtilityEngine();$low=$u->decide($s,$level['npc'],$node);
$s['tension']=100;$s['pressure']=100;$s['relationship']['trust']=0;$high=$u->decide($s,$level['npc'],$node);
verifyDynamic($low['candidates']['reflect']['eligible']&&$low['candidates']['restate']['eligible']&&$high['candidates']['reflect']['eligible']&&$high['candidates']['restate']['eligible'],'same competing candidates');
verifyDynamic($low['selected']==='reflect'&&$high['selected']==='restate','state-dependent winner');
foreach([$low,$high] as $d){
 $scores=array_column(array_filter($d['candidates'],fn($c)=>$c['eligible']),'score');
 verifyDynamic($d['candidates'][$d['selected']]['score']===max($scores),'argmax selection');
}
$node['utility']['candidates']=array_reverse($node['utility']['candidates'],true);
verifyDynamic($u->decide($s,$level['npc'],$node)['selected']===$high['selected'],'order-independent utility');
// Prior authored bundles continue to use legacy rules; legacy saved room state is upgraded lazily.
$old=$level;foreach($old['nodes'] as &$n)unset($n['utility']);unset($n);
$legacyEngine=new GameEngine($old);$legacy=$legacyEngine->start(0,null,'legacy');
verifyDynamic(!$legacyEngine->view($legacy)['canPause']&&$legacy['npc']['decision']['mode']==='authored','legacy bundle');
$legacy['node']='pressure';foreach(['seed','turn','event','pauseCount','learning','decisions','decision'] as $k)unset($legacy['npc'][$k]);
$legacy['clues']=['plan'];$upgraded=$engine->dispatch($legacy,'pause');
verifyDynamic($upgraded['node']==='pressure'&&$upgraded['clues']===['plan']&&isset($upgraded['npc']['decision']),'old save survives');
$x=$engine->start(0,null,'loop');
for($i=0;$i<80;$i++){foreach(['no','ask'] as $id)$x=$engine->dispatch($x,'choose',$id);}
verifyDynamic(UtilityEngine::features($x['npc'],$level['npc'])['repetition']>=25,'repetition detected');
verifyDynamic(count($x['npc']['decisions'])===20&&count($x['npc']['history'])===50,'bounded logs');
verifyDynamic(count($x['npc']['learning'])<=count($level['npc']['strategies']),'bounded memory');
// Autonomous offers and pause behavior are available in all 30 live nodes.
$count=0;
foreach($r->world() as $id=>$w){
 $l=$r->level($id);$e=new GameEngine($l);$initial=$e->start(0,null,'all-nodes');
 foreach($l['objects'] as $oid=>$o)$initial=$e->dispatch($initial,'inspect',$oid);
 foreach($l['puzzles'] as $pid=>$p)$initial=isset($p['challenge'])?$e->dispatch($initial,'solve',json_encode(['puzzle'=>$pid,'answer'=>$p['challenge']['answer']])):$e->dispatch($initial,'combine',$pid);
 $queue=[$initial];$seen=[];
 while($queue){
  $x=array_shift($queue);$nid=$x['node'];if(isset($seen[$nid]))continue;$seen[$nid]=true;
  $v=$e->view($x);if($v['ending']!==null)continue;$count++;
  verifyDynamic($v['canPause'],'pause '.$id.'/'.$nid);
  $paused=$e->dispatch($x,'pause');$pv=$e->view($paused);
  verifyDynamic($paused['node']===$nid&&in_array($paused['npc']['strategy'],['reflect','restate'],true),'autonomous '.$id.'/'.$nid);
  foreach($pv['choices'] as $choice)if($choice['id']==='npc_offer')$e->dispatch($paused,'choose','npc_offer');
  foreach($v['choices'] as $choice)$queue[]=$e->dispatch($x,'choose',$choice['id']);
  $queue[]=$e->dispatch($x,'leave');
 }
}
verifyDynamic($count===30,'all live nodes');
$c=new CampaignEngine($r);$cs=$c->start(0,'campaign-seed');
$cs=$c->dispatch($cs,'enter','office');$cs=$c->dispatch($cs,'choose','ask');$cs=$c->dispatch($cs,'choose','help');
$learn=$cs['relationships']['alex']['learning'];
verifyDynamic(count($learn)>0,'committed memory');
$cs=$c->dispatch($cs,'reset');$cs=$c->dispatch($cs,'leave');
verifyDynamic($cs['relationships']['alex']['learning']===$learn,'replay memory isolated');
$cs=$c->dispatch($cs,'enter','cafe');$cs=$c->dispatch($cs,'leave');$cs=$c->dispatch($cs,'enter','university');
verifyDynamic($cs['rooms']['university']['state']['npc']['learning']===$learn,'cross-room memory');
$validator=new StudioValidator();$bundle=$r->bundle();$report=$validator->validate($bundle);verifyDynamic($report['valid'],implode('; ',$report['errors']));
foreach(['weight','offer','fallback','effect','terminal'] as $case){
 $bad=$bundle;$n=&$bad['levels']['office']['nodes']['start'];
 if($case==='weight')$n['utility']['candidates']['reflect']['weights']['unknown']=1;
 if($case==='offer')$n['utility']['candidates']['reflect']['offer']['next']='missing';
 if($case==='fallback')unset($n['utility']['candidates'][$n['defaultStrategy']]);
 if($case==='effect')$n['utility']['candidates']['reflect']['effects']['trust']=10;
 if($case==='terminal')$bad['levels']['office']['nodes']['left']['utility']=$n['utility'];
 unset($n);verifyDynamic(!$validator->validate($bad)['valid'],'invalid utility '.$case);
}
echo "Dynamic behaviour tests passed: 30 active nodes, deterministic scoring, memory and autonomous offers\n";
