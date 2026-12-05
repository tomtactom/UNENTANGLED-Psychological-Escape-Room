# Architektur und Weiterentwicklung

## Datenvertrag 1

Ein Level hat eine eindeutige id, title, subtitle, scene, start, exit, npcId, objects, clues, puzzles, nodes. ContentRepository ergänzt npc aus dem gemeinsamen Figurenregister. Object verweist auf clue und enthält Prozentkoordinaten x/y. Puzzle verweist auf requires (Hinweis-IDs) und reward. Jeder Dialogknoten enthält speaker, line und choices als ID-Map. Choice hat label, next, optionale requires und signal (psychologische Signale). Endknoten enthalten ending, line und feedback. Die Engine akzeptiert nur im aktuellen Zustand verfügbare Aktionen.

## Zustandsmodell

Ein Raumzustand enthält schemaVersion, level, revision, node, clues, solved, npc, events, notice. Der Browser erhält nur die sichtbare Projektion, keine vollständigen Graphen oder NPC-Werte. Jede erfolgreiche Aktion erhöht revision; veraltete Anfragen liefern HTTP 409. CampaignEngine verwendet eine eigene globale Revision. SaveRepository sperrt parallele Schreibzugriffe zusätzlich auf Dateiebene. Events sind auf 100 Einträge je Sitzung begrenzt.

## Neue Inhalte

1. Leveldaten als JSON in einem PHP-Wrapper anlegen.
2. Level und Freischaltabhängigkeiten in content/world.php registrieren.
3. SVG mit passenden Prozent-Hotspots erstellen.
4. Szenario auf erreichbare Endings und plausible Konsequenzen prüfen.
5. Passendes Figurenprofil in content/characters.php referenzieren. Die Lobby wird aus dem Register generiert.

## Präsentationsvertrag 0.2

Optionale level.presentation: chapter, location, time, description, ambience, actor (id, name, x, y, width, asset, variants, interaction) und exit (x, y, label). Knoten.presentation enthält pose und description. Objekt.kind und clue.detail (Liste aus label/value) liefern Darstellungsvarianten. Der öffentliche View enthält nur den aktuellen Cue, keine zukünftigen Dialoge oder NPC-Rohwerte. Die Frontend-Szene nutzt getrennte SVG-Raum- und Charakterlayer. Bewegungs- und Klangmodule lesen die öffentliche Projektion; kein Browser-Modul entscheidet über Rätsellösungen. Einstellungen werden im lokalen Browser gespeichert. Posenvarianten werden pro Figur über variants auf SVG-Dateien abgebildet; ohne Variante wird die Basisgrafik verwendet.

## Psychologische Domäne 0.3

Siehe [psychology-engine.md](psychology-engine.md). Der Sitzungsvertrag verwendet schemaVersion 2; v1 wird mit erhaltener Raumposition, Hinweisen und groben NPC-Werten migriert. Der öffentliche View enthält nur aktuelle Dialogvariante, Körpersprache, Raumklima und nach Abschluss eine redaktionelle Einordnung. Rohwerte und interne Historie bleiben serverseitig.

## Kampagne 0.4

Siehe [game-world.md](game-world.md). Kampagnenzustand umschließt mehrere Raumzustände; Beziehungen werden bei der ersten Beendigung pro Raum in ein gemeinsames Ledger übertragen. Replays werden isoliert. Die API projiziert Lobby-Metadaten oder den aktuellen Raum; private Zustände verbleiben im SaveRepository.

## Roadmap

A. Immersion (0.2): Sound, Figurenanimation, visuelle Hinweise, überarbeitete Raumoberfläche. Browser- und menschliches Playtesting ergänzen.
B. Graph-Validator: vollständige Erreichbarkeit, Zyklen, optionale Hinweise, Inhaltsversionierung.
C. Multiroom (0.4): Lobby, Kampagnenzustand, Rückkehr, wiederkehrende Figuren und persistente Spielstände implementiert.
D. Psychologische Engine: Motiv- und Schemaaktivierung, Beziehungsspeicher, kontextabhängige Utility-Bewertung; authored events bleiben dramaturgischer Rahmen. Reproduzierbare Seeds und Debug-Trace ergänzen.
E. Level Studio: visuelle Graphen, Szenen-Editor, sichere Import-/Exportformate, Authentifizierung.
F. Optional: Multiplayer über PHP-Polling, Forschungsmodus mit expliziter Einwilligung und separatem Datenspeicher.

## Designprinzipien

Erleben vor Erklärung, mehrere legitime Ausgänge, jederzeitiges Verlassen, kein Diagnose- oder Moral-Score. Absichten realer Personen bleiben ungewiss; echte Hilfsbedürftigkeit und mehrdeutige Interaktionen sind in späteren Szenarien gleichwertig abzubilden.

## Betrieb

Nur öffentliche Assets ausliefern; interne Verzeichnisse auf Apache und nginx sperren. PHP-Fehler nicht öffentlich anzeigen. Keine produktiven Sitzungen oder Secrets in Git. Vor öffentlichem Betrieb rechtliche Angaben, Serverkonfiguration, CSRF- und Zugriffstests, Session-Lebensdauer und Last prüfen.

## Dynamisches Figurenverhalten 0.6

UtilityEngine bewertet zugelassene Handlungsalternativen, BehaviourMemory verarbeitet Erfahrungen und protokolliert Entscheidungen. PsychologyEngine integriert beides; GameEngine erlaubt begrenzte Pausenschritte und bedingte NPC-Angebote. Details und Inhaltsvertrag: [dynamic-behaviour.md](dynamic-behaviour.md).

## Core Gameplay 0.7

InvestigationEngine validates and evaluates data-only puzzle challenges; GameEngine preserves independent exploration and dialogue states. CampaignEngine projects a separate archive goal. The browser shares investigation.js between game and Studio. See [core-gameplay.md](core-gameplay.md).

## Living World 0.8

LivingWorldEngine schedules authored events on the logical campaign clock, manages independent peer links and message/response state. ContentRepository includes content/living.php in built-in bundles; StudioValidator checks catalog references and all source endings. The public UI shares living.js between the game and campaign preview. See [living-world.md](living-world.md).

## Narrative & Playtesting 0.9

NarrativeEngine projects evidence-gated story fragments, biographies and finale state. The browser renders narrative.js and uses the existing investigation component. playtest.js is a separate opt-in browser-only aggregation module; it has no server endpoint. See [narrative.md](narrative.md) and [playtesting.md](playtesting.md).

## Mystery Adventure 0.13

MysteryEngine provides a separate persistent adventure mode with authoritative action processing, inventory, movement, authored object effects, dynamic utility-based NPC tasks, evidence and a physical ray-routing puzzle. The shared mystery-ui.js renderer serves the public adventure and authenticated Studio preview. Existing campaign APIs and save state stay unchanged. See [mystery-adventure.md](mystery-adventure.md).
