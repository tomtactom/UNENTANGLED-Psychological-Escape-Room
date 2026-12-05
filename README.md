## Neues Mystery-Abenteuer – 0.13

Der neue Spielmodus **Die Lichtprobe** ist über die Startseite oder `mystery.php` erreichbar. Er integriert die Gameplay-Neugestaltung (0.10), die soziale Simulation (0.11), die subjektiven Perspektiven und das neue Geheimnis (0.12) sowie die frei begehbare Spielwelt (0.13). Die klassische Kampagne 0.9 bleibt vollständig erhalten. Eigenes Inventar und separater persistenter Spielstand, fünf Orte, drei autonome Figuren, ein physischer Lichtweg, ein Belegnetz und mehrere Abschlüsse. Spielbar ohne externe Dienste.

Die optionale lokale Spielevaluation ist bereits integriert; menschliche Playtests und die darauf aufbauende Balancephase 0.14 bleiben offen. [Entwicklungsdokumentation](docs/mystery-adventure.md) · [Playtest-Protokoll](docs/mystery-playtest.md)

# UNENTANGLED — Psychological Escape Room

Ein atmosphärisches, datengetriebenes Browser-Adventure über zwischenmenschliche Dynamiken. Version 0.9.0: Narrative & Playtesting — Das siebte Fenster, ein zusammenhängendes Geheimnis und freiwillige lokale Spielauswertung.

## Start

PHP 8.1+ (empfohlen: eine aktuell unterstützte PHP-Version), Apache 2.4, moderne Browser. Keine Datenbank, kein Composer, kein Node.js, keine externe API.

**Plesk:** Repository direkt in das eingestellte Dokumentenstammverzeichnis (typischerweise httpdocs) deployen. index.php liegt direkt im Repository-Root. HTTPS aktivieren. Apache-Verarbeitung und .htaccess erlauben; falls Options serverseitig gesperrt ist, Directory Listing über Plesk deaktivieren und die Options-Zeile entfernen. Bei nginx-Reverse-Proxy direkten Zugriff auf /app/, /content/, /tests/, /docs/ und /.git/ über nginx ebenfalls sperren; statische Auslieferung darf diese Sperren nicht umgehen. Das Git-Metadatenverzeichnis nicht deployen. Nach Deployment insbesondere die Sperren per HTTP prüfen.

Lokal: PHP-Entwicklungsserver mit Router starten: php -S 127.0.0.1:8080 dev-router.php. Nur lokal verwenden. Anschließend http://127.0.0.1:8080 öffnen.

Tests: php tests/smoke.php, php tests/psychology.php, php tests/campaign.php, php tests/dynamic.php. GitHub Actions führt zusätzlich HTTP- und Chromium-Browsertests aus (Playwright/Node nur in der Testumgebung, keine Produktionsabhängigkeit). PHP-Syntaxprüfung für alle PHP-Dateien mit php -l. Zusätzlich Browser- und HTTP-Tests vor öffentlichem Betrieb.

## Architektur

- index.php: UI-Einstieg; assets: SVG-Szenen, Figurenframes, Styles und Frontend-JavaScript.
- assets/js/scene.js: datengetriebenes Rendering, Hotspots und Figurenposen.
- assets/js/audio.js: optionaler prozeduraler Raumklang und Interaktionssound (Web Audio API).
- assets/js/preferences.js: lokale Anzeige- und Soundeinstellungen.
- api/game.php: versionierte, CSRF-geschützte Spielaktionen; PHP-Sitzung und persistenter Spielstand.
- app/CampaignEngine.php: Lobby, Raumzustände, Freischaltungen, Fortschritt, Beziehungen.
- app/SaveRepository.php: atomare Speicherung mit Sperren und pseudonymem Cookie.
- assets/js/world.js: Lobby und Kampagnenchronik.
- app/GameEngine.php: Zustandsübergänge, Hinweise, Rätsel, sichtbare Projektion.
- app/PsychologyEngine.php: koordiniert Motiv-, Schema-, Beziehungs- und Regulationsmodelle.
- app/MotiveEngine.php, SchemaEngine.php, RelationshipEngine.php, RegulationEngine.php: getrennte, testbare Domänenmodule.
- app/ContentRepository.php: Level-Registry und Referenzvalidierung.
- content/world.php: Raumregister und Freischaltgraph; content/characters.php: gemeinsame Figurenprofile; sechs Leveldateien mit JSON-Daten in PHP-Wrappern.
- docs/architecture.md: Datenvertrag und Roadmap.
- tests/smoke.php: grundlegende Domänentests.

## Gameplay

