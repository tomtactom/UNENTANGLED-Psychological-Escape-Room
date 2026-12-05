<?php
declare(strict_types=1);
namespace { 
    require_once __DIR__ . '/ContentRepository.php';
    require_once __DIR__ . '/MotiveEngine.php';
    require_once __DIR__ . '/SchemaEngine.php';
    require_once __DIR__ . '/RelationshipEngine.php';
    require_once __DIR__ . '/UtilityEngine.php';
    require_once __DIR__ . '/BehaviourMemory.php';
    require_once __DIR__ . '/RegulationEngine.php';
    require_once __DIR__ . '/PsychologyEngine.php';
    require_once __DIR__ . '/InvestigationEngine.php';
    require_once __DIR__ . '/GameEngine.php';
    require_once __DIR__ . '/LivingWorldEngine.php';
    require_once __DIR__ . '/NarrativeEngine.php';
    require_once __DIR__ . '/CampaignEngine.php';
    require_once __DIR__ . '/MysteryEngine.php';
    require_once __DIR__ . '/SaveRepository.php';
    require_once __DIR__ . '/StudioValidator.php';
    require_once __DIR__ . '/StudioStore.php';
    function securityHeaders(): void {
        header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self'; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: no-referrer');
        header('Cache-Control: no-store');
    }
    function gameSession(string $name='UNENTANGLED_SESSION'): void {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_name($name);
        session_set_cookie_params([
            'lifetime' => 0, 'path' => '/', 
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true, 'samesite' => 'Lax'
        ]);
        if (!session_start()) { throw new RuntimeException('Session unavailable'); }
        if (!isset($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    }
}
