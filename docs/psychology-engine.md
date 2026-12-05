# Psychological Engine 0.3

## Theorie und Implementierungsgrenze

Sachse (2021), *Warum Gespräche scheitern*, DOI 10.1007/978-3-662-63475-2: Kapitel 5 (MDHR), 6 (Beziehungsmotive, Beziehungskredit, Komplementarität), 7 (Schemata), 8 (Normen und Regeln), 9 (Reziprozität, Images, Appelle), 14 (Gegenstrategien). Die Architektur übersetzt diese Konzepte in eine fiktive Simulation. Alle Parameter, Schwellenwerte, Trigger und Texte sind redaktionelle Designentscheidungen ohne empirische Kalibrierung. Es gibt keinen Score für reale Menschen, keine Diagnose, keine Erkennung realer Manipulationen.

## Pipeline

1. Eine zugelassene Dialogoption liefert serverseitige Signale: tags, motives, tension, frustration, trust, exchange, optional credit.
2. MotiveEngine: sechs stabile Gewichtungen, Aktivierung und Zufriedenheit getrennt. Aktivierung nimmt ab und reagiert auf kontextuelle Signale; positive Signale können motivbezogene Zufriedenheit erhöhen.
3. SchemaEngine: Trigger und Puffer verändern Selbst-/Beziehungsschemaaktivierung; Sensitivität und vorherige Aktivierung wirken zusammen. Normen referenzieren Selbstschemata, Regeln Beziehungsschemata. Rigidity gewichtet Kompensationsdruck. Ein hoher Aktivierungswert ist keine Diagnose.
4. RelationshipEngine: gerichteter Beziehungskredit und Vertrauen verändern sich durch komplementäre Signale und Ereignisse; Reziprozität beschreibt beobachteten Austausch, keine Schuld.
5. PsychologyEngine: aggregiert Zustände, begrenzt numerische Werte, aktualisiert Historie und wählt über RegulationEngine eine redaktionell definierte situative Reaktion. Authentische und kompensatorische Strategien besitzen explizite Ziele; letztere können Images/Appelle enthalten. Seit 0.6 unterstützt die RegulationEngine eine gewichtete Utility-Auswahl. Ältere Inhalte ohne utility nutzen weiterhin die deterministische Regelreihenfolge.
6. GameEngine: der redaktionelle Dialoggraph bleibt für dramaturgische Übergänge verantwortlich; die psychologische Engine verändert Text/Körpersprache innerhalb des Zielknotens. Eine Grenze und das Verlassen bleiben unabhängig vom NPC-Zustand verfügbar. Nach Abschluss werden ausschließlich tatsächlich erlebte Reaktionsarten in Textform eingeblendet. Das initiale Image ist im Profil hinterlegt; bei neuen Sitzungen dokumentiert die Historie die Anfangsreaktion und die Reaktionen nach Dialogentscheidungen.

## Inhaltsvertrag

npc.motives, initialActivation, initialSatisfaction: exakt sechs keys (recognition, importance, reliability, solidarity, autonomy, boundaries), 0–100. schemas: ID -> type self/relationship, belief, sensitivity, initial, triggers, buffers. norms/rules: ID -> schema, text, rigidity, triggers. relationship.credit: 0–100. strategies: ID -> mode authentic/compensatory, goal, optional image/appeal. node.defaultStrategy ist erforderlich; reactions sind geordnete Bedingungen (min/max) auf tension, pressure, credit, trust, schemaPeak, reciprocity sowie motive.<id>.activation und motive.<id>.satisfaction. variants mappt Strategie auf line/presentation. choices.signal enthält tags und optionale signed deltas; ContentRepository validiert Referenzen und Werte.

## Persistenz / Privacy

schemaVersion 2: NPC-Rohdaten bleiben im serverseitigen Raumzustand, Historie höchstens 50 Einträge. Migration von v1 behält Dialogposition und Hinweise und erhöht die Revision; neue Motive/Schemata starten mit authored Werten, alte Rohwerte tension/trust/frustration bleiben soweit vorhanden. Keine Rückrechnung früherer psychologischer Ereignisse. Kein Forschungsdatensatz. Die öffentliche API liefert keine Rohwerte, Profile, Regeln oder zukünftigen Reaktionen. Der öffentlich zugängliche GitHub-Quellcode enthält naturgemäß die fiktiven Inhalte.

## Teststrategie

Deterministische Tests für Aktivierung, Sättigung, Puffer, Norm-Regel-Zuordnung, Komplementarität, Beziehungskredit, Reziprozität, kontextabhängige Strategien, gleiche Knoten mit unterschiedlichen Reaktionen, Migration, Zustandserhalt, alle sechs Ausgänge und öffentliches DTO. Browser-Test für optionales Debriefing nach Abschluss. 0.4 erweitert die Welt und persistente Beziehungen (siehe game-world.md); 0.6 erweitert die Strategieentscheidung durch Utility AI (siehe dynamic-behaviour.md).
