<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';
use Unentangled\ContentRepository;
use Unentangled\GameEngine;
securityHeaders();
header('Content-Type: application/json; charset=utf-8');
function reply(array $payload, int $status=200): never {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}
try {
    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    if (!in_array($method, ['GET','POST'], true)) { header('Allow: GET, POST'); reply(['error'=>'Methode nicht verfügbar.'],405); }
    gameSession();
    $engine = new GameEngine((new ContentRepository())->level('office'));
    $_SESSION['game'] = isset($_SESSION['game']) && is_array($_SESSION['game']) ? $engine->migrate($_SESSION['game']) : $engine->start();
    $state = $_SESSION['game'];
    if ($method === 'POST') {
        if (!hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) { reply(['error'=>'Sitzung abgelaufen. Bitte neu laden.'],403); }
        if (!str_starts_with(strtolower($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) { reply(['error'=>'JSON erwartet.'],415); }
        $raw = file_get_contents('php://input', false, null, 0, 4097);
        if ($raw === false || strlen($raw) > 4096) { reply(['error'=>'Anfrage zu groß.'],413); }
        $body = json_decode($raw, true, 16, JSON_THROW_ON_ERROR);
        if (!is_array($body) || !is_string($body['type'] ?? null) || !is_int($body['revision'] ?? null) || !is_string($body['id'] ?? '')) { reply(['error'=>'Ungültige Anfrage.'],400); }
        if ($body['revision'] !== $state['revision']) { reply(['error'=>'Spielstand aktualisiert.', 'state'=>$engine->view($state), 'csrf'=>$_SESSION['csrf']],409); }
        $state = $engine->dispatch($state, $body['type'], $body['id'] ?? '');
        $_SESSION['game'] = $state;
    }
    $payload = ['state'=>$engine->view($state), 'csrf'=>$_SESSION['csrf']];
    session_write_close();
    reply($payload);
} catch (JsonException $e) { reply(['error'=>'Ungültige JSON-Daten.'],400); }
catch (DomainException $e) { reply(['error'=>$e->getMessage()],422); }
catch (Throwable $e) { error_log('UNENTANGLED: '.$e->getMessage()); reply(['error'=>'Spiel konnte nicht geladen werden.'],500); }