Gegenstände untersuchen, Hinweise kombinieren, Dialogoptionen freischalten, Entscheidungen treffen. 31 Ausgänge in sechs Räumen einschließlich jederzeit möglichem Verlassen. Raumstände und Kampagne werden serverseitig automatisch gespeichert. Kein richtig/falsch-Score.

## Narrative & Playtesting (0.9)

Die Rahmenhandlung „Das siebte Fenster“ verbindet alle sechs Räume. Figurenbiografien, historische Spuren, eine eigene Schlussillustration, ein Rekonstruktionsrätsel und drei frei wählbare Abschlüsse ergänzen die Kampagne. Die letzte Tür öffnet sich durch das Archiv und die historischen Spuren, unabhängig vom gewählten Gesprächsausgang.

Der freiwillige Playtest erfasst ungefähre Vordergrundzeit, Aktionsanzahlen pro Raum, Fortschritt und sechs freiwillige Bewertungen ausschließlich lokal im Browser. JSON- und CSV-Export sowie Löschung sind verfügbar. Keine automatische Telemetrie. Siehe [docs/narrative.md](docs/narrative.md) und [docs/playtesting.md](docs/playtesting.md).

## Living World (0.8)

Zehn Ereignisse mit 38 Varianten, darunter Konsequenzen für alle 31 Gesprächsausgänge. Die erste abgeschlossene Begegnung legt die Folge fest; neue Räume und freiwilliges Warten in der Lobby lassen die Spielzeit fortschreiten. Alex, Sam und Noor pflegen eigene Beziehungen und treffen abhängig von ihren gemeinsamen Erfahrungen Entscheidungen. Nachrichten, Dialogausschnitte, optionale Folgegespräche und physische Spuren im Raum machen das sichtbar. Kein Echtzeitdienst, keine Push-Nachrichten und kein Zwang zur Interaktion. Der geschützte Studio-Editor unterstützt Ereignis-JSON und Kampagnenvorschau. Details: [docs/living-world.md](docs/living-world.md).

## Core Gameplay (0.7)

Sechs unterschiedliche Untersuchungen: Belegpaar, Einordnung, Zeitlinie, Perspektivwechsel, Beitragszuordnung und Hypothesenprüfung. Entdecke vier Fundstücke pro Raum, vergleiche beliebige Paare und beantworte die jeweilige Aufgabe. Eine gelöste Untersuchung öffnet einen konkreten Gesprächsweg und legt eine Spur im Archiv ab. Alle 36 Paare der ursprünglichen Fundstücke besitzen eigene Vergleichstexte. Das Archiv verbindet die sechs Spuren zu einer abschließenden Aufgabe. Der Ausstieg bleibt jederzeit möglich; die Fundstücke können danach ohne Änderung der ursprünglichen Begegnung weiter erkundet werden.

Die psychologische Engine bleibt im Hintergrund. Alle Lösungsschlüssel liegen serverseitig. Bestehende Spielstände und ältere benutzerdefinierte Bundles bleiben kompatibel. Siehe [docs/core-gameplay.md](docs/core-gameplay.md).

## Dynamic Behaviour (0.6)

Alle 25 aktiven Dialogknoten der sechs Räume verfügen über Utility-Kandidaten. Die Figuren wählen aus redaktionell definierten Strategien anhand von gewichteten Motiven, Affekt, Schemata, Normen, Regeln, Beziehung und Erfahrungen. Eine freiwillige Gesprächspause ermöglicht eigenständige Reaktionen und zusätzliche Gesprächsangebote. Wiederkehrende Figuren übernehmen Erfahrungen aus der ersten abgeschlossenen Begegnung; Replays bleiben isoliert. Die Studio-Vorschau enthält Utility-Rangliste, Entscheidungskomponenten und optionalen Seed. Bestehende Bundles ohne Utility-Daten behalten die bisherige Logik. Details: [docs/dynamic-behaviour.md](docs/dynamic-behaviour.md).

## Level Studio (0.5)

Öffnen: studio.php. Der Zugang ist standardmäßig deaktiviert. Konfiguriere einen mit PHP password_hash erzeugten Hash als Server-Umgebungsvariable UNENTANGLED_STUDIO_PASSWORD_HASH (kein Klartextpasswort). Alternativ app/studio-config.example.php als app/studio-config.php kopieren und den Hash eintragen. Anleitung: docs/level-studio.md. Kein vorgegebenes Passwort. HTTPS im produktiven Betrieb.

