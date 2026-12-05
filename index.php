<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
securityHeaders();
?>
<!doctype html>
<html lang="de" data-motion="system" data-markers="on">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#141821">
<link rel="icon" type="image/svg+xml" href="assets/svg/favicon.svg">
<title>UNENTANGLED · Psychological Escape Room</title>
<link rel="stylesheet" href="assets/css/game.css?v=0.9.0">
<script type="module" src="assets/js/game.js?v=0.9.0"></script>
</head>
<body>
<a class="skip" href="#title">Zum Spiel</a>
<header class="topbar">
  <a class="brand" href="./"><span class="brand-mark" aria-hidden="true">◫</span><span>UNENTANGLED<small>Psychological Escape Room</small></span></a>
  <div class="top-actions"><span class="version">0.9 · THE SEVENTH WINDOW</span><button id="sound" type="button" class="quiet" aria-pressed="false">Ton aus</button><button id="settings-open" type="button" class="quiet" aria-haspopup="dialog">Einstellungen</button></div>
</header>
<main id="game">
<section class="panel" aria-label="Neuer Spielmodus"><p class="eyebrow">NEU · MYSTERY ADVENTURE 0.13</p><h2>Das siebte Fenster – Die Lichtprobe</h2><p>Erkunde das Haus frei, verwende Gegenstände, verfolge dein eigenes Projekt und entdecke die Geschichte des verschwundenen Rahmens. Die klassische Kampagne bleibt darunter verfügbar.</p><a class="primary mystery-start" href="mystery.php">Neues Mystery-Abenteuer spielen</a></section>
<section class="intro"><p class="eyebrow" id="chapter-label">DAS HAUS DER BEGEGNUNGEN</p><h1 id="title" tabindex="-1">Das Haus der Begegnungen</h1><p id="subtitle">Wähle eine Tür und entdecke deinen eigenen Weg.</p></section>
<noscript><p>Für das interaktive Spiel ist JavaScript erforderlich.</p></noscript>
<div class="world-status"><p id="status" role="status" aria-live="polite">Spiel wird geladen …</p><button id="retry" type="button" hidden>Erneut verbinden</button><span id="save-status" class="muted small"></span></div>
<section id="lobby-view" aria-label="Kampagne" hidden>
  <div class="lobby-hero"><img src="assets/svg/lobby.svg?v=0.9.0" alt="Das Haus der Begegnungen mit erleuchteten Türen" width="1000" height="420"><div class="lobby-copy"><p class="eyebrow">EIN HAUS · <span id="world-hero-total">BEGEGNUNGEN</span></p><h2>Das siebte Fenster</h2><p>In diesem Haus hinterlassen Begegnungen Spuren. Erkunde die Zimmer, verknüpfe Fundstücke und entdecke, welche Fragen sie gemeinsam beantworten. Währenddessen verändern sich die Beziehungen zwischen den Figuren und die Räume. Deine Gespräche bleiben deine Entscheidung.</p></div></div>
  <section class="panel campaign-stats" aria-label="Kampagnenfortschritt"><div><strong id="world-completed">–</strong><span>Abgeschlossene Räume</span></div><div><strong id="world-discoveries">0</strong><span>Entdeckungen</span></div><div><strong id="world-endings">0</strong><span>Erlebte Ausgänge</span></div><progress id="world-progress" max="1" value="0" aria-label="Abgeschlossene Räume"></progress></section>
  <p id="world-finished" class="completion" hidden>Du hast alle Begegnungen abgeschlossen. Die Türen bleiben für alternative Wege geöffnet.</p>
  <section id="story-panel" class="panel story-panel" aria-label="Geschichte des Hauses" hidden></section><div id="living-summary" class="living-summary" hidden><span id="living-summary-text"></span><button id="living-jump" class="quiet" type="button">Nachrichten und Ereignisse</button></div><div id="world-rooms" class="world-rooms"></div><section id="living-panel" class="panel living-panel" aria-label="Nachrichten und Ereignisse" hidden></section><section id="archive-panel" class="panel archive-panel" hidden><div id="archive-content"></div></section>
  <section class="panel chronicle"><h2>Chronik der Begegnungen</h2><p class="muted small">Die zuerst erlebten Ausgänge bleiben Teil deiner Geschichte.</p><div id="world-chronicle"></div></section>
  <details id="playtest-panel" class="panel playtest-panel"><summary>Freiwilliger Playtest</summary></details><button id="campaign-reset" class="quiet" type="button">Gesamte Kampagne zurücksetzen</button>
