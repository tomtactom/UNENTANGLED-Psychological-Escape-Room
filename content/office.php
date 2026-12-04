<?php
declare(strict_types=1);
// Authored level data in JSON; PHP wrapper prevents direct static disclosure.
return json_decode(<<<'LEVEL'
{
  "id": "office",
  "title": "Freitag, 16:45 Uhr",
  "subtitle": "Deine Arbeit ist erledigt. Alex hat noch eine Bitte. Wie möchtest du den Feierabend gestalten?",
  "scene": "assets/svg/office.svg",
  "start": "start",
  "exit": "left",
  "npc": {
    "id": "alex",
    "motives": {
      "recognition": 80,
      "importance": 50,
      "reliability": 45,
      "solidarity": 55,
      "autonomy": 65,
      "boundaries": 40
    },
    "schemas": [
      "fear_of_failure"
    ],
    "initialState": {
      "tension": 25,
      "trust": 60,
      "frustration": 10
    }
  },
  "objects": {
    "computer": {
      "label": "Computer · Projektplan",
      "x": 30,
      "y": 49,
      "clue": "plan",
      "kind": "screen"
    },
    "calendar": {
      "label": "Kalender",
      "x": 69,
      "y": 24,
      "clue": "time",
      "kind": "calendar"
    },
    "folder": {
      "label": "Projektordner",
      "x": 46,
      "y": 70,
      "clue": "done",
      "kind": "folder"
    },
    "note": {
      "label": "Pinnwand",
      "x": 16,
      "y": 24,
      "clue": "agreement",
      "kind": "board"
    }
  },
  "clues": {
    "plan": {
      "title": "Aufgabenverteilung",
      "text": "Alex: Präsentation und Auswertung. Du: Recherche und Dokumentation.",
      "detail": [
        {
          "label": "Projekt · Aufgabenplan",
          "value": "Stand: Freitag, 15:10"
        },
        {
          "label": "Alex",
          "value": "Präsentation · Auswertung"
        },
        {
          "label": "Du",
          "value": "Recherche · Dokumentation"
        }
      ]
    },
    "time": {
      "title": "Dein Feierabend",
      "text": "Du hast dir den Abend freigehalten und möchtest pünktlich gehen.",
      "detail": [
        {
          "label": "16:45",
          "value": "Arbeitsende vorbereiten"
        },
        {
          "label": "17:00",
          "value": "Feierabend"
        },
        {
          "label": "Abends",
          "value": "Zeit für dich"
        }
      ]
    },
    "done": {
      "title": "Abgeschlossene Aufgaben",
      "text": "Recherche und Dokumentation sind abgegeben. Die Präsentation ist noch offen.",
      "detail": [
        {
          "label": "Recherche",
          "value": "Abgegeben"
        },
        {
          "label": "Dokumentation",
          "value": "Abgegeben"
        },
        {
          "label": "Präsentation",
          "value": "Offen"
        }
      ]
    },
    "agreement": {
      "title": "Teamvereinbarung",
      "text": "Unterstützung kann freiwillig angeboten werden; Aufgabenwechsel werden gemeinsam vereinbart.",
      "detail": [
        {
          "label": "Teamvereinbarung",
          "value": "Aufgabenwechsel gemeinsam besprechen"
        },
        {
          "label": "Unterstützung",
          "value": "Freiwillig anbieten"
        }
      ]
    },
    "responsibility": {
      "title": "Zusammenhang: Verantwortung",
      "text": "Die Präsentation gehört zur vereinbarten Aufgabe von Alex. Hilfe bleibt eine eigene Entscheidung.",
      "detail": [
        {
          "label": "Verknüpfung",
          "value": "Aufgabenplan + Projektordner"
        }
      ]
    }
  },
  "puzzles": {
    "responsibility": {
      "label": "Projektplan und Projektordner verbinden",
      "requires": [
        "plan",
        "done"
      ],
      "reward": "responsibility"
    }
  },
  "nodes": {
    "start": {
      "speaker": "Alex",
      "line": "Gut, dass du noch da bist! Mit der Präsentation komme ich nicht weiter. Du kennst dich damit viel besser aus.",
      "choices": {
        "ask": {
          "label": "Was genau bereitet dir Schwierigkeiten?",
          "next": "clarify",
          "effects": {
            "tension": -5,
            "trust": 5
          }
        },
        "no": {
          "label": "Ich möchte heute keine weitere Aufgabe übernehmen.",
          "next": "pressure",
          "effects": {
            "tension": 20,
            "frustration": 15
          }
        },
        "yes": {
          "label": "Ich übernehme die Präsentation.",
          "next": "extra",
          "effects": {
            "tension": -10
          }
        },
        "evidence": {
          "label": "Laut Projektplan liegt die Präsentation bei dir. Möchtest du Hilfe oder eine Neuverteilung?",
          "next": "transparent",
          "requires": [
            "responsibility"
          ],
          "effects": {
            "tension": 8,
            "trust": 3
          }
        }
      },
      "presentation": {
        "pose": "open",
        "description": "Alex blickt kurz vom Schreibtisch zu dir."
      }
    },
    "clarify": {
      "speaker": "Alex",
      "line": "Ich weiß grundsätzlich, wie es geht. Ich brauche einfach länger und möchte heute auch früh los.",
      "choices": {
        "help": {
          "label": "Ich kann dir kurz zeigen, wie du die Folien vorbereitest.",
          "next": "helped",
          "effects": {
            "trust": 10,
            "tension": -10
          }
        },
        "negotiate": {
          "label": "Wir können morgen über eine andere Verteilung sprechen.",
          "next": "negotiated",
          "effects": {
            "tension": -5
          }
        },
        "no": {
          "label": "Ich möchte meine Zeit heute anders nutzen.",
          "next": "pressure",
          "effects": {
            "tension": 15
          }
        },
        "yes": {
          "label": "Ich nehme die Präsentation freiwillig an.",
          "next": "extra"
        }
      },
      "presentation": {
        "pose": "reflective",
        "description": "Alex hält kurz inne und schaut zum Bildschirm."
      }
    },
    "transparent": {
      "speaker": "Alex",
      "line": "Eine Neuverteilung wäre mir lieber. Die Auswertung ist auch noch offen.",
      "choices": {
        "negotiate": {
          "label": "Ich biete morgen ein Gespräch über die Verteilung an.",
          "next": "negotiated"
        },
        "no": {
          "label": "Heute bleibt die vereinbarte Aufteilung bestehen.",
          "next": "bounded"
        },
        "help": {
          "label": "Ich habe zehn Minuten für eine konkrete Frage.",
          "next": "helped"
        }
      },
      "presentation": {
        "pose": "reflective",
        "description": "Alex blickt auf den Projektordner."
      }
    },
    "pressure": {
      "speaker": "Alex",
      "line": "Oh. Ich hatte gedacht, wir unterstützen uns im Team. Jetzt wird mein Abend ziemlich kurz.",
      "choices": {
        "boundary": {
          "label": "Ich verstehe, dass du enttäuscht bist. Ich bleibe bei meiner Entscheidung.",
          "next": "bounded",
          "effects": {
            "tension": 10
          }
        },
        "ask": {
          "label": "Was genau erhoffst du dir von meiner Unterstützung?",
          "next": "clarify"
        },
        "yes": {
          "label": "Ich entscheide mich, die Präsentation zu übernehmen.",
          "next": "extra"
        },
        "negotiate": {
          "label": "Lass uns morgen eine gemeinsame Lösung suchen.",
          "next": "negotiated"
        }
      },
      "presentation": {
        "pose": "tense",
        "description": "Alex verschränkt die Arme und spricht nach einer kurzen Pause."
      }
    },
    "extra": {
      "speaker": "Alex",
      "line": "Danke! Dann könnte ich dir auch die Auswertung schicken. Wie sieht es damit aus?",
      "choices": {
        "limit": {
          "label": "Bei der Präsentation bleibt es.",
          "next": "limited"
        },
        "all": {
          "label": "Ich übernehme auch die Auswertung.",
          "next": "overload"
        },
        "reconsider": {
          "label": "Ich möchte die Verteilung doch unverändert lassen.",
          "next": "pressure",
          "effects": {
            "tension": 20
          }
        }
      },
      "presentation": {
        "pose": "open",
        "description": "Alex richtet sich auf und spricht weiter."
      }
    },
    "bounded": {
      "ending": "Eigener Feierabend",
      "line": "Du gehst mit der ursprünglichen Aufgabenverteilung aus dem Raum.",
      "feedback": "Eine Grenze kann bestehen bleiben, auch wenn Alex enttäuscht ist.",
      "presentation": {
        "pose": "neutral",
        "description": "Das Gespräch endet. Du gehst."
      }
    },
    "helped": {
      "ending": "Hilfe zur Selbstständigkeit",
      "line": "Du bietest begrenzte Unterstützung an. Alex behält die Aufgabe.",
      "feedback": "Zuwendung und Eigenverantwortung können gleichzeitig Raum erhalten.",
      "presentation": {
        "pose": "neutral",
        "description": "Die Szene klingt aus."
      }
    },
    "negotiated": {
      "ending": "Offene Verhandlung",
      "line": "Ihr vereinbart ein weiteres Gespräch über die Aufgabenverteilung.",
      "feedback": "Ein Angebot zur Klärung eröffnet Möglichkeiten; sein Ergebnis bleibt offen.",
      "presentation": {
        "pose": "neutral",
        "description": "Ihr beendet das Gespräch für heute."
      }
    },
    "limited": {
      "ending": "Freiwillige Unterstützung",
      "line": "Du übernimmst eine Aufgabe und definierst den Umfang.",
      "feedback": "Entscheidend ist der von dir gewählte Rahmen.",
      "presentation": {
        "pose": "neutral",
        "description": "Die Szene klingt aus."
      }
    },
    "overload": {
      "ending": "Zusätzliche Arbeit",
      "line": "Du verbringst mehr Zeit im Büro als ursprünglich geplant.",
      "feedback": "Die Entscheidung hat einen konkreten Preis: weniger freie Zeit. Du kannst andere Wege erkunden.",
      "presentation": {
        "pose": "neutral",
        "description": "Der Bildschirm bleibt an."
      }
    },
    "left": {
      "ending": "Unterbrechung",
      "line": "Du verlässt das Büro. Die offene Frage kann zu einem späteren Zeitpunkt geklärt werden.",
      "feedback": "Auch das Beenden einer Interaktion ist ein möglicher Ausgang.",
      "presentation": {
        "pose": "neutral",
        "description": "Du verlässt das Büro."
      }
    }
  },
  "presentation": {
    "chapter": "01",
    "location": "Büro · Westflügel",
    "time": "16:45",
    "description": "Das letzte Licht fällt durch die Fenster. Der Computer ist noch an, auf dem Tisch liegt der Projektordner. Alex wartet neben dem Ausgang.",
    "actor": {
      "id": "alex",
      "name": "Alex",
      "x": 72,
      "y": 71,
      "width": 22,
      "asset": "assets/svg/alex.svg",
      "variants": {
        "reflective": "assets/svg/alex-reflective.svg",
        "tense": "assets/svg/alex-tense.svg"
      },
      "interaction": {
        "x": 72,
        "y": 45
      }
    },
    "ambience": "office",
    "exit": {
      "x": 90,
      "y": 43,
      "label": "Ausgang"
    }
  }
}
LEVEL, true, 512, JSON_THROW_ON_ERROR);
