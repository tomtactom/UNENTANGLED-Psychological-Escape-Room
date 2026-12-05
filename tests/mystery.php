<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\{MysteryEngine,ContentRepository,StudioValidator,SaveRepository};
function verifyMystery(bool $ok,string $label): void {if(!$ok)throw new RuntimeException($label);}
function rejectMystery(callable $fn): void {try{$fn();}catch(DomainException $e){return;}throw new RuntimeException('Invalid adventure action accepted');}
$r=new ContentRepository();$data=$r->mystery();MysteryEngine::validate($data);$e=new MysteryEngine($data);
$s=$e->start(0,'test');verifyMystery($s===$e->start(0,'test'),'deterministic start');
$v=$e->view($s);verifyMystery(count($v['map'])===5&&count($v['locations'])===3&&!isset($v['seed'],$v['flags'],$v['hypothesis']['answer']),'public projection');
rejectMystery(fn()=>$e->dispatch($s,'take','hook'));
rejectMystery(fn()=>$e->dispatch($s,'move','missing'));
rejectMystery(fn()=>$e->dispatch($s,'finish','exhibit'));
rejectMystery(fn()=>$e->dispatch($s,'test_optics'));
$short=$e->dispatch($s,'finish','leave');verifyMystery($short['ending']==='leave','always leave');
$short=$e->dispatch($short,'continue');verifyMystery($short['ending']===null,'resume after exit');
$actions=0;$step=function($state,$type,$id='')use($e,&$actions){$actions++;return $e->dispatch($state,$type,$id);};
$s=$step($s,'move','office');$s=$step($s,'inspect','hook');$s=$step($s,'take','hook');
rejectMystery(fn()=>$e->dispatch($s,'take','hook'));
$s=$step($s,'use','key:laptop');verifyMystery(in_array('key',$s['inventory'],true),'incorrect use preserves item');
$s=$step($s,'use','key:drawer');verifyMystery(in_array('drawing',$s['inventory'],true)&&$s['flags']['drawer_open'],'physical drawer');
$s=$step($s,'move','workshop');rejectMystery(fn()=>$e->dispatch($s,'inspect','secret'));
foreach(['manifest','repair','crate'] as $obj)$s=$step($s,'inspect',$obj);
$s=$step($s,'take','crate');$s=$step($s,'use','filter:projector');
$v=$e->view($s);verifyMystery(count($v['optics']['angles'])===6&&!isset($v['optics']['target'])&&$v['optics']['hint']===null,'six tiles, private puzzle');
$s=$step($s,'test_optics');verifyMystery(!isset($s['flags']['optics_solved']),'wrong optics');
$routes=0;for($i=0;$i<4096;$i++){$a=[];$x=$i;for($j=0;$j<6;$j++){$a[]=$x%4;$x=intdiv($x,4);}if($e->beam($a)['complete'])$routes++;}
verifyMystery($routes>=1&&$routes<10,'physical puzzle solvability');
$answer=[2,1,2,0,3,0];verifyMystery($e->beam($answer)['complete'],'complete connected path');
foreach($answer as $i=>$rot)for($j=0;$j<$rot;$j++)$s=$step($s,'rotate',(string)$i);
verifyMystery(count($e->view($s)['optics']['lit'])===6,'visible ray feedback');
$s=$step($s,'test_optics');verifyMystery(in_array('frame',$s['inventory'],true)&&in_array('projection',$s['evidence'],true),'physical frame recovered');
$s=$step($s,'inspect','secret');verifyMystery(in_array('artist_note',$s['evidence'],true),'optional discovery');
$s=$step($s,'move','hall');$s=$step($s,'move','cafe');$s=$step($s,'inspect','photo');
$proof=fn($option,$ids)=>json_encode(['option'=>$option,'evidence'=>$ids],JSON_THROW_ON_ERROR);
rejectMystery(fn()=>$e->dispatch($s,'hypothesis',$proof('transport',['manifest','receipt','unknown'])));
$s=$step($s,'hypothesis',$proof('lost',['manifest','receipt','photo']));verifyMystery(!$e->view($s)['goals']['mystery'],'incorrect hypothesis not rewarded');
$s=$step($s,'hypothesis',$proof('transport',['manifest','receipt','photo']));verifyMystery($e->view($s)['goals']['mystery'],'evidence-based reconstruction');
$s=$step($s,'move','gallery');$s=$step($s,'use','drawing:display');$s=$step($s,'use','frame:wall');
verifyMystery(!in_array(false,$e->view($s)['goals'],true),'all independent goals');
$s=$step($s,'toggle','light');verifyMystery($e->view($s)['softLight'],'physical light state');
$s=$step($s,'finish','exhibit');verifyMystery($s['ending']==='exhibit','full ending');
echo "Exploratory route: $actions actions, $routes connected optical solutions\n";
// NPC can supply a key and a different admissible source. The target room is held on arrival.
$x=$e->start(0,'social');
$find=function($s,$id)use($e){for($i=0;$i<8;$i++){
 $target=$s['actors'][$id]['room'];if($target===$s['room'])return $s;
 $links=$e->view($s)['map'];$next=array_filter($links,fn($r)=>$r['id']===$target&&$r['reachable']);
 $s=$e->dispatch($s,'move',$next?$target:'hall');
 }throw new RuntimeException('NPC unavailable');};
