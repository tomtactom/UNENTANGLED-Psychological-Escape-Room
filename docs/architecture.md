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

## Präsentationsvertrag 0.2

Optionale level.presentation: chapter, location, time, description, ambience, actor (id, name, x, y, width, asset, variants, interaction) und exit (x, y, label). Knoten.presentation enthält pose und description. Objekt.kind und clue.detail (Liste aus label/value) liefern Darstellungsvarianten. Der öffentliche View enthält nur den aktuellen Cue, keine zukünftigen Dialoge oder NPC-Rohwerte. Die Frontend-Szene nutzt getrennte SVG-Raum- und Charakterlayer. Bewegungs- und Klangmodule lesen die öffentliche Projektion; kein Browser-Modul entscheidet über Rätsellösungen. Einstellungen werden im lokalen Browser gespeichert. Posenvarianten werden pro Figur über variants auf SVG-Dateien abgebildet; ohne Variante wird die Basisgrafik verwendet.

## Psychologische Domäne 0.3

Siehe [psychology-engine.md](psychology-engine.md). Der Sitzungsvertrag verwendet schemaVersion 2; v1 wird mit erhaltener Raumposition, Hinweisen und groben NPC-Werten migriert. Der öffentliche View enthält nur aktuelle Dialogvariante, Körpersprache, Raumklima und nach Abschluss eine redaktionelle Einordnung. Rohwerte und interne Historie bleiben serverseitig.

## Roadmap

A. Immersion (0.2): Sound, Figurenanimation, visuelle Hinweise, überarbeitete Raumoberfläche. Browser- und menschliches Playtesting ergänzen.
B. Graph-Validator: vollständige Erreichbarkeit, Zyklen, optionale Hinweise, Inhaltsversionierung.
C. Multiroom: Lobby, Kampagnenzustand, Rückkehr und wiederkehrende Figuren, persistente Spielstände.
D. Psychologische Engine: Motiv- und Schemaaktivierung, Beziehungsspeicher, kontextabhängige Utility-Bewertung; authored events bleiben dramaturgischer Rahmen. Reproduzierbare Seeds und Debug-Trace ergänzen.
E. Level Studio: visuelle Graphen, Szenen-Editor, sichere Import-/Exportformate, Authentifizierung.
F. Optional: Multiplayer über PHP-Polling, Forschungsmodus mit expliziter Einwilligung und separatem Datenspeicher.

## Designprinzipien

Erleben vor Erklärung, mehrere legitime Ausgänge, jederzeitiges Verlassen, kein Diagnose- oder Moral-Score. Absichten realer Personen bleiben ungewiss; echte Hilfsbedürftigkeit und mehrdeutige Interaktionen sind in späteren Szenarien gleichwertig abzubilden.

## Betrieb

Nur öffentliche Assets ausliefern; interne Verzeichnisse auf Apache und nginx sperren. PHP-Fehler nicht öffentlich anzeigen. Keine produktiven Sitzungen oder Secrets in Git. Vor öffentlichem Betrieb rechtliche Angaben, Serverkonfiguration, CSRF- und Zugriffstests, Session-Lebensdauer und Last prüfen.
