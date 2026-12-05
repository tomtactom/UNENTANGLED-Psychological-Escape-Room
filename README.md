# UNENTANGLED — Psychological Escape Room

Ein atmosphärisches, datengetriebenes Browser-Adventure über zwischenmenschliche Dynamiken. Version 0.3.0: Psychological Engine + erster spielbarer Raum „Freitag, 16:45 Uhr“.

## Start

PHP 8.1+ (empfohlen: eine aktuell unterstützte PHP-Version), Apache 2.4, moderne Browser. Keine Datenbank, kein Composer, kein Node.js, keine externe API.

**Plesk:** Repository direkt in das eingestellte Dokumentenstammverzeichnis (typischerweise httpdocs) deployen. index.php liegt direkt im Repository-Root. HTTPS aktivieren. Apache-Verarbeitung und .htaccess erlauben; falls Options serverseitig gesperrt ist, Directory Listing über Plesk deaktivieren und die Options-Zeile entfernen. Bei nginx-Reverse-Proxy direkten Zugriff auf /app/, /content/, /tests/, /docs/ und /.git/ über nginx ebenfalls sperren; statische Auslieferung darf diese Sperren nicht umgehen. Das Git-Metadatenverzeichnis nicht deployen. Nach Deployment insbesondere die Sperren per HTTP prüfen.

Lokal: PHP-Entwicklungsserver mit Router starten: php -S 127.0.0.1:8080 dev-router.php. Nur lokal verwenden. Anschließend http://127.0.0.1:8080 öffnen.

Tests: php tests/smoke.php. GitHub Actions führt zusätzlich HTTP- und Chromium-Browsertests aus (Playwright/Node nur in der Testumgebung, keine Produktionsabhängigkeit). PHP-Syntaxprüfung für alle PHP-Dateien mit php -l. Zusätzlich Browser- und HTTP-Tests vor öffentlichem Betrieb.

## Architektur

- index.php: UI-Einstieg; assets: SVG-Szenen, Figurenframes, Styles und Frontend-JavaScript.
- assets/js/scene.js: datengetriebenes Rendering, Hotspots und Figurenposen.
- assets/js/audio.js: optionaler prozeduraler Raumklang und Interaktionssound (Web Audio API).
- assets/js/preferences.js: lokale Anzeige- und Soundeinstellungen.
- api/game.php: versionierte, CSRF-geschützte Spielaktionen; PHP-Sitzung.
- app/GameEngine.php: Zustandsübergänge, Hinweise, Rätsel, sichtbare Projektion.
- app/PsychologyEngine.php: koordiniert Motiv-, Schema-, Beziehungs- und Regulationsmodelle.
- app/MotiveEngine.php, SchemaEngine.php, RelationshipEngine.php, RegulationEngine.php: getrennte, testbare Domänenmodule.
- app/ContentRepository.php: Level-Registry und Referenzvalidierung.
- content/office.php: JSON-Leveldaten im PHP-Wrapper (kein statischer JSON-Download).
- docs/architecture.md: Datenvertrag und Roadmap.
- tests/smoke.php: grundlegende Domänentests.

## Gameplay

Gegenstände untersuchen, Hinweise kombinieren, Dialogoptionen freischalten, Entscheidungen treffen. Sechs Ausgänge einschließlich jederzeit möglichem Verlassen. Spielstand bleibt während der PHP-Sitzung erhalten. Kein richtig/falsch-Score.

## Immersion (0.2)

Neu: detaillierter SVG-Raum mit Licht und Partikeln, drei Figurenposen, dezente Idle-Animation, zustandsabhängiges Raumklima, lesbare nonverbale Hinweise, Fundstück-Detailansicht, Endsequenz, optionale Klangkulisse und Soundeffekte. Die Objektliste, Tastaturbedienung, Systempräferenz für reduzierte Bewegung und lokale Einstellungen bieten alternative Zugänge. Ton bleibt nach jedem Seitenaufruf bis zur aktiven Wiedergabeentscheidung aus. Lautstärke und Anzeigeeinstellungen bleiben lokal erhalten. Keine Audio- oder Bilddownloads externer Dienste.

## Psychological Engine (0.3)

Sechs Beziehungsmotive mit stabiler Hierarchie, situativer Aktivierung und Zufriedenheit; Selbst- und Beziehungsschemata mit Triggern und Puffern; kompensatorische Normen/Regeln; gerichteter Beziehungskredit, Vertrauen und beobachtete Reziprozität; kontextabhängige authentische und kompensatorische Reaktionen innerhalb redaktioneller Dialogknoten. Das Entdeckungsbuch enthält optional nach Szenenende eine psychologische Einordnung. Alte Sitzungsstände behalten Raum, Hinweise und Dialogposition; neue Zustände werden initialisiert, die frühere psychologische Geschichte wird nicht nachträglich erfunden.

## Psychologische Grundlage

Sachse, R. (2021). *Warum Gespräche scheitern: Gelassen mit schwierigen Menschen umgehen*. Springer. https://doi.org/10.1007/978-3-662-63475-2

Originale fiktionale Szenen und Grafiken; kein Buchtext übernommen. Die Simulationswerte sind Game-Design-Parameter und keine diagnostischen Messwerte. Das Spiel ersetzt keine Psychotherapie. Kein externer Dienst und keine Forschungsdatenerhebung im Prototyp.

## Status und Ausblick

Die Grundversion nutzt redaktionell definierte Dialoggraphen und datengetriebene Zustandsänderungen. Vollständige Utility AI (0.6), mehrere Räume, dauerhaftes Speichern, Level-Editor, Multiplayer und Forschungsmodus sind geplant, nicht implementiert. Die bestehende LICENSE bleibt unverändert. Betreiberbezogene Rechtsinformationen und Hosting-Sicherheitsprüfung vor Veröffentlichung ergänzen.
