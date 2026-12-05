<?php
declare(strict_types=1);
// Authored fictional content.
return json_decode(<<<'DATA'
{
  "id": "university",
  "title": "Unser gemeinsames Ergebnis",
  "subtitle": "Ein gemeinsames Projekt und verschiedene Perspektiven auf Beiträge.",
  "scene": "assets/svg/university.svg",
  "npcId": "alex",
  "start": "start",
  "exit": "left",
  "objects": {
    "item0": {
      "label": "Versionsverlauf",
      "kind": "board",
      "x": 18,
      "y": 24,
      "clue": "item0"
    },
    "item1": {
      "label": "Foliensatz",
      "kind": "screen",
      "x": 38,
      "y": 48,
      "clue": "item1"
    },
    "item2": {
      "label": "Aufgabenliste",
      "kind": "folder",
      "x": 48,
      "y": 70,
      "clue": "item2"
    },
    "item3": {
      "label": "Seminarhinweis",
      "kind": "document",
      "x": 64,
      "y": 23,
      "clue": "item3"
    }
  },
  "clues": {
    "item0": {
      "title": "Versionsverlauf",
      "text": "Die Versionen zeigen Beiträge von dir und Alex.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Die Versionen zeigen Beiträge von dir und Alex."
        }
      ]
    },
    "item1": {
      "title": "Foliensatz",
      "text": "Die mündliche Darstellung nennt hauptsächlich Alex.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Die mündliche Darstellung nennt hauptsächlich Alex."
        }
      ]
    },
    "item2": {
      "title": "Aufgabenliste",
      "text": "Recherche und Auswertung stammen aus unterschiedlichen Arbeitsbereichen.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Recherche und Auswertung stammen aus unterschiedlichen Arbeitsbereichen."
        }
      ]
    },
    "item3": {
      "title": "Seminarhinweis",
      "text": "Die Lehrperson bietet Raum für ergänzende Informationen.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Die Lehrperson bietet Raum für ergänzende Informationen."
        }
      ]
    },
    "connection": {
      "title": "Entdeckter Zusammenhang",
      "text": "Dokumentierte Beiträge und mündliche Darstellung unterscheiden sich. Eine sachliche Ergänzung ist möglich.",
      "detail": [
        {
          "label": "Verknüpfung",
          "value": "Versionsverlauf + Foliensatz"
        }
      ]
    }
  },
  "puzzles": {
    "connection": {
      "label": "Versionsverlauf und Foliensatz verbinden",
      "requires": [
        "item0",
        "item1"
      ],
      "reward": "connection"
    }
  },
  "nodes": {
    "start": {
      "speaker": "Alex",
      "line": "Ich habe unsere Präsentation schon vorgestellt. Ich habe vor allem erzählt, wie viel Arbeit ich in das Projekt gesteckt habe.",
      "presentation": {
        "pose": "open",
        "description": "Alex hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "direct_request",
      "choices": {
        "ask": {
          "label": "Wie bist du bei der Vorstellung vorgegangen?",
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
          "label": "Ich möchte, dass mein Beitrag sichtbar wird.",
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
          "label": "Ich möchte zunächst mit dir zusammen ergänzen.",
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
          "label": "Die Versionen zeigen unsere unterschiedlichen Beiträge. Lass uns das darstellen.",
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
          "line": "Wir haben schon zusammen gearbeitet. Ich habe unsere Präsentation vorhin vorgestellt und möchte mit dir abgleichen, wie unsere Beiträge dabei sichtbar geworden sind.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex atmet aus und wendet sich dir zu."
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
      "speaker": "Alex",
      "line": "Ich war nervös und habe mich auf meinen Teil konzentriert. Dein Beitrag ist dabei kaum vorgekommen.",
      "presentation": {
        "pose": "reflective",
        "description": "Alex hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "clarify",
      "choices": {
        "negotiate": {
          "label": "Ich möchte die Folien gemeinsam überarbeiten.",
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
          "label": "Ich möchte, dass mein Beitrag sichtbar wird.",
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
          "label": "Ich möchte zunächst mit dir zusammen ergänzen.",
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
      "speaker": "Alex",
      "line": "Jetzt geht es wieder darum, was ich alles falsch gemacht habe. Ich habe doch viel Zeit investiert.",
      "presentation": {
        "pose": "tense",
        "description": "Alex spricht nach einer kurzen Pause."
      },
      "defaultStrategy": "indirect_appeal",
      "choices": {
        "boundary": {
          "label": "Ich werde meinen Beitrag eigenständig transparent machen.",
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
          "label": "Wie bist du bei der Vorstellung vorgegangen?",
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
          "label": "Ich möchte die Folien gemeinsam überarbeiten.",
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
          "label": "Ich möchte zunächst mit dir zusammen ergänzen.",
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
          "line": "Ich habe deinen Beitrag zu wenig erwähnt. Lass uns die Darstellung ergänzen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex atmet aus und wendet sich dir zu."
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
      "speaker": "Alex",
      "line": "Wir können die Folien noch ergänzen. Welche Beiträge möchtest du sichtbar machen?",
      "presentation": {
        "pose": "open",
        "description": "Alex hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "negotiate",
      "choices": {
        "limit": {
          "label": "Ich ergänze die Darstellung gerne gemeinsam.",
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
          "label": "Ich lasse die Darstellung vorerst unverändert.",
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
          "label": "Ich möchte die Präsentation erst noch prüfen.",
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
      "ending": "Eigener Beitrag",
      "line": "Du machst deinen Beitrag sachlich sichtbar.",
      "feedback": "Anerkennung kann unabhängig von einer Zustimmung eingefordert werden.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "negotiated": {
      "ending": "Gemeinsame Ergänzung",
      "line": "Ihr vereinbart eine nachvollziehbare Darstellung.",
      "feedback": "Offene Klärung schafft Raum für die gemeinsame Leistung.",
      "defaultStrategy": "negotiate",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "cooperation": {
      "ending": "Kooperation",
      "line": "Du entscheidest dich, die Darstellung gemeinsam zu ergänzen.",
      "feedback": "Ein gemeinsames Vorgehen kann beide Beiträge berücksichtigen.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "consequence": {
      "ending": "Unveränderte Darstellung",
      "line": "Die Vorstellung bleibt vorerst wie sie war.",
      "feedback": "Die fehlende Sichtbarkeit deines Beitrags bleibt eine offene Konsequenz.",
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
    "chapter": "05",
    "location": "Die Universität",
    "time": "Mi · 11:30",
    "description": "Im Seminarraum steht eine Präsentation bereit. Auf dem Tisch liegen die Versionen eines gemeinsamen Projekts.",
    "alt": "Die Universität mit interaktiven Gegenständen und Ausgang",
    "ambience": "university",
    "actor": {
      "id": "alex",
      "name": "Alex",
      "x": 76,
      "y": 78,
      "width": 21,
      "asset": "assets/svg/alex.svg",
      "variants": {
        "reflective": "assets/svg/alex-reflective.svg",
        "tense": "assets/svg/alex-tense.svg"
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
    "motives": "Alex sucht Anerkennung und Autonomie; deine tatsächlichen Beiträge bleiben unabhängig davon sichtbar.",
    "schemas": "Das Kompetenzschema von Alex kann eine sachliche Rückmeldung als Abwertung interpretieren.",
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
