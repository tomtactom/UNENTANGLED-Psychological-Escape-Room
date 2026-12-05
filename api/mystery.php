<?php
declare(strict_types=1);
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\{MysteryEngine,SaveRepository,ContentRepository};
securityHeaders();
header('Content-Type: application/json; charset=utf-8');
function reply(array $payload,int $status=200): never {
    http_response_code($status);echo json_encode($payload,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);exit;
}
try{
    $method=$_SERVER['REQUEST_METHOD'] ?? '';
    if(!in_array($method,['GET','POST'],true)){header('Allow: GET, POST');reply(['error'=>'Methode nicht verfügbar.'],405);}
    gameSession('UNENTANGLED_MYSTERY_SESSION');
    $body=null;
    if($method==='POST'){
        if(!hash_equals($_SESSION['csrf'],$_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))reply(['error'=>'Sitzung abgelaufen. Bitte neu laden.'],403);
        if(!str_starts_with(strtolower($_SERVER['CONTENT_TYPE'] ?? ''),'application/json'))reply(['error'=>'JSON erwartet.'],415);
        $raw=file_get_contents('php://input',false,null,0,4097);
        if($raw===false||strlen($raw)>4096)reply(['error'=>'Anfrage zu groß.'],413);
        try{$body=json_decode($raw,true,16,JSON_THROW_ON_ERROR);}catch(JsonException $e){reply(['error'=>'Ungültige JSON-Daten.'],400);}
        if(!is_array($body)||!is_string($body['type'] ?? null)||!is_int($body['revision'] ?? null)||!is_string($body['id'] ?? ''))reply(['error'=>'Ungültige Anfrage.'],400);
    }
    $token=$_COOKIE['UNENTANGLED_MYSTERY_SAVE'] ?? '';
    if(!SaveRepository::validToken($token))$token=$_SESSION['saveToken'] ?? '';
    if(!SaveRepository::validToken($token))$token=bin2hex(random_bytes(32));
    $legacy=null;
    $csrf=$_SESSION['csrf'];
    $store=new SaveRepository();$engine=new MysteryEngine((new ContentRepository())->mystery());
    [$code,$payload]=$store->transact(hash('sha256','mystery:'.$token),function(?array $saved)use($engine,$legacy,$body,$csrf){
        $state=($saved!==null&&($saved['mode']??null)==='mystery')?$saved:$engine->migrate($legacy);
        if($body===null)return [$saved===null?$state:null,[200,['state'=>$engine->view($state),'csrf'=>$csrf]]];
        if($body['revision']!==$state['revision'])return [$saved===null?$state:null,[409,['error'=>'Spielstand aktualisiert.','state'=>$engine->view($state),'csrf'=>$csrf]]];
        $state=$engine->dispatch($state,$body['type'],$body['id'] ?? '');
        return [$state,[200,['state'=>$engine->view($state),'csrf'=>$csrf]]];
    });
    $_SESSION['saveToken']=$token;unset($_SESSION['game']);
    $path=rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/api/mystery.php')),'/').'/';
    if($path==='./')$path='/';
    setcookie('UNENTANGLED_MYSTERY_SAVE',$token,['expires'=>time()+SaveRepository::TTL,'path'=>$path,
        'secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax']);
    session_write_close();reply($payload,$code);
}catch(DomainException $e){reply(['error'=>$e->getMessage()],422);}
catch(Throwable $e){error_log('UNENTANGLED Mystery: '.$e->getMessage());reply(['error'=>'Spielstand konnte nicht geladen oder gespeichert werden.'],500);}
