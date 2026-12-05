<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\{ContentRepository,GameEngine,CampaignEngine,InvestigationEngine,StudioValidator,UtilityEngine};
function testGameplay(bool $ok,string $label): void {if(!$ok)throw new RuntimeException($label);}
function rejectGameplay(callable $fn): void {try{$fn();}catch(DomainException $e){return;}throw new RuntimeException('Invalid action accepted');}
function payload(string $id,array $answer): string{return json_encode(['puzzle'=>$id,'answer'=>$answer],JSON_THROW_ON_ERROR);}
$r=new ContentRepository();$c=new CampaignEngine($r);$s=$c->start(0,'gameplay');$categories=[];$types=[];$comparisons=0;
rejectGameplay(fn()=>$c->dispatch($s,'solve_archive',payload('archive',[])));
foreach($r->world() as $id=>$w){
 $l=$r->level($id);$engine=new GameEngine($l);$pid=$l['investigation']['puzzle'];$p=$l['puzzles'][$pid];$answer=$p['challenge']['answer'];
 $categories[$id]=$l['investigation']['category'];$types[]=$p['challenge']['type'];$comparisons+=count($l['comparisons']);
 $x=$engine->start(0,null,'test');
 rejectGameplay(fn()=>$engine->dispatch($x,'solve',payload($pid,$answer)));
 rejectGameplay(fn()=>$engine->dispatch($x,'compare','missing:unknown'));
 foreach($l['objects'] as $oid=>$o)$x=$engine->dispatch($x,'inspect',$oid);
 $view=$engine->view($x);testGameplay(count($view['puzzles'])===1&&!isset($view['puzzles'][0]['challenge']['answer']),'no answer leak '.$id);
 rejectGameplay(fn()=>$engine->dispatch($x,'combine',$pid));
 $clues=$x['clues'];$npc=$x['npc'];
 foreach(array_keys($l['comparisons']) as $pair){
  $x=$engine->dispatch($x,'compare',$pair);testGameplay($x['notice']===$l['comparisons'][$pair],'comparison '.$id.'/'.$pair);
 }
 testGameplay($x['clues']===$clues&&$x['npc']===$npc,'comparison neutral');
 testGameplay(count($engine->view($x)['connections'])===6,'six saved comparisons');
 $firstPair=array_key_first($l['comparisons']);$reverse=implode(':',array_reverse(explode(':',$firstPair)));$x=$engine->dispatch($x,'compare',$reverse);
 testGameplay(count($engine->view($x)['connections'])===6,'comparison deduplicated');
 $x=$engine->dispatch($x,'solve',payload($pid,['bogus']));
 testGameplay(!$engine->view($x)['investigation']['solved']&&$x['clues']===$clues&&$x['npc']===$npc,'wrong answer neutral');
 $x=$engine->dispatch($x,'solve',payload($pid,$answer));
 testGameplay($engine->view($x)['investigation']['solved']&&in_array($p['reward'],$x['clues'],true),'correct answer '.$id);
 rejectGameplay(fn()=>$engine->dispatch($x,'solve',payload($pid,$answer)));
 testGameplay(in_array('evidence',array_column($engine->view($x)['choices'],'id'),true),'dialogue unlock');
 $mid=$engine->dispatch($x,'choose','ask');
 testGameplay(in_array('evidence',array_column($engine->view($mid)['choices'],'id'),true),'evidence accessible mid-conversation');
 $x=$engine->dispatch($x,'choose','evidence');testGameplay($x['node']===($id==='office'?'transparent':'evidence_review'),'unique evidence scene');
 $s=$c->dispatch($s,'enter',$id);$s=$c->dispatch($s,'leave');
 $first=$s['completed'][$id];$rel=$s['relationships'][$l['npcId']];
 testGameplay($c->view($s)['canExplore'],'after-ending exploration offered');
 $s=$c->dispatch($s,'explore');
 testGameplay($c->view($s)['exploring']&&count($c->view($s)['objects'])===4,'reopened scene');
 foreach($l['objects'] as $oid=>$o)$s=$c->dispatch($s,'inspect',$oid);
 $s=$c->dispatch($s,'solve',payload($pid,$answer));
 testGameplay($s['completed'][$id]===$first&&$s['relationships'][$l['npcId']]===$rel,'exploration does not change canonical relationship');
 $s=$c->dispatch($s,'lobby');
}
testGameplay(count(array_unique($types))===6&&$comparisons===36,'six types and all 36 authored pairs');
$v=$c->view($s);testGameplay($v['campaign']['archive']['available']&&$v['campaign']['archive']['found']===6&&!isset($v['campaign']['archive']['challenge']['answer']),'archive available without answer leak');
$s=$c->dispatch($s,'solve_archive',payload('archive',['office'=>'wrong']));
testGameplay(!$s['archiveSolved'],'wrong archive');
$s=$c->dispatch($s,'solve_archive',payload('archive',$categories));
testGameplay($c->view($s)['campaign']['archive']['solved'],'archive completed');
rejectGameplay(fn()=>$c->dispatch($s,'solve_archive',payload('archive',$categories)));
$s=$c->dispatch($s,'restart_campaign');testGameplay(!$c->view($s)['campaign']['archive']['solved']&&$c->view($s)['campaign']['archive']['found']===0,'archive reset');
$l=$r->level('office');unset($l['puzzles']['responsibility']['challenge'],$l['investigation']);$l['puzzles']['responsibility']['requires']=['plan','done'];
$e=new GameEngine($l);$x=$e->start();foreach(['computer','folder'] as $id)$x=$e->dispatch($x,'inspect',$id);
$x=$e->dispatch($x,'combine','responsibility');testGameplay(in_array('responsibility',$x['clues'],true),'legacy combine');
$bundle=$r->bundle();$report=(new StudioValidator())->validate($bundle);testGameplay($report['valid'],implode('; ',$report['errors']));
$bad=$bundle;$bad['levels']['office']['puzzles']['responsibility']['challenge']['answer']=['plan','unknown'];testGameplay(!(new StudioValidator())->validate($bad)['valid'],'invalid answer rejected');
$l=$r->level('office');$x=(new GameEngine($l))->start(0,null,'repetition');$n=$l['nodes']['start'];$n['utility']['candidates'][$n['defaultStrategy']]['weights']['repetition']=8;
$x['npc']['history']=array_fill(0,5,['strategy'=>$n['defaultStrategy']]);
$d=(new UtilityEngine())->decide($x['npc'],$l['npc'],$n);
$parts=$d['candidates'][$n['defaultStrategy']]['components'];
testGameplay($parts['repetition']===8.0&&$parts['repeatPenalty']===-4,'weight not overwritten');
echo "Gameplay tests passed: 6 mechanics, 36 comparisons, exploration and archive\n";
