<?php
declare(strict_types=1);
// Authored fictional content.
return json_decode(<<<'DATA'
{
  "id": "apartment",
  "title": "Hinter der Tür",
  "subtitle": "Eine Abmachung über Nähe wird unterschiedlich verstanden.",
  "scene": "assets/svg/apartment.svg",
  "npcId": "sam",
  "start": "start",
  "exit": "left",
  "objects": {
    "item0": {
      "label": "Nachricht",
      "kind": "board",
      "x": 18,
      "y": 24,
      "clue": "item0"
    },
    "item1": {
      "label": "Notiz",
      "kind": "screen",
      "x": 38,
      "y": 48,
      "clue": "item1"
    },
    "item2": {
      "label": "Buch",
      "kind": "folder",
      "x": 48,
      "y": 70,
      "clue": "item2"
    },
    "item3": {
      "label": "Schlüssel",
      "kind": "document",
      "x": 64,
      "y": 23,
      "clue": "item3"
    }
  },
  "clues": {
    "item0": {
      "title": "Nachricht",
      "text": "Du hast geschrieben: Vielleicht sehen wir uns später, ich melde mich noch.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Du hast geschrieben: Vielleicht sehen wir uns später, ich melde mich noch."
        }
      ]
    },
    "item1": {
      "title": "Notiz",
      "text": "Gemeinsame Zeit wird jeweils neu abgestimmt.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Gemeinsame Zeit wird jeweils neu abgestimmt."
        }
      ]
    },
    "item2": {
      "title": "Buch",
      "text": "Auf dem Buch liegt dein Zettel: lesen und ausruhen.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Auf dem Buch liegt dein Zettel: lesen und ausruhen."
        }
      ]
    },
    "item3": {
      "title": "Schlüssel",
      "text": "Du kannst den Raum eigenständig verlassen.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Du kannst den Raum eigenständig verlassen."
        }
      ]
    },
    "connection": {
      "title": "Entdeckter Zusammenhang",
      "text": "Die Nachricht enthielt eine Möglichkeit, keine feste Verabredung. Zwei subjektive Interpretationen können gleichzeitig existieren.",
      "detail": [
        {
          "label": "Verknüpfung",
          "value": "Nachricht + Notiz"
        }
      ]
    }
  },
  "puzzles": {
    "connection": {
      "label": "Nachricht und Notiz verbinden",
      "requires": [
        "item0",
        "item1"
      ],
      "reward": "connection"
    }
  },
  "nodes": {
    "start": {
      "speaker": "Sam",
      "line": "Du willst heute allein sein? Ich dachte, wir verbringen den Abend zusammen. Das klingt, als möchtest du mich nicht bei dir haben.",
      "presentation": {
        "pose": "open",
        "description": "Sam hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "direct_request",
      "choices": {
        "ask": {
          "label": "Wie hast du meine Nachricht verstanden?",
          "next": "clarify",
          "signal": {
            "tags": [
              "acknowledgment",
              "clear_information"
            ],
            "motives": {
              "importance": 12,
              "recognition": 7,
              "reliability": 8
            },
            "trust": 5,
            "tension": -8
          }
        },
        "no": {
          "label": "Ich möchte heute allein sein.",
          "next": "pressure",
          "signal": {
            "tags": [
              "request_declined",
              "expectation_unmet",
              "task_remains"
            ],
            "motives": {
              "solidarity": -12,
              "autonomy": -5
            },
            "tension": 15,
            "frustration": 8
          }
        },
        "yes": {
          "label": "Ich möchte etwas Zeit mit dir verbringen.",
          "next": "cooperate",
          "signal": {
            "tags": [
              "cooperation",
              "relief"
            ],
            "motives": {
              "solidarity": 15,
              "importance": 9
            },
            "exchange": 10,
            "tension": -7
          }
        },
        "evidence": {
          "label": "Wir haben die Nachricht verschieden verstanden.",
          "next": "clarify",
          "signal": {
            "tags": [
              "clear_information",
              "acknowledgment",
              "competence_exposed"
            ],
            "motives": {
              "recognition": 4,
              "reliability": 15,
              "importance": 6
            },
            "trust": 4,
            "tension": -4
          },
          "requires": [
            "connection"
          ]
        }
      },
      "variants": {
        "negotiate": {
          "line": "Wir haben schon über eigene Pläne gesprochen. Was bedeutet dein Wunsch nach Zeit für dich heute?",
          "presentation": {
            "pose": "reflective",
            "description": "Sam atmet aus und wendet sich dir zu."
          }
        }
      },
      "reactions": [
        {
          "when": {
            "credit": {
              "min": 60
            },
            "trust": {
              "min": 55
            }
          },
          "strategy": "negotiate"
        }
      ]
    },
    "clarify": {
      "speaker": "Sam",
      "line": "Ich hatte deine Nachricht anders verstanden. Ich war davon ausgegangen, dass wir den Abend gemeinsam verbringen.",
      "presentation": {
        "pose": "reflective",
        "description": "Sam hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "clarify",
      "choices": {
        "negotiate": {
          "label": "Ich möchte eine konkrete Zeit vereinbaren.",
          "next": "negotiated",
          "signal": {
            "tags": [
              "acknowledgment",
              "cooperation",
              "clear_information"
            ],
            "motives": {
              "autonomy": 12,
              "reliability": 10,
              "solidarity": 8
            },
            "trust": 5,
            "tension": -6
          }
        },
        "no": {
          "label": "Ich möchte heute allein sein.",
          "next": "pressure",
          "signal": {
            "tags": [
              "request_declined",
              "expectation_unmet",
              "task_remains"
            ],
            "motives": {
              "solidarity": -12,
              "autonomy": -5
            },
            "tension": 15,
            "frustration": 8
          }
        },
        "yes": {
          "label": "Ich möchte etwas Zeit mit dir verbringen.",
          "next": "cooperate",
          "signal": {
            "tags": [
              "cooperation",
              "relief"
            ],
            "motives": {
              "solidarity": 15,
              "importance": 9
            },
            "exchange": 10,
            "tension": -7
          }
        }
      },
      "variants": {},
      "reactions": []
    },
    "pressure": {
      "speaker": "Sam",
      "line": "Wenn du jetzt einfach gehst, weiß ich gar nicht, woran ich bei dir bin.",
      "presentation": {
        "pose": "tense",
        "description": "Sam spricht nach einer kurzen Pause."
      },
      "defaultStrategy": "indirect_appeal",
      "choices": {
        "boundary": {
          "label": "Ich höre deine Enttäuschung und gehe jetzt.",
          "next": "bounded",
          "signal": {
            "tags": [
              "acknowledgment",
              "request_declined",
              "support_limited"
            ],
            "motives": {
              "importance": 8,
              "solidarity": -7,
              "boundaries": 9
            },
            "tension": 3
          }
        },
        "ask": {
          "label": "Wie hast du meine Nachricht verstanden?",
          "next": "clarify",
          "signal": {
            "tags": [
              "acknowledgment",
              "clear_information"
            ],
            "motives": {
              "importance": 12,
              "recognition": 7,
              "reliability": 8
            },
            "trust": 5,
            "tension": -8
          }
        },
        "negotiate": {
          "label": "Ich möchte eine konkrete Zeit vereinbaren.",
          "next": "negotiated",
          "signal": {
            "tags": [
              "acknowledgment",
              "cooperation",
              "clear_information"
            ],
            "motives": {
              "autonomy": 12,
              "reliability": 10,
              "solidarity": 8
            },
            "trust": 5,
            "tension": -6
          }
        },
        "yes": {
          "label": "Ich möchte etwas Zeit mit dir verbringen.",
          "next": "cooperate",
          "signal": {
            "tags": [
              "cooperation",
              "relief"
            ],
            "motives": {
              "solidarity": 15,
              "importance": 9
            },
            "exchange": 10,
            "tension": -7
          }
        }
      },
      "variants": {
        "accept_boundary": {
          "line": "Ich merke, dass mich das trifft. Ich akzeptiere, dass du Raum für dich brauchst.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam atmet aus und wendet sich dir zu."
          }
        }
      },
      "reactions": [
        {
          "when": {
            "credit": {
              "min": 58
            },
            "tension": {
              "max": 65
            }
          },
          "strategy": "accept_boundary"
        }
      ]
    },
    "cooperate": {
      "speaker": "Sam",
      "line": "Okay. Ich mag die gemeinsame Zeit. Wie viel Nähe passt heute für dich?",
      "presentation": {
        "pose": "open",
        "description": "Sam hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "negotiate",
      "choices": {
        "limit": {
          "label": "Ich bleibe heute aus eigenem Wunsch.",
          "next": "cooperation",
          "signal": {
            "tags": [
              "cooperation",
              "concrete_help",
              "recognition"
            ],
            "motives": {
              "recognition": 12,
              "solidarity": 10,
              "importance": 5
            },
            "exchange": 6,
            "tension": -8
          }
        },
        "all": {
          "label": "Ich bleibe den ganzen Abend.",
          "next": "consequence",
          "signal": {
            "tags": [
              "cooperation",
              "relief"
            ],
            "motives": {
              "solidarity": 15,
              "importance": 9
            },
            "exchange": 10,
            "tension": -7
          }
        },
        "reconsider": {
          "label": "Ich möchte die Entscheidung noch einmal treffen.",
          "next": "pressure",
          "signal": {
            "tags": [
              "request_declined",
              "clear_information"
            ],
            "motives": {
              "reliability": -5,
              "boundaries": 6
            },
            "tension": 8
          }
        }
      },
      "variants": {},
      "reactions": []
    },
    "bounded": {
      "ending": "Raum für dich",
      "line": "Du verbringst den Abend allein.",
      "feedback": "Eigene Grenzen bleiben bei unterschiedlichen Gefühlen wirksam.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "negotiated": {
      "ending": "Klärung der Abmachung",
      "line": "Ihr vereinbart einen anderen Zeitpunkt.",
      "feedback": "Klärung kann Unterschiede sichtbar machen.",
      "defaultStrategy": "negotiate",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "cooperation": {
      "ending": "Gemeinsame Zeit",
      "line": "Du entscheidest dich für Nähe in einem selbst gewählten Rahmen.",
      "feedback": "Nähe entsteht als Möglichkeit.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "consequence": {
      "ending": "Geänderter Abend",
      "line": "Du bleibst und dein Ruheplan entfällt.",
      "feedback": "Du erlebst die Konsequenz einer veränderten Zeitentscheidung.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "left": {
      "ending": "Unterbrechung",
      "line": "Du beendest die Begegnung und kehrst ins Haus zurück.",
      "feedback": "Eine offene Frage kann offenbleiben. Du kannst jederzeit gehen.",
      "defaultStrategy": "withdraw",
      "presentation": {
        "pose": "neutral",
        "description": "Du verlässt den Raum."
      }
    }
  },
  "presentation": {
    "chapter": "04",
    "location": "Die Wohnung",
    "time": "Di · 19:10",
    "description": "Das Wohnzimmer ist warm beleuchtet. Sam steht nahe dem Sofa. Zwei verschiedene Absprachen liegen auf dem Tisch.",
    "alt": "Die Wohnung mit interaktiven Gegenständen und Ausgang",
    "ambience": "apartment",
    "actor": {
      "id": "sam",
      "name": "Sam",
      "x": 76,
      "y": 78,
      "width": 21,
      "asset": "assets/svg/sam.svg",
      "variants": {
        "reflective": "assets/svg/sam-reflective.svg",
        "tense": "assets/svg/sam-tense.svg"
      },
      "interaction": {
        "x": 76,
        "y": 45
      }
    },
    "exit": {
      "x": 91,
      "y": 43,
      "label": "Ausgang"
    }
  },
  "debrief": {
    "intro": "Diese Einordnung beschreibt ausschließlich die fiktive Szene. Die Werte der Engine sind Spielparameter.",
    "motives": "Sam verbindet Nähe, Autonomie und Grenzen mit persönlichen Erwartungen.",
    "schemas": "Die Figur interpretiert Unklarheiten durch eigene Beziehungserfahrungen.",
    "relationship": "Beziehungskredit bildet frühere Beziehungserfahrungen ab. Er erzeugt keinen Anspruch auf Hilfe.",
    "strategies": {
      "direct_request": "Ein Anliegen wurde ausgesprochen.",
      "clarify": "Eine Interpretation wurde genauer besprochen.",
      "negotiate": "Eine gemeinsame Aushandlung wurde angeboten.",
      "indirect_appeal": "Die Figur versuchte, über eine indirekte Erwartung Einfluss zu nehmen.",
      "accept_boundary": "Die Figur erlebte eine Begrenzung oder eine Entscheidung.",
      "withdraw": "Die Begegnung endete."
    }
  }
}
DATA, true, 512, JSON_THROW_ON_ERROR);
