# Architektur und Weiterentwicklung

## Datenvertrag 1

Ein Level hat eine eindeutige id, title, subtitle, scene, start, exit, npc, objects, clues, puzzles, nodes. Object verweist auf clue und enthält Prozentkoordinaten x/y. Puzzle verweist auf requires (Hinweis-IDs) und reward. Jeder Dialogknoten enthält speaker, line und choices als ID-Map. Choice hat label, next, optionale requires und effects. Endknoten enthalten ending, line und feedback. Die Engine akzeptiert nur im aktuellen Zustand verfügbare Aktionen.

## Zustandsmodell

Session enthält schemaVersion, level, revision, node, clues, solved, npc, events, notice. Der Browser erhält nur die sichtbare Projektion, keine vollständigen Graphen oder NPC-Werte. Jede erfolgreiche Aktion erhöht revision; veraltete Anfragen liefern HTTP 409. PHP-Sitzung sperrt parallele Schreibzugriffe (Standard-Dateihandler). Events sind auf 100 Einträge je Sitzung begrenzt.

## Neue Inhalte

1. Leveldaten als JSON in einem PHP-Wrapper anlegen.
2. Level in ContentRepository registrieren.
3. SVG mit passenden Prozent-Hotspots erstellen.
4. Szenario auf erreichbare Endings und plausible Konsequenzen prüfen.
5. Levelauswahl und Zustandswechsel ergänzen (aktuell ist office im API-Einstieg fest gewählt).

## Roadmap

A. Vertical Slice ausbauen: Sound, Figurenanimation, visuelle Hinweise, responsives Playtesting.
B. Graph-Validator: vollständige Erreichbarkeit, Zyklen, optionale Hinweise, Inhaltsversionierung.
C. Multiroom: Lobby, Kampagnenzustand, Rückkehr und wiederkehrende Figuren, persistente Spielstände.
D. Psychologische Engine: Motiv- und Schemaaktivierung, Beziehungsspeicher, kontextabhängige Utility-Bewertung; authored events bleiben dramaturgischer Rahmen. Reproduzierbare Seeds und Debug-Trace ergänzen.
E. Level Studio: visuelle Graphen, Szenen-Editor, sichere Import-/Exportformate, Authentifizierung.
F. Optional: Multiplayer über PHP-Polling, Forschungsmodus mit expliziter Einwilligung und separatem Datenspeicher.

## Designprinzipien

Erleben vor Erklärung, mehrere legitime Ausgänge, jederzeitiges Verlassen, kein Diagnose- oder Moral-Score. Absichten realer Personen bleiben ungewiss; echte Hilfsbedürftigkeit und mehrdeutige Interaktionen sind in späteren Szenarien gleichwertig abzubilden.

## Betrieb

Nur öffentliche Assets ausliefern; interne Verzeichnisse auf Apache und nginx sperren. PHP-Fehler nicht öffentlich anzeigen. Keine produktiven Sitzungen oder Secrets in Git. Vor öffentlichem Betrieb rechtliche Angaben, Serverkonfiguration, CSRF- und Zugriffstests, Session-Lebensdauer und Last prüfen.
