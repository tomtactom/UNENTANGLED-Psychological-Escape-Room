<?php
declare(strict_types=1);
// Fictional story, independent of social outcome scoring.
return json_decode(<<<'DATA'
{
  "title": "Das siebte Fenster",
  "intro": "Ein Brief steckt unter der Eingangstür: „Vor Jahren haben wir in diesem Haus eine Ausstellung vorbereitet. Sechs Fenster, sechs Geschichten. Ein siebter Rahmen blieb leer. Wir haben die Unterlagen auf verschiedene Zimmer verteilt. Vielleicht findest du heraus, weshalb.“ Alex, Sam und Noor sind wieder hier. Du kannst sie kennenlernen, ihre Spuren verfolgen und am Ende deine eigene Entscheidung treffen.",
  "question": "Warum blieb der siebte Rahmen leer?",
  "characters": {
    "alex": {
      "role": "Gestaltet und organisiert",
      "bio": "Alex zeichnet gern Stadtansichten und entwirft Plakate. Bei gemeinsamen Projekten gerät Alex manchmal in Eile, weil die eigenen Ideen zu lange wachsen.",
      "detail": "Für die Ausstellung hat Alex die Fenster gezeichnet. Die Druckprobe enthält einen konkreten Beitrag – eine Erinnerung an die Freude am gemeinsamen Gestalten."
    },
    "sam": {
      "role": "Sammelt Erinnerungen",
      "bio": "Sam sammelt Fotos, mag lange Frühstücke und repariert alte Lampen. Gemeinsame Gewohnheiten geben Sam Halt.",
      "detail": "Sam schrieb die Einladung für das offene Haus. In der Erinnerung an das Projekt war der freie Platz ausdrücklich für noch unentschlossene Gäste gedacht."
    },
    "noor": {
      "role": "Bringt Menschen zusammen",
      "bio": "Noor kennt viele kleine Veranstaltungsorte, sammelt Musiklisten und hat Freude daran, einen Raum für unterschiedliche Menschen einzurichten.",
      "detail": "Noor kümmerte sich um die Materialliste und den Aufbau. Ein ruhiger Platz am Rand gehörte schon zur ursprünglichen Idee."
    }
  },
  "fragments": {
    "office": {
      "room": "office",
      "clue": "responsibility",
      "title": "Der Entwurf",
      "text": "Montag, 3. Mai – Alex zeichnet einen Entwurf für eine Ausstellung mit sechs Fenstern. Am unteren Rand steht: „Wer hat welche Aufgabe übernommen?“",
      "arrival": "Unter dem Projektplan liegt ein älteres Blatt mit sechs skizzierten Fenstern. Es wirkt nicht wie eine Präsentationsfolie."
    },
    "family": {
      "room": "family",
      "clue": "connection",
      "title": "Die Einladung",
      "text": "Dienstag, 4. Mai – Sam schreibt auf die Rückseite des Entwurfs: „Einladung zum offenen Haus. Jeder Platz bleibt frei, bis jemand zusagt.“",
      "arrival": "Auf der Rückseite des Familienfotos ist der Umriss eines Fensters zu erkennen. Sam erzählt, dass früher im Haus ein gemeinsames Projekt geplant war."
    },
    "cafe": {
      "room": "cafe",
      "clue": "connection",
      "title": "Die Materialliste",
      "text": "Mittwoch, 5. Mai – Noor ergänzt eine Liste mit Papier, Holz und sechs Rahmen. Neben jeder Sache steht, wer sie freiwillig beisteuert.",
      "arrival": "Neben dem Kassenbon ist ein alter Papierstreifen mit sechs Rahmen zu sehen. Noor erinnert sich an die Vorbereitungen einer Ausstellung."
    },
    "apartment": {
      "room": "apartment",
      "clue": "connection",
      "title": "Zwei Sichtweisen",
      "text": "Donnerstag, 6. Mai – Auf einer Karte stehen zwei unterschiedliche Beschreibungen desselben Fensters. Beide sind unterschrieben; keine wurde gestrichen.",
      "arrival": "Zwischen den Seiten des Buches steckt eine Karte. Auf beiden Seiten steht eine andere Beschreibung desselben Fensters."
    },
    "university": {
      "room": "university",
      "clue": "connection",
      "title": "Die Beschriftung",
      "text": "Freitag, 7. Mai – Eine Druckprobe führt die Beiträge von Alex, Sam und Noor getrennt auf. Unter der letzten Zeile ist Platz für weitere Namen.",
      "arrival": "Im Stapel der Versionen liegt eine alte Druckprobe. Die Namen aller drei Figuren stehen darauf, gemeinsam mit einem noch freien Feld."
    },
    "party": {
      "room": "party",
      "clue": "connection",
      "title": "Der leere Rahmen",
      "text": "Samstag, 8. Mai – Die Ausstellung wird eröffnet. Ein Foto zeigt sechs Fensterbilder und daneben einen absichtlich leeren Rahmen mit der Aufschrift „Deine Sicht“.",
      "arrival": "Auf der Getränkekarte ist ein kleiner leerer Rahmen abgebildet. Noor erkennt darin das Zeichen vom früheren offenen Haus."
    }
  },
  "challenge": {
    "type": "sequence",
    "prompt": "Setze die sechs historischen Fundstücke in die zeitliche Reihenfolge ihrer Entstehung. Die Reihenfolge der aktuellen Begegnungen spielt dabei keine Rolle.",
    "hint": "Die Daten auf den alten Blättern beschreiben dieselbe Woche im Mai.",
    "feedback": "Die historischen Daten ergeben noch keine durchgehende Woche. Vergleiche die Datumsangaben auf den Fundstücken.",
    "items": {
      "party": "Samstag, 8. Mai – Die Ausstellung wird eröffnet. Ein Foto zeigt sechs Fensterbilder und daneben einen absichtlich leeren Rahmen mit der Aufschrift „Deine Sicht“.",
      "office": "Montag, 3. Mai – Alex zeichnet einen Entwurf für eine Ausstellung mit sechs Fenstern. Am unteren Rand steht: „Wer hat welche Aufgabe übernommen?“",
      "apartment": "Donnerstag, 6. Mai – Auf einer Karte stehen zwei unterschiedliche Beschreibungen desselben Fensters. Beide sind unterschrieben; keine wurde gestrichen.",
      "cafe": "Mittwoch, 5. Mai – Noor ergänzt eine Liste mit Papier, Holz und sechs Rahmen. Neben jeder Sache steht, wer sie freiwillig beisteuert.",
      "university": "Freitag, 7. Mai – Eine Druckprobe führt die Beiträge von Alex, Sam und Noor getrennt auf. Unter der letzten Zeile ist Platz für weitere Namen.",
      "family": "Dienstag, 4. Mai – Sam schreibt auf die Rückseite des Entwurfs: „Einladung zum offenen Haus. Jeder Platz bleibt frei, bis jemand zusagt.“"
    },
    "answer": [
      "office",
      "family",
      "cafe",
      "apartment",
      "university",
      "party"
    ]
  },
  "reveal": "Die Ausstellung war nie unvollständig. Der siebte Rahmen wurde bewusst freigelassen: Er war für eine Sicht gedacht, die noch niemand kannte. Alex, Sam und Noor haben unterschiedliche Beiträge geleistet. Die alten Unterlagen dokumentieren, wie sie eine gemeinsame Idee entwickelten und Platz für eigene Entscheidungen ließen. Du hast ihre Geschichten neu zusammengesetzt. Deine eigene Perspektive braucht keinen vorgegebenen Platz.",
  "choices": {
    "write": {
      "label": "Ich lasse eine eigene Bildunterschrift im Haus zurück.",
      "text": "Du legst eine leere Karte mit deiner Bildunterschrift in den Rahmen. Die anderen Bilder bleiben an ihrem Platz. Die Ausstellung ist um eine weitere Perspektive gewachsen."
    },
    "open": {
      "label": "Ich lasse den Rahmen für einen anderen Menschen frei.",
      "text": "Du stellst den leeren Rahmen zurück ans Fenster. Der Platz bleibt offen. Sam richtet die anderen Bilder aus, Noor öffnet die Tür, Alex legt den Stift beiseite."
    },
    "leave": {
      "label": "Ich nehme die Geschichte mit und lasse das Haus unverändert.",
      "text": "Du gehst durch die Eingangstür. Im Haus bleiben die Bilder, der Rahmen und die unterschiedlichen Erinnerungen. Du entscheidest selbst, was du aus dieser Woche mitnimmst."
    }
  },
  "epilogue": "Die Tür bleibt offen. Jede Begegnung kann erneut erkundet werden; deine erste Geschichte bleibt erhalten."
}
DATA, true, 512, JSON_THROW_ON_ERROR);