$x=$find($x,'sam');$x=$e->dispatch($x,'talk','sam:key');verifyMystery(in_array('key',$x['inventory'],true),'social key route');
rejectMystery(fn()=>$e->dispatch($x,'talk','sam:key'));
$x=$e->dispatch($x,'talk','sam:memory');verifyMystery(in_array('sam_view',$x['evidence'],true),'different perspective');
$x=$e->dispatch($x,'inspect','repair');
$before=$x['actors']['sam']['psych']['turn'];$x=$e->dispatch($x,'present','sam:receipt');
verifyMystery($x['actors']['sam']['psych']['turn']===$before+1,'real psychological engine used');
verifyMystery(in_array('receipt',$x['actors']['sam']['knowledge'],true),'document incorporated in fictional knowledge');
$view=$e->view($x);$sam=array_values(array_filter($view['actors'],fn($a)=>$a['id']==='sam'))[0];verifyMystery($sam['perception']['revised'],'evidence revises perspective');
$positions=[];for($i=0;$i<20;$i++){$x=$e->dispatch($x,'wait');$positions[]=$x['actors']['alex']['room'];}
verifyMystery(count(array_unique($positions))>=2&&count($x['peers'])>=1,'autonomous movement and peer encounters');
verifyMystery(count($x['events'])<=40,'bounded event history');
$y=$e->start(0,'knowledge');$y=$e->dispatch($y,'move','cafe');$y=$e->dispatch($y,'inspect','photo');$y=$find($y,'noor');$y=$e->dispatch($y,'present','noor:photo');for($i=0;$i<12;$i++)$y=$e->dispatch($y,'wait');verifyMystery(!empty($y['flags']['lighting_corrected'])&&!empty($y['flags']['soft_light']),'presented evidence triggers physical NPC activity');
// A co-located exchange can reveal a witness account; it is not publicly visible before listening.
$z=$e->start(0,'peer');$heard=false;for($i=0;$i<32;$i++){ $v=$e->view($z);if($v['peerTalk']&&!$v['peerTalk']['heard']){$z=$e->dispatch($z,'listen');verifyMystery($e->view($z)['peerTalk']['heard'],'listen to actual exchange');$heard=true;break;} $z=$e->dispatch($z,'wait');if($i%4===0){$room=$z['actors']['sam']['room'];if($room!==$z['room']){$links=$e->view($z)['map'];$next=array_filter($links,fn($r)=>$r['id']===$room&&$r['reachable']);$z=$e->dispatch($z,'move',$next?$room:'hall');}}}
verifyMystery($heard,'overheard peer conversation');
$dir=sys_get_temp_dir().'/mystery-'.bin2hex(random_bytes(6));$token=bin2hex(random_bytes(32));
try{$store=new SaveRepository($dir);$store->transact($token,fn($p)=>[$s,null]);verifyMystery((new SaveRepository($dir))->transact($token,fn($p)=>[null,$p])===$s,'persisted scene and goals');}
finally{foreach(glob($dir.'/*')?:[] as $p)unlink($p);rmdir($dir);}
$reset=$e->dispatch($s,'reset');verifyMystery($reset['inventory']===[]&&$reset['room']==='hall'&&$reset['ending']===null,'new game');
$bundle=$r->bundle();$report=(new StudioValidator())->validate($bundle);verifyMystery($report['valid'],implode('; ',$report['errors']));
foreach(['link','object','evidence','task','asset','quest'] as $kind){
 $bad=$bundle;
 if($kind==='link')$bad['mystery']['rooms']['hall']['links'][]='missing';
 if($kind==='object')$bad['mystery']['objects']['drawer']['room']='missing';
 if($kind==='evidence')$bad['mystery']['objects']['manifest']['evidence']='missing';
 if($kind==='task')$bad['mystery']['actors']['alex']['tasks'][0]['weights']['unknown']=5;
 if($kind==='asset')$bad['mystery']['rooms']['hall']['scene']='https://example.com/image.svg';
 if($kind==='quest')unset($bad['mystery']['objects']['drawer']['use']);
 verifyMystery(!(new StudioValidator())->validate($bad)['valid'],'invalid studio content '.$kind);
}
echo "Mystery domain tests passed: movement, inventory, two key routes, peer interaction, physical puzzle and full ending\n";
