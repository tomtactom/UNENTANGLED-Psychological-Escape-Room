<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\{ContentRepository,GameEngine,PsychologyEngine,MotiveEngine,SchemaEngine,RelationshipEngine,RegulationEngine};
function test(bool $ok,string $label): void {if(!$ok)throw new RuntimeException($label);}
$l=(new ContentRepository())->level('office');$p=$l['npc'];$e=new GameEngine($l);$s=$e->start();$pe=new PsychologyEngine();
test(count($s['npc']['motives'])===6,'six motives');
$no=$e->dispatch($s,'choose','no');
test($no['npc']['motives']['solidarity']['satisfaction']<$s['npc']['motives']['solidarity']['satisfaction'],'motive satisfaction');
test($no['npc']['schemas']['fear_of_failure']>$s['npc']['schemas']['fear_of_failure'],'schema activation');
test($no['npc']['norms']['competent']>0 && $no['npc']['rules']['support']>0,'compensation');
$ask=$e->dispatch($s,'choose','ask');
test($ask['npc']['relationship']['credit']>$s['npc']['relationship']['credit'],'credit increase');
$help=$e->dispatch($ask,'choose','help');
test($help['npc']['schemas']['fear_of_failure']<$ask['npc']['schemas']['fear_of_failure'],'schema buffer');
test($help['npc']['relationship']['reciprocity']===6,'exchange');
test($e->view($help)['debrief']!==null,'debrief on ending');
test($e->view($ask)['debrief']===null,'no early debrief');
test(!array_key_exists('npc',$e->view($help))&&!array_key_exists('history',$e->view($help)),'raw data hidden');
$profile=$p;$low=$s['npc'];$low['tension']=20;$low['relationship']['credit']=90;$low['motives']['solidarity']['activation']=20;
$high=$low;$high['tension']=90;
$r=new RegulationEngine();
test($r->choose($low,$profile,$l['nodes']['pressure'])==='accept_boundary','context low');
test($r->choose($high,$profile,$l['nodes']['pressure'])==='indirect_appeal','context high');
$low['strategy']='accept_boundary';$high['strategy']='indirect_appeal';
test($pe->presentation($low,$l['nodes']['pressure'])['line']!==$pe->presentation($high,$l['nodes']['pressure'])['line'],'different dialogue');
$afterAskNo=$e->dispatch($ask,'choose','no');
test($afterAskNo['node']===$no['node'],'same target node');
test($afterAskNo['npc']['strategy']==='accept_boundary' && $no['npc']['strategy']==='indirect_appeal','different legal histories');
test($e->view($afterAskNo)['line']!==$e->view($no)['line'],'dynamic dialogue through legal paths');
$afterNoAsk=$e->dispatch($no,'choose','ask');
test($afterNoAsk['npc']['strategy']==='competence_image' && $ask['npc']['strategy']==='clarify','schema dependent reaction');
$extra=$e->dispatch($s,'choose','yes');
$extraAgain=$e->dispatch($e->dispatch($extra,'choose','reconsider'),'choose','yes');
test($extra['npc']['strategy']==='direct_request' && $extraAgain['npc']['strategy']==='indirect_appeal','exchange dependent reaction');
test(in_array($l['debrief']['strategies']['competence_image'],$e->view($help)['debrief']['strategies'],true),'initial reaction recorded');
$legacy=$s;$legacy['schemaVersion']=1;$legacy['revision']=5;$legacy['clues']=['plan'];$legacy['node']='pressure';$legacy['npc']=['tension'=>52,'trust'=>48,'frustration'=>20];
$m=$e->migrate($legacy);
test($m['schemaVersion']===2&&$m['node']==='pressure'&&$m['clues']===['plan']&&$m['revision']===6&&$m['npc']['tension']===52,'migration');
test($e->migrate($m)===$m,'idempotent migration');
$invalid=$l;$invalid['npc']['norms']['competent']['schema']='fear_of_abandonment';
try{(new ContentRepository())->validate($invalid);throw new RuntimeException('invalid compensation accepted');}catch(LogicException $ok){}
$inspect=$e->dispatch($s,'inspect','computer');test($inspect['npc']===$s['npc'],'object inspection not social event');
// Reach all endings through real legal actions.
$cases=['bounded'=>[['choose','no'],['choose','boundary']],'helped'=>[['choose','ask'],['choose','help']],'negotiated'=>[['choose','ask'],['choose','negotiate']],'limited'=>[['choose','yes'],['choose','limit']],'overload'=>[['choose','yes'],['choose','all']],'left'=>[['leave','']]];
foreach($cases as $end=>$path){$x=$e->start();foreach($path as [$type,$id])$x=$e->dispatch($x,$type,$id);test($x['node']===$end,'reach '.$end);}
$x=$e->start();for($i=0;$i<80;$i++){foreach([['choose','no'],['choose','ask']] as [$type,$id])$x=$e->dispatch($x,$type,$id);}
test(count($x['npc']['history'])===50 && count($x['events'])===100,'bounded history');
foreach(['tension','frustration','trust','pressure'] as $id)test($x['npc'][$id]>=0&&$x['npc'][$id]<=100,'bounded state');
foreach($x['npc']['motives'] as $v)foreach($v as $n)test($n>=0&&$n<=100,'bounded motives');
test($e->view($e->dispatch($x,'leave'))['ending']!==null,'exit at high activation');
echo "Psychology tests passed\n";
