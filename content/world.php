<?php
declare(strict_types=1);
// Authored fictional content.
return json_decode(<<<'DATA'
[
  {
    "id": "office",
    "title": "Freitag, 16:45 Uhr",
    "room": "Das Büro",
    "theme": "Eine offene Aufgabe",
    "summary": "Ein Feierabend, eine offene Präsentation und eine Bitte.",
    "actor": "alex",
    "requires": [],
    "chapter": "01"
  },
  {
    "id": "family",
    "title": "Ein Platz am Tisch",
    "room": "Das Familienessen",
    "theme": "Ein wiederkehrender Termin",
    "summary": "Ein gemeinsamer Sonntag trifft auf eigene Pläne.",
    "actor": "sam",
    "requires": [
      "office"
    ],
    "chapter": "02"
  },
  {
    "id": "cafe",
    "title": "Eine offene Rechnung",
    "room": "Das Café",
    "theme": "Eine Erinnerung",
    "summary": "Ein früherer Gefallen steht plötzlich im Raum.",
    "actor": "noor",
    "requires": [
      "office"
    ],
    "chapter": "03"
  },
  {
    "id": "apartment",
    "title": "Hinter der Tür",
    "room": "Die Wohnung",
    "theme": "Eine missverständliche Nachricht",
    "summary": "Eine Abmachung über Nähe wird unterschiedlich verstanden.",
    "actor": "sam",
    "requires": [
      "family"
    ],
    "chapter": "04"
  },
  {
    "id": "university",
    "title": "Unser gemeinsames Ergebnis",
    "room": "Die Universität",
    "theme": "Ein fehlender Beitrag",
    "summary": "Ein gemeinsames Projekt und verschiedene Perspektiven auf Beiträge.",
    "actor": "alex",
    "requires": [
      "cafe"
    ],
    "chapter": "05"
  },
  {
    "id": "party",
    "title": "Zwischen den Stimmen",
    "room": "Die Party",
    "theme": "Ein unerwarteter Blick",
    "summary": "Eine Einladung, widersprüchliche Eindrücke und eigene Entscheidungen.",
    "actor": "noor",
    "requires": [
      "apartment",
      "university"
    ],
    "chapter": "06"
  }
]
DATA, true, 512, JSON_THROW_ON_ERROR);
