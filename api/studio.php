<?php
declare(strict_types=1);
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\{StudioStore,StudioValidator,ContentRepository,CampaignEngine,MysteryEngine};
securityHeaders();header('Content-Type: application/json; charset=utf-8');
function answer(array $data,int $code=200): never {http_response_code($code);echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);exit;}
try{
    $hash=getenv('UNENTANGLED_STUDIO_PASSWORD_HASH') ?: '';
    if($hash===''&&is_file(dirname(__DIR__).'/app/studio-config.php')){
        $config=require dirname(__DIR__).'/app/studio-config.php';
        $hash=is_array($config)&&is_string($config['password_hash']??null)?$config['password_hash']:'';
    }
    if($hash===''||password_get_info($hash)['algo']===null)answer(['error'=>'Level Studio ist serverseitig noch nicht eingerichtet.'],503);
    gameSession('UNENTANGLED_STUDIO');$method=$_SERVER['REQUEST_METHOD']??'';
    $auth=isset($_SESSION['studioAuth'])&&$_SESSION['studioAuth']['until']>=time()&&hash_equals($_SESSION['studioAuth']['config'],hash('sha256',$hash));
    if($method==='GET'){
        $data=['authenticated'=>$auth,'csrf'=>$_SESSION['csrf']];
        if($auth){$data+=(new StudioStore())->load();$data['assets']=(new StudioValidator())->assets();}
        answer($data);
    }
    if($method!=='POST'){header('Allow: GET, POST');answer(['error'=>'Methode nicht verfügbar.'],405);}
    if(!hash_equals($_SESSION['csrf'],$_SERVER['HTTP_X_CSRF_TOKEN']??''))answer(['error'=>'Sitzung abgelaufen. Neu laden.'],403);
    if(!str_starts_with(strtolower($_SERVER['CONTENT_TYPE']??''),'application/json'))answer(['error'=>'JSON erwartet.'],415);
    $raw=file_get_contents('php://input',false,null,0,StudioValidator::MAX_BYTES+8193);
    if($raw===false||strlen($raw)>StudioValidator::MAX_BYTES+8192)answer(['error'=>'Anfrage zu groß.'],413);
    try{$body=json_decode($raw,true,128,JSON_THROW_ON_ERROR);}catch(JsonException $e){answer(['error'=>'Ungültiges JSON.'],400);}
    if(!is_array($body)||!is_string($body['action']??null))answer(['error'=>'Ungültige Anfrage.'],400);
    $action=$body['action'];$store=new StudioStore();
    if($action==='login'){
        if(!$store->allowLogin())answer(['error'=>'Zu viele Anmeldeversuche.'],429);
        $password=$body['password']??null;
        if(!is_string($password)||strlen($password)>1024||!password_verify($password,$hash))answer(['error'=>'Anmeldung fehlgeschlagen.'],401);
        session_regenerate_id(true);$_SESSION['csrf']=bin2hex(random_bytes(32));
        $_SESSION['studioAuth']=['until'=>time()+3600,'config'=>hash('sha256',$hash)];unset($_SESSION['studioPreview']);
        answer(['authenticated'=>true,'csrf'=>$_SESSION['csrf'],'assets'=>(new StudioValidator())->assets()]+$store->load());
    }
    if(!$auth)answer(['error'=>'Anmeldung erforderlich.'],401);
    if($action==='logout'){unset($_SESSION['studioAuth'],$_SESSION['studioPreview']);answer(['authenticated'=>false]);}
    $_SESSION['studioAuth']['until']=time()+3600;
    $validator=new StudioValidator();
    if(in_array($action,['validate','save','preview_start','release'],true)){
        $bundle=$body['bundle']??null;if(!is_array($bundle))answer(['error'=>'Bundle fehlt.'],400);
        $validation=$validator->validate($bundle);
        if($action==='validate')answer(['validation'=>$validation]);
        if(!$validation['valid'])answer(['error'=>'Inhalte enthalten Fehler.','validation'=>$validation],422);
        if($action==='save'){
            if(!is_int($body['revision']??null))answer(['error'=>'Revision fehlt.'],400);
            try{$draft=$store->save($bundle,$body['revision']);}catch(DomainException $e){answer(['error'=>$e->getMessage()],409);}
            answer(['revision'=>$draft['revision'],'validation'=>$validation]);
        }
        if($action==='release')answer(['bundle'=>$bundle,'validation'=>$validation]);
        $seed=$body['seed']??null;
        if($seed!==null&&(!is_string($seed)||strlen($seed)>128))answer(['error'=>'Ungültiger Vorschau-Seed.'],400);
        if($seed==='')$seed=null;
        if(($body['mode']??'')==='mystery'){
            $engine=new MysteryEngine((new ContentRepository($bundle))->mystery());$state=$engine->start(0,$seed);
            $_SESSION['studioPreview']=['bundle'=>$bundle,'kind'=>'mystery','state'=>$state];answer(['preview'=>$engine->view($state)]);
        }
        $engine=new CampaignEngine(new ContentRepository($bundle));$s=$engine->start(0,$seed);
        $id=$body['room']??'';
        // Preview is a sandbox: optional direct room entry, no real campaign progress.
        if(is_string($id)&&$id!==''){
            $repo=new ContentRepository($bundle);$level=$repo->level($id);
            $roomEngine=new Unentangled\GameEngine($level);
            $_SESSION['studioPreview']=['bundle'=>$bundle,'kind'=>'room','room'=>$id,'state'=>$roomEngine->start(0,null,$seed)];
            answer(['preview'=>$roomEngine->view($_SESSION['studioPreview']['state']),'debug'=>$_SESSION['studioPreview']['state']['npc']]);
        }
        $_SESSION['studioPreview']=['bundle'=>$bundle,'kind'=>'campaign','state'=>$s];answer(['preview'=>$engine->view($s)]);
    }
    if($action==='preview_action'){
        $p=$_SESSION['studioPreview']??null;
        if(!$p||!is_string($body['type']??null)||!is_string($body['id']??'')||!is_int($body['revision']??null))answer(['error'=>'Vorschau neu starten.'],400);
        if($p['state']['revision']!==$body['revision'])answer(['error'=>'Vorschau veraltet. Neu starten.'],409);
        $repo=new ContentRepository($p['bundle']);
        $engine=match($p['kind']){'room'=>new Unentangled\GameEngine($repo->level($p['room'])),'mystery'=>new MysteryEngine($repo->mystery()),default=>new CampaignEngine($repo)};
        $p['state']=$engine->dispatch($p['state'],$body['type'],$body['id']??'');
        $_SESSION['studioPreview']=$p;
        answer(['preview'=>$engine->view($p['state']),'debug'=>$p['kind']==='room'?$p['state']['npc']:($p['kind']==='mystery'?array_map(fn($a)=>$a['psych'],$p['state']['actors']):($p['state']['rooms'][$p['state']['active']]['state']['npc']??null))]);
    }
    answer(['error'=>'Unbekannte Studio-Aktion.'],400);
}catch(DomainException $e){answer(['error'=>$e->getMessage()],422);}
catch(Throwable $e){error_log('UNENTANGLED Studio: '.$e->getMessage());answer(['error'=>'Studio-Vorgang fehlgeschlagen.'],500);}
