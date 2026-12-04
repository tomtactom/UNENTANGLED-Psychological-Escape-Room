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
$s = $e->dispatch($s,'combine','responsibility');
check(count($e->view($s)['choices'])===4,'unlocked choice');
$s = $e->dispatch($s,'choose','evidence');
$s = $e->dispatch($s,'choose','no');
check($e->view($s)['ending']==='Eigener Feierabend','ending');
check(count($e->view($s)['objects'])===0,'finished scene');
$s = $e->dispatch($s,'reset');
check($s['clues']===[] && $s['revision']===6,'reset');
check($e->view($e->dispatch($s,'leave'))['ending']==='Unterbrechung','exit');
foreach ($l['nodes'] as $id => $n) {
    if (isset($n['ending'])) continue;
    $x = $e->start(); $x['node']=$id;
    check($e->view($e->dispatch($x,'leave'))['ending']!==null,'exit from '.$id);
}
check(!isset($e->view($s)['npc'], $e->view($s)['events']),'internal state leaked');
echo "Smoke tests passed\n";