Szenenmarker ziehen, Dialoggraphen bearbeiten, Räume und Figuren duplizieren, Hinweise, Rätsel, Ereignissignale, psychologische Profile und Freischaltungen bearbeiten. Entwürfe werden privat gespeichert und vor Speicherung validiert. Der JSON-Export dient als übertragbares Release; die Aktivierung erfolgt explizit durch die betreibende Person. Vorschau verwendet die echte PHP-Engine isoliert vom Spielstand. Keine Server-Code- oder SVG-Uploads.

## Game World (0.4)

| Raum | Thema | Figur |
|---|---|---|
| Büro | Aufgaben und Verantwortung | Alex |
| Familienessen | Normen und Autonomie | Sam |
| Café | Reziprozität und Solidarität | Noor |
| Wohnung | Schemata und Grenzen | Sam |
| Universität | Anerkennung und Verantwortung | Alex |
| Party | Mehrdeutige Signale und Störgefühle | Noor |

Die erste abgeschlossene Begegnung verändert die Beziehung der Figur und öffnet weitere Türen. Das gilt auch beim Verlassen. Die Lobby erlaubt das Unterbrechen/Fortsetzen und zeigt Entdeckungen, Ausgänge und eine Chronik. Alternative Durchläufe können neue Endings entdecken, ändern die erste Geschichte jedoch nicht. Kein moralischer Punktwert.

### Speicherbetrieb

Das PHP-Konto benötigt Schreibzugriff auf app/storage/ (Standard). Empfohlen: UNENTANGLED_SAVE_DIR auf ein beschreibbares Verzeichnis außerhalb des Webroots setzen. App-Verzeichnis inklusive Speicher sowie .git/.github auch im nginx-Proxy sperren. Keine gespeicherten Dateien deployen oder in Git aufnehmen. Save-Dateien werden mit einem 256-Bit-Zufallstoken im HttpOnly-Cookie referenziert; Dateiname ist dessen Hash. Lokale Einstellungen bleiben unabhängig. Spielstand verfällt 90 Tage nach der letzten erfolgreichen Änderung; das Cookie läuft 90 Tage nach dem letzten Abruf ab. Der CLI-Befehl php tests/purge-saves.php entfernt abgelaufene Dateien, idealerweise täglich per Plesk-Aufgabe. Die Kampagnenrücksetzung überschreibt den gesamten Spielstand mit einem leeren Zustand. Kein Konto, keine Synchronisierung zwischen Geräten.

## Immersion (0.2)

Neu: detaillierter SVG-Raum mit Licht und Partikeln, drei Figurenposen, dezente Idle-Animation, zustandsabhängiges Raumklima, lesbare nonverbale Hinweise, Fundstück-Detailansicht, Endsequenz, optionale Klangkulisse und Soundeffekte. Die Objektliste, Tastaturbedienung, Systempräferenz für reduzierte Bewegung und lokale Einstellungen bieten alternative Zugänge. Ton bleibt nach jedem Seitenaufruf bis zur aktiven Wiedergabeentscheidung aus. Lautstärke und Anzeigeeinstellungen bleiben lokal erhalten. Keine Audio- oder Bilddownloads externer Dienste.

## Psychological Engine (0.3)

Sechs Beziehungsmotive mit stabiler Hierarchie, situativer Aktivierung und Zufriedenheit; Selbst- und Beziehungsschemata mit Triggern und Puffern; kompensatorische Normen/Regeln; gerichteter Beziehungskredit, Vertrauen und beobachtete Reziprozität; kontextabhängige authentische und kompensatorische Reaktionen innerhalb redaktioneller Dialogknoten. Das Entdeckungsbuch enthält optional nach Szenenende eine psychologische Einordnung. Alte Sitzungsstände behalten Raum, Hinweise und Dialogposition; neue Zustände werden initialisiert, die frühere psychologische Geschichte wird nicht nachträglich erfunden.

## Psychologische Grundlage

Sachse, R. (2021). *Warum Gespräche scheitern: Gelassen mit schwierigen Menschen umgehen*. Springer. https://doi.org/10.1007/978-3-662-63475-2

Originale fiktionale Szenen und Grafiken; kein Buchtext übernommen. Die Simulationswerte sind Game-Design-Parameter und keine diagnostischen Messwerte. Das Spiel ersetzt keine Psychotherapie. Kein externer Dienst und keine Forschungsdatenerhebung im Prototyp.

## Status und Ausblick

Die Grundversion nutzt redaktionell definierte Dialoggraphen und datengetriebene Zustandsänderungen. Multiplayer und Forschungsmodus sind geplant, nicht implementiert. Die bestehende LICENSE bleibt unverändert. Betreiberbezogene Rechtsinformationen und Hosting-Sicherheitsprüfung vor Veröffentlichung ergänzen.
