<?php
declare(strict_types=1);
require __DIR__.'/app/bootstrap.php';
securityHeaders();
?>
<!doctype html>
<html lang="de" data-markers="on">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#141821"><title>UNENTANGLED · Die Lichtprobe</title>
<link rel="icon" href="assets/svg/favicon.svg"><link rel="stylesheet" href="assets/css/game.css?v=0.13.0"><link rel="stylesheet" href="assets/css/mystery.css?v=0.13.0">
<script type="module" src="assets/js/mystery.js?v=0.13.0"></script>
</head>
<body>
<a class="skip" href="#adventure">Zum Abenteuer</a>
<header class="topbar"><a class="brand" href="./"><span class="brand-mark" aria-hidden="true">◫</span><span>UNENTANGLED<small>Psychological Mystery Adventure</small></span></a><div class="top-actions"><span class="version">0.13 · DIE LICHTPROBE</span><button id="m-sound" class="quiet" type="button" aria-pressed="false">Ton aus</button><a href="./" class="quiet">Klassische Kampagne</a></div></header>
<main id="adventure">
  <noscript>Für das Abenteuer ist JavaScript erforderlich.</noscript>
  <div id="m-load" role="status">Das Haus wird geöffnet …</div>
  <button id="m-retry" type="button" hidden>Erneut verbinden</button>
  <div id="m-root"></div>
  <details id="m-playtest" class="panel playtest-panel"><summary>Freiwilliger Playtest</summary></details>
  <footer><a href="about.php">Über das Projekt und Datenschutz</a> · <a href="studio.php">Level Studio</a></footer>
</main>
</body></html>
