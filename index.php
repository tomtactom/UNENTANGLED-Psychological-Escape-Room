<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
securityHeaders();
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>UNENTANGLED · Psychological Escape Room</title>
<link rel="stylesheet" href="assets/css/game.css">
<script src="assets/js/game.js" defer></script>
</head>
<body>
<header class="topbar"><a class="brand" href="./">UNENTANGLED<span>Psychological Escape Room</span></a><span class="version">PROTOTYP · 0.1</span></header>
<main id="game">
<section class="intro"><p class="eyebrow">DAS HAUS DER BEGEGNUNGEN</p><h1 id="title">Jede Begegnung öffnet eine Möglichkeit.</h1><p id="subtitle">Erkunde den Raum, verbinde Hinweise und finde deinen eigenen Ausgang.</p></section>
<p id="status" role="status" aria-live="polite">Spiel wird geladen …</p>
<noscript>Für das interaktive Spiel ist JavaScript erforderlich.</noscript>
<section class="layout" aria-label="Spielraum">
<div class="stage">
<div class="scene" id="scene"><img id="scene-image" src="assets/svg/office.svg" alt="Büro mit Schreibtisch, Kalender, Alex und Ausgang"><div id="hotspots"></div></div>
<div class="scene-footer"><span id="room-label">01 / Freitag, 16:45 Uhr</span><button id="leave" type="button" disabled>Raum verlassen</button></div>
<section class="panel dialogue" aria-label="Gespräch"><p class="eyebrow" id="speaker">BEGEGNUNG</p><p id="line" aria-live="polite"></p><div id="choices" class="choices"></div></section>
</div>
<aside class="panel journal" aria-label="Entdeckungsbuch"><h2>Entdeckungsbuch</h2><p class="muted" id="progress"></p><div id="clues"></div><div id="puzzles"></div><details><summary>Spielprinzip</summary><p>Untersuche Gegenstände, sprich mit Alex und verbinde passende Hinweise. Mehrere Ausgänge sind möglich. Du kannst jederzeit gehen.</p></details><button id="reset" type="button" disabled>Raum neu starten</button></aside>
</section>
</main>
<footer>Ein fiktionales Lernspiel, keine psychologische Diagnostik. <a href="about.php">Über das Projekt</a></footer>
</body></html>
