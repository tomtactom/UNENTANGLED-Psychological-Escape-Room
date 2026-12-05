<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\{ContentRepository,StudioValidator,StudioStore,CampaignEngine,GameEngine,SaveRepository};
function checkStudio(bool $ok,string $label): void {if(!$ok)throw new RuntimeException($label);}
$v=new StudioValidator();$b=(new ContentRepository())->bundle();
$report=$v->validate($b);checkStudio($report['valid'],implode('; ',$report['errors']));
checkStudio($report['stats']['rooms']===6&&$report['stats']['endings']===31,'original world coverage');
$bad=$b;$bad['levels']['office']['nodes'][$bad['levels']['office']['start']]['choices']['ask']['next']='missing';
checkStudio(!$v->validate($bad)['valid'],'missing target');
$bad=$b;$bad['levels']['office']['scene']='https://example.com/image.svg';checkStudio(!$v->validate($bad)['valid'],'remote asset');
$bad=$b;$bad['levels']['office']['nodes']['constructor']=$bad['levels']['office']['nodes'][$bad['levels']['office']['exit']];checkStudio(!$v->validate($bad)['valid'],'reserved node id');
$bad=$b;$bad['world'][0]['requires']=['party'];checkStudio(!$v->validate($bad)['valid'],'unlock cycle');
$bad=$b;$l=&$bad['levels']['office'];$l['clues']['loopa']=['title'=>'A','text'=>'A'];$l['clues']['loopb']=['title'=>'B','text'=>'B'];$l['puzzles']['loopa']=['label'=>'A','requires'=>['loopb'],'reward'=>'loopa'];$l['puzzles']['loopb']=['label'=>'B','requires'=>['loopa'],'reward'=>'loopb'];unset($l);
checkStudio(!$v->validate($bad)['valid'],'cyclic clue dependencies');
$bad=$b;$bad['levels']['office']['nodes']['orphan']=$bad['levels']['office']['nodes'][$bad['levels']['office']['exit']];checkStudio(!$v->validate($bad)['valid'],'unreachable node');
$bad=$b;$bad['characters']['alex']['motives']['recognition']=101;checkStudio(!$v->validate($bad)['valid'],'invalid motive');
$custom=$b;$room=$custom['levels']['office'];$room['id']='office_copy';$room['title']='Neue Begegnung';$custom['levels']['office_copy']=$room;
$meta=$custom['world'][0];$meta['id']='office_copy';$meta['title']=$room['title'];$meta['room']='Neuer Raum';$meta['requires']=['office'];$meta['chapter']='07';$custom['world'][]=$meta;
$report=$v->validate($custom);checkStudio($report['valid'],implode('; ',$report['errors']));
$c=new CampaignEngine(new ContentRepository($custom));$s=$c->start();$s=$c->dispatch($s,'enter','office');$s=$c->dispatch($s,'leave');$s=$c->dispatch($s,'lobby');$s=$c->dispatch($s,'enter','office_copy');
checkStudio($c->view($s)['title']==='Neue Begegnung','custom room plays');
checkStudio($c->view($s)['campaign']['rooms'][6]['scene']===$room['scene'],'custom room asset');
$dir=sys_get_temp_dir().'/studio-test-'.bin2hex(random_bytes(6));
try{
 $store=new StudioStore($dir);checkStudio($store->load()['revision']===0,'initial draft');
 $next=$store->save($custom,0);checkStudio($next['revision']===1,'save revision');
 checkStudio((new StudioStore($dir))->load()===$next,'persistent draft');
 try{$store->save($b,0);throw new RuntimeException('conflict accepted');}catch(DomainException $ok){}
 for($i=0;$i<15;$i++)checkStudio($store->allowLogin(),'login limit');
 checkStudio(!$store->allowLogin(),'login throttled');
 $release=$dir.'/release.json';file_put_contents($release,json_encode($custom,JSON_THROW_ON_ERROR));putenv('UNENTANGLED_CONTENT_BUNDLE='.$release);putenv('UNENTANGLED_SAVE_DIR='.$dir.'/games');
 checkStudio((new ContentRepository())->level('office_copy')['title']==='Neue Begegnung','release activation');
 $token=bin2hex(random_bytes(32));(new SaveRepository())->transact($token,fn($prev)=>[$s,null]);putenv('UNENTANGLED_CONTENT_BUNDLE');
 checkStudio((new SaveRepository())->transact($token,fn($prev)=>[null,$prev])===null,'release save isolation');
 putenv('UNENTANGLED_SAVE_DIR');
}finally{
 putenv('UNENTANGLED_CONTENT_BUNDLE');putenv('UNENTANGLED_SAVE_DIR');
 if(is_dir($dir)){$it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);foreach($it as $file){if($file->isDir())rmdir($file->getPathname());else unlink($file->getPathname());}rmdir($dir);}
}
echo "Studio domain tests passed\n";
