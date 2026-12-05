<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\{ContentRepository,CampaignEngine,StudioValidator,SaveRepository};
function checkStory(bool $ok,string $label): void {if(!$ok)throw new RuntimeException($label);}
function rejectStory(callable $fn): void {try{$fn();}catch(DomainException $e){return;}throw new RuntimeException('Invalid narrative action accepted');}
function submitStory(string $id,array $answer): string{return json_encode(['puzzle'=>$id,'answer'=>$answer],JSON_THROW_ON_ERROR);}
$r=new ContentRepository();$bundle=$r->bundle();$report=(new StudioValidator())->validate($bundle);checkStory($report['valid'],implode('; ',$report['errors']));
$c=new CampaignEngine($r);$s=$c->start(0,'narrative-test');$n=$c->view($s)['campaign']['narrative'];
checkStory($n['found']===0&&$n['total']===6&&$n['characters']===[]&&$n['reveal']===null&&$n['challenge']===null,'spoiler-free opening');
rejectStory(fn()=>$c->dispatch($s,'solve_finale',submitStory('finale',[])));
rejectStory(fn()=>$c->dispatch($s,'choose_epilogue','open'));
$actions=0;$categories=[];
$step=function(array $state,string $type,string $id='')use($c,&$actions){$actions++;return $c->dispatch($state,$type,$id);};
// Three simulated routes: short social route, exploration after leaving, full story.
foreach($r->world() as $id=>$w){
 $s=$step($s,'enter',$id);
 $n=$c->view($s)['campaign']['narrative'];checkStory($n['arrival']!==null,'room story cue '.$id);
 $s=$step($s,'leave');$s=$step($s,'lobby');
}
$n=$c->view($s)['campaign']['narrative'];checkStory(!$n['available']&&$n['found']===0&&count($n['characters'])===3,'short route does not reveal story');
echo 'Simulated short route: '.$actions." accepted actions; 6 encounters, 0 historical fragments\n";
$first=$s['completed'];$relations=$s['relationships'];$actions=0;
foreach($r->world() as $id=>$w){
 $l=$r->level($id);$i=$l['investigation'];$p=$l['puzzles'][$i['puzzle']];$categories[$id]=$i['category'];
 $s=$step($s,'enter',$id);$s=$step($s,'explore');
 foreach($l['objects'] as $oid=>$o)$s=$step($s,'inspect',$oid);
 $s=$step($s,'solve',submitStory($i['puzzle'],$p['challenge']['answer']));
 $n=$c->view($s)['campaign']['narrative'];checkStory(in_array($id,array_column($n['fragments'],'roomId'),true),'fragment unlocked '.$id);
 $s=$step($s,'lobby');
}
checkStory($s['completed']===$first&&$s['relationships']===$relations,'exploration does not rewrite first story');
checkStory(!$c->view($s)['campaign']['narrative']['available'],'archive prerequisite');
$s=$step($s,'solve_archive',submitStory('archive',$categories));
$n=$c->view($s)['campaign']['narrative'];checkStory($n['available']&&!$n['solved']&&!isset($n['challenge']['answer'])&&$n['reveal']===null,'finale available and private');
$s=$step($s,'solve_finale',submitStory('finale',array_reverse($bundle['narrative']['challenge']['answer'])));
checkStory(!$c->view($s)['campaign']['narrative']['solved'],'wrong finale');
$s=$step($s,'solve_finale',submitStory('finale',$bundle['narrative']['challenge']['answer']));
$n=$c->view($s)['campaign']['narrative'];checkStory($n['solved']&&$n['reveal']!==null&&count($n['choices'])===3&&!$n['finished'],'reveal without forced conclusion');
foreach(array_keys($bundle['narrative']['choices']) as $id){
 $chosen=$c->dispatch($s,'choose_epilogue',$id);$n=$c->view($chosen)['campaign']['narrative'];
 checkStory($n['finished']&&count($n['epilogue']['encounters'])===6&&$n['epilogue']['label']===$bundle['narrative']['choices'][$id]['label'],'epilogue '.$id);
 rejectStory(fn()=>$c->dispatch($chosen,'choose_epilogue',$id));
}
$s=$step($s,'choose_epilogue','open');
echo 'Simulated recovery route: '.$actions." accepted actions; all fragments, archive, reveal and epilogue\n";
$dir=sys_get_temp_dir().'/story-'.bin2hex(random_bytes(6));$token=bin2hex(random_bytes(32));
try{$store=new SaveRepository($dir);$store->transact($token,fn($p)=>[$s,null]);checkStory((new SaveRepository($dir))->transact($token,fn($p)=>[null,$p])===$s,'persisted finale');}
finally{foreach(glob($dir.'/*')?:[] as $p)unlink($p);rmdir($dir);}
$legacy=$s;unset($legacy['narrative']);$n=$c->view($legacy)['campaign']['narrative'];
checkStory($n['found']===6&&$n['available']&&!$n['finished'],'legacy archive unlocks story without inventing ending');
$oldBundle=$bundle;unset($oldBundle['narrative']);$oldEngine=new CampaignEngine(new ContentRepository($oldBundle));checkStory($oldEngine->view($oldEngine->start())['campaign']['narrative']===null,'optional story for old bundles');
$reset=$c->dispatch($s,'restart_campaign');checkStory($c->view($reset)['campaign']['narrative']['found']===0&&!$c->view($reset)['campaign']['narrative']['finished'],'story reset');
// Complete one exploratory canonical route without post-ending recovery.
$x=$c->start(0,'full-route');$actions=0;
foreach($r->world() as $id=>$w){
 $l=$r->level($id);$p=$l['puzzles'][$l['investigation']['puzzle']];
 $x=$step($x,'enter',$id);foreach($l['objects'] as $oid=>$o)$x=$step($x,'inspect',$oid);
 $x=$step($x,'solve',submitStory($l['investigation']['puzzle'],$p['challenge']['answer']));
 $x=$step($x,'choose','evidence');$x=$step($x,'leave');$x=$step($x,'lobby');
}
$x=$step($x,'solve_archive',submitStory('archive',$categories));$x=$step($x,'solve_finale',submitStory('finale',$bundle['narrative']['challenge']['answer']));$x=$step($x,'choose_epilogue','write');
checkStory($c->view($x)['campaign']['narrative']['finished'],'full exploratory route');
echo 'Simulated exploratory route: '.$actions." accepted actions; all fragments and full finale\n";
foreach(['clue','room','character','answer','text','choice'] as $case){
 $bad=$bundle;
 if($case==='clue')$bad['narrative']['fragments']['office']['clue']='missing';
 if($case==='room')$bad['narrative']['fragments']['office']['room']='missing';
 if($case==='character')$bad['narrative']['characters']['unknown']=$bad['narrative']['characters']['alex'];
 if($case==='answer')$bad['narrative']['challenge']['answer'][0]='unknown';
 if($case==='text')$bad['narrative']['challenge']['items']['office']='different text';
 if($case==='choice')$bad['narrative']['choices']['open']['text']=[];
 checkStory(!(new StudioValidator())->validate($bad)['valid'],'reject invalid story '.$case);
}
echo "Narrative tests passed\n";
