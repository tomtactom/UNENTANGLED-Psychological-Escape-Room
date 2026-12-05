<?php
declare(strict_types=1);
require __DIR__.'/app/bootstrap.php';securityHeaders();
?>
<!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>UNENTANGLED · Level Studio</title><link rel="icon" href="assets/svg/favicon.svg" type="image/svg+xml"><link rel="stylesheet" href="assets/css/game.css"><link rel="stylesheet" href="assets/css/studio.css?v=0.9.0"><script type="module" src="assets/js/studio.js?v=0.9.0"></script><link rel="stylesheet" href="assets/css/mystery.css?v=0.13.0">
</head>
<body><header class="studio-top"><a href="./" class="brand">UNENTANGLED <small>Level Studio 0.9</small></a><span id="draft-status" class="muted small"></span><button id="logout" type="button" hidden>Abmelden</button></header>
<main class="studio-main"><h1>Level Studio</h1><p id="studio-status" role="status" aria-live="polite">Studio wird geladen …</p>
<section id="login-panel" class="panel login-panel" hidden><h2>Entwicklungszugang</h2><p>Der Zugang ist für die Inhaltsentwicklung vorgesehen.</p><form id="login-form"><label>Studio-Passwort<input type="password" id="password" autocomplete="current-password" maxlength="1024" required></label><button class="primary" type="submit">Anmelden</button></form></section>
<section id="editor" hidden>
<div class="studio-toolbar panel"><button id="save" class="primary">Entwurf speichern</button><button id="validate">Validieren</button><label class="seed-label">Vorschau-Seed <input id="preview-seed" type="text" maxlength="128" placeholder="Optional, reproduzierbar"></label><button id="preview-room">Raum testen</button><button id="preview-world">Kampagne testen</button><button id="export">JSON-Entwurf exportieren</button><button id="release">Geprüftes Release exportieren</button><label class="file-label">JSON importieren<input id="import" type="file" accept=".json,application/json"></label></div>
<div class="studio-workspace"><aside class="panel studio-sidebar"><h2>Räume</h2><div id="room-list"></div><button id="add-room">Raum duplizieren</button><h2>Figuren</h2><div id="character-list"></div><button id="add-character">Figur duplizieren</button></aside>
<div class="panel studio-content"><div class="studio-tabs" role="group" aria-label="Bearbeitungsbereiche"><button data-tab="scene">Szene</button><button data-tab="dialogue">Dialoggraph</button><button data-tab="puzzles">Hinweise &amp; Rätsel</button><button data-tab="character">Psychologie</button><button data-tab="world">Kampagne</button><button data-tab="data">Inhaltsdaten</button></div><div id="workspace"></div></div></div>
<section class="panel validation-panel"><h2>Validierung</h2><div id="validation-result" aria-live="polite">Noch nicht geprüft.</div></section>
<section id="preview" class="panel" hidden><div class="preview-head"><h2>Isolierte Spielvorschau</h2><button id="preview-close">Schließen</button></div><p class="muted small">Testaktionen verändern keinen regulären Spielstand. Die Vorschau verwendet den Entwurf zum Startzeitpunkt.</p><div id="preview-content"></div></section>
</section></main>
<footer>Fiktionale Spielinhalte. Kein diagnostisches System. <a href="./">Zum Spiel</a></footer>
</body></html>