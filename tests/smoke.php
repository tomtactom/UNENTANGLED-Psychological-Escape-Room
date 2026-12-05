<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__).'/app/bootstrap.php';
use Unentangled\ContentRepository;
use Unentangled\GameEngine;
function check(bool $ok, string $message): void { if (!$ok) throw new RuntimeException($message); }
$l = (new ContentRepository())->level('office');
$e = new GameEngine($l);
$s = $e->start();
check(count($e->view($s)['choices'])===3,'hidden option');
try { $e->dispatch($s,'choose','evidence'); throw new RuntimeException('accepted unavailable choice'); } catch (DomainException $expected) {}
try { $e->dispatch($s,'combine','responsibility'); throw new RuntimeException('accepted unavailable puzzle'); } catch (DomainException $expected) {}
$s = $e->dispatch($s,'inspect','computer');
$s = $e->dispatch($s,'inspect','folder');
$s = $e->dispatch($s,'inspect','calendar');
$s = $e->dispatch($s,'inspect','note');
$s = $e->dispatch($s,'solve',json_encode(['puzzle'=>'responsibility','answer'=>['plan','done']]));
check(count($e->view($s)['choices'])===4,'unlocked choice');
$s = $e->dispatch($s,'choose','evidence');
$s = $e->dispatch($s,'choose','no');
check($e->view($s)['ending']==='Eigener Feierabend','ending');
check(count($e->view($s)['objects'])===0,'finished scene');
$s = $e->dispatch($s,'reset');
check($s['clues']===[] && $s['revision']===8,'reset');
check($e->view($e->dispatch($s,'leave'))['ending']==='Unterbrechung','exit');
foreach ($l['nodes'] as $id => $n) {
    if (isset($n['ending'])) continue;
    $x = $e->start(); $x['node']=$id;
    check($e->view($e->dispatch($x,'leave'))['ending']!==null,'exit from '.$id);
}
$view = $e->view($s);
check(!array_key_exists('npc', $view) && !array_key_exists('events', $view),'internal state leaked');
check($view['presentation']['cue']['pose']==='open','initial pose');
check(count($view['objects'])===4 && isset($view['objects'][0]['kind']),'presentation objects');
$press = $e->dispatch($s,'choose','no');
check($e->view($press)['presentation']['cue']['pose']==='tense','pressure pose');
check(in_array($e->view($press)['atmosphere'],['uncertain','tense'],true),'atmosphere effect');
$clueState = $e->dispatch($s,'inspect','computer');
check(count($e->view($clueState)['clues'][0]['detail'])===3,'clue detail');
check(!isset($view['presentation']['nodes']), 'future presentation leaked');
foreach (['office','alex','alex-reflective','alex-tense'] as $asset) {
    check(is_file(dirname(__DIR__).'/assets/svg/'.$asset.'.svg'),'missing SVG '.$asset);
}
echo "Smoke tests passed\n";