</section>
<section id="room-view" class="layout" aria-label="Spielraum" hidden>
  <div class="stage">
    <div class="scene" id="scene" data-atmosphere="neutral" data-pose="neutral">
      <img id="scene-image" src="assets/svg/office.svg?v=0.9.0" alt="Büro am späten Nachmittag mit Schreibtisch, Kalender, Projektordner und Tür" width="1000" height="650">
      <div class="scene-light" aria-hidden="true"></div>
      <div class="dust" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
      <div id="actor-layer" aria-hidden="true"></div>
      <div class="scene-label"><span id="location">Büro</span><span id="scene-time">16:45</span></div>
      <div id="world-update-layer" role="group" aria-label="Neue Spuren in der Szene"></div><div id="hotspots" role="group" aria-label="Gegenstände im Raum"></div>
      <div id="ending-overlay" hidden><span class="eyebrow">KAPITEL ABGESCHLOSSEN</span><strong id="ending-title"></strong></div>
    </div>
    <div class="scene-footer"><div class="room-nav"><button id="lobby-back" type="button" class="quiet">Zur Lobby</button><span id="room-label">01 / Freitag, 16:45 Uhr</span></div><button id="leave" type="button" class="quiet" disabled>Raum verlassen</button></div>
    <p id="scene-description" class="scene-description"></p><section id="story-room" class="story-room" hidden></section><section id="world-updates" class="panel world-updates" aria-label="Veränderungen im Raum" hidden></section><p id="previous-encounters" class="memory-note" hidden></p><p id="replay-note" class="memory-note" hidden>Alternativer Durchlauf: Deine ursprüngliche Kampagnengeschichte bleibt erhalten.</p>
    <section class="panel dialogue" id="dialogue" aria-label="Gespräch">
      <div class="speaker-row"><span class="speaker-dot" aria-hidden="true"></span><h2 id="speaker" class="eyebrow" tabindex="-1">BEGEGNUNG</h2><span id="dialogue-tag" class="muted small">Dialog</span></div>
      <p id="cue" class="cue"></p>
      <p id="line" aria-live="polite"></p>
      <p id="feedback" class="feedback" hidden></p>
      <div id="choices" class="choices"></div><div class="conversation-controls"><button id="pause-conversation" class="quiet" type="button" hidden>Moment innehalten</button><span id="pause-caption" class="muted small" hidden>Die Figur kann eigenständig reagieren.</span></div>
    </section>
  </div>
  <aside class="panel journal" aria-label="Entdeckungsbuch">
    <div class="journal-head"><h2>Entdeckungsbuch</h2><span class="counter" id="progress">0</span></div>
    <p class="muted small">Hinweise bleiben in diesem Raum verfügbar. Die Kampagne speichert deinen Fortschritt automatisch.</p>
    <section id="investigation-goal" class="investigation-goal" hidden></section><div id="clues" class="clues"></div><div id="compare"></div><details id="connection-notebook" hidden><summary id="connection-title">Entdeckte Zusammenhänge</summary><div id="connections"></div></details><p id="investigation-message" role="status" aria-live="polite" hidden></p>
    <div id="puzzles"></div><details id="debrief" hidden><summary>Psychologische Einordnung der Szene</summary><div id="debrief-content"></div></details>
    <details id="object-details"><summary>Gegenstände als Liste</summary><div id="object-list" class="object-list"></div></details>
    <details><summary>Spielprinzip</summary><p>Untersuche Gegenstände und vergleiche Fundstücke. Sind alle benötigten Belege entdeckt, kannst du eine Untersuchung lösen und neue Gesprächsmöglichkeiten entdecken. Du kannst jederzeit gehen oder später weiter erkunden.</p></details>
    <button id="reset" type="button" class="quiet full" disabled>Raum neu starten</button>
  </aside>
</section>
</main>
<footer>Ein fiktionales Lernspiel, keine psychologische Diagnostik. <a href="about.php">Über das Projekt</a> · <a href="studio.php">Level Studio</a></footer>
<dialog id="inspection" aria-labelledby="inspection-title"><div class="modal-head"><span class="eyebrow">FUNDSTÜCK</span><button class="quiet" type="button" data-close="inspection" aria-label="Fundstück schließen">Schließen</button></div><div id="inspection-art" class="inspection-art"></div><h2 id="inspection-title"></h2><p id="inspection-text"></p><dl id="inspection-detail"></dl><button class="primary full" type="button" data-close="inspection">Zurück zum Raum</button></dialog>
<dialog id="settings" aria-labelledby="settings-title"><div class="modal-head"><h2 id="settings-title">Einstellungen</h2><button class="quiet" type="button" data-close="settings">Schließen</button></div><label class="setting"><span>Ton <small>Raumklang und Interaktionsklänge</small></span><input id="audio-enabled" type="checkbox"></label><label class="setting"><span>Lautstärke</span><input id="volume" type="range" min="0" max="100" step="5" value="35"></label><label class="setting"><span>Bewegung</span><select id="motion"><option value="system">Systemeinstellung</option><option value="reduced">Reduziert</option></select></label><label class="setting"><span>Objektmarkierungen <small>Die Objektliste bleibt verfügbar.</small></span><input id="markers" type="checkbox" checked></label><p class="muted small">Lautstärke und Anzeigeeinstellungen bleiben lokal gespeichert. Sound startet bei jedem Seitenaufruf erst nach einer aktiven Auswahl.</p><button class="primary full" type="button" data-close="settings">Fertig</button></dialog>
<dialog id="confirm" aria-labelledby="confirm-title"><h2 id="confirm-title"></h2><p id="confirm-text"></p><div class="modal-actions"><button type="button" data-close="confirm" class="quiet">Zurück</button><button id="confirm-action" class="primary" type="button">Bestätigen</button></div></dialog>
</body>
</html>
