<?php
declare(strict_types=1);
// Authored fictional content.
return json_decode(<<<'DATA'
{
  "id": "family",
  "title": "Ein Platz am Tisch",
  "subtitle": "Ein gemeinsamer Sonntag trifft auf eigene Pläne.",
  "scene": "assets/svg/family.svg",
  "npcId": "sam",
  "start": "start",
  "exit": "left",
  "objects": {
    "item0": {
      "label": "Kalender",
      "kind": "board",
      "x": 17,
      "y": 24,
      "clue": "item0"
    },
    "item1": {
      "label": "Einladung",
      "kind": "screen",
      "x": 47,
      "y": 51,
      "clue": "item1"
    },
    "item2": {
      "label": "Notizzettel",
      "kind": "folder",
      "x": 34,
      "y": 68,
      "clue": "item2"
    },
    "item3": {
      "label": "Foto",
      "kind": "document",
      "x": 65,
      "y": 23,
      "clue": "item3"
    }
  },
  "clues": {
    "item0": {
      "title": "Kalender",
      "text": "Im Kalender steht ein wiederkehrendes Essen, ohne individuelle Zusage.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Im Kalender steht ein wiederkehrendes Essen, ohne individuelle Zusage."
        }
      ]
    },
    "item1": {
      "title": "Einladung",
      "text": "Sam hat die Einladung bereits geschrieben; deine Rückmeldung fehlt.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Sam hat die Einladung bereits geschrieben; deine Rückmeldung fehlt."
        }
      ]
    },
    "item2": {
      "title": "Notizzettel",
      "text": "Du hast einen eigenen Plan für den Sonntag.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Du hast einen eigenen Plan für den Sonntag."
        }
      ]
    },
    "item3": {
      "title": "Foto",
      "text": "Ein früheres Treffen war für Sam bedeutsam.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Ein früheres Treffen war für Sam bedeutsam."
        }
      ]
    },
    "connection": {
      "title": "Entdeckter Zusammenhang",
      "text": "Ein Kalendereintrag ist eine Gewohnheit; die Einladung enthält noch keine persönliche Zusage. Ein neuer Termin bleibt verhandelbar.",
      "detail": [
        {
          "label": "Verknüpfung",
          "value": "Kalender + Einladung"
        }
      ]
    }
  },
  "puzzles": {
    "connection": {
      "label": "Einladungen einordnen",
      "requires": [
        "item0",
        "item1",
        "item2",
        "item3"
      ],
      "reward": "connection",
      "challenge": {
        "type": "classify",
        "prompt": "Ordne die vier Fundstücke ihrer konkreten Funktion zu.",
        "hint": "Ein Foto dokumentiert Vergangenes. Ein Kalender wiederholt einen Termin; eine Einladung ist noch keine Rückmeldung.",
        "feedback": "Mindestens eine Zuordnung vermischt eine Gewohnheit mit einer Entscheidung. Prüfe die Fundstücke.",
        "items": {
          "item1": "Einladung zum nächsten Essen",
          "item3": "Foto des letzten Treffens",
          "item0": "Wiederkehrender Kalendereintrag",
          "item2": "Dein eigener Sonntagsplan"
        },
        "options": {
          "memory": "Erinnerung",
          "choice": "Eigene Planung",
          "habit": "Gewohnheit",
          "invitation": "Einladung"
        },
        "answer": {
          "item0": "habit",
          "item1": "invitation",
          "item2": "choice",
          "item3": "memory"
        }
      }
    }
  },
  "nodes": {
    "start": {
      "speaker": "Sam",
      "line": "Du kommst am nächsten Sonntag wieder zum Essen, oder? Das gehört bei uns einfach dazu. Ich habe schon mit dir gerechnet.",
      "presentation": {
        "pose": "open",
        "description": "Sam hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "direct_request",
      "choices": {
        "ask": {
          "label": "Was ist dir an dem Essen besonders wichtig?",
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
          "label": "Ich möchte den Sonntag anders verbringen.",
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
          "label": "Ich komme gerne zum Essen.",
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
          "label": "Wir haben noch keinen Termin vereinbart. Was wünschst du dir?",
          "next": "evidence_review",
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
          "line": "Wir kennen uns schon besser. Wie möchtest du den nächsten Sonntag gestalten?",
          "presentation": {
            "pose": "reflective",
            "description": "Sam atmet aus und wendet sich dir zu."
          }
        },
        "reflect": {
          "line": "Ich freue mich auf das Essen. Du kannst erst einmal überlegen, was für dich passt.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Mir bedeutet unser gemeinsames Essen viel. Ich würde gerne wissen, ob du kommen möchtest.",
          "presentation": {
            "pose": "tense",
            "description": "Sam atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Ich merke, dass ich an der Gewohnheit festhalte. Wir können über den Termin sprechen.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam unterbricht die Wiederholung und richtet den Blick neu aus."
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
      ],
      "utility": {
        "allowPause": true,
        "noise": 1,
        "candidates": {
          "direct_request": {
            "base": 50,
            "weights": {
              "motive.solidarity.need": 5,
              "motive.recognition.need": 4
            }
          },
          "negotiate": {
            "base": 76,
            "when": {
              "credit": {
                "min": 60
              },
              "trust": {
                "min": 55
              },
              "paused": {
                "max": 0
              }
            },
            "weights": {
              "trust": 5,
              "credit": 4
            }
          },
          "reflect": {
            "base": 85,
            "when": {
              "paused": {
                "min": 100
              }
            },
            "weights": {
              "tension": -24,
              "trust": 12,
              "pressure": -6
            },
            "effects": {
              "tension": -7,
              "frustration": -5
            },
            "offer": {
              "label": "Was bedeutet dir das gemeinsame Essen?",
              "next": "clarify",
              "signal": {
                "tags": [
                  "acknowledgment",
                  "clear_information"
                ],
                "motives": {
                  "importance": 6,
                  "reliability": 5
                },
                "tension": -4
              }
            }
          },
          "restate": {
            "base": 70,
            "when": {
              "paused": {
                "min": 100
              }
            },
            "weights": {
              "tension": 20,
              "pressure": 10,
              "trust": -6,
              "motive.importance.need": 8
            },
            "effects": {
              "tension": -2
            }
          },
          "repair": {
            "base": 66,
            "when": {
              "turn": {
                "min": 5
              },
              "paused": {
                "max": 0
              },
              "schemaPeak": {
                "min": 35
              },
              "repetition": {
                "min": 25
              }
            },
            "weights": {
              "frustration": 14,
              "tension": 12,
              "trust": 8,
              "motive.autonomy.need": 10,
              "repetition": 8
            },
            "effects": {
              "tension": -5,
              "frustration": -8
            },
            "offer": {
              "label": "Lass uns über gemeinsame Zeit sprechen.",
              "next": "clarify",
              "signal": {
                "tags": [
                  "acknowledgment",
                  "clear_information"
                ],
                "motives": {
                  "importance": 6,
                  "reliability": 5
                },
                "tension": -4
              }
            }
          }
        }
      }
    },
    "clarify": {
      "speaker": "Sam",
      "line": "Ich freue mich auf die gemeinsame Zeit. Es verunsichert mich, wenn sich unsere Treffen verändern.",
      "presentation": {
        "pose": "reflective",
        "description": "Sam hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "clarify",
      "choices": {
        "negotiate": {
          "label": "Ich möchte über einen anderen Termin sprechen.",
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
          "label": "Ich möchte den Sonntag anders verbringen.",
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
          "label": "Ich komme gerne zum Essen.",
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
          "label": "Wir haben noch keinen Termin vereinbart. Was wünschst du dir?",
          "next": "evidence_review",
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
        "reflect": {
          "line": "Vielleicht geht es mir mehr um gemeinsame Zeit als um diesen Sonntag.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich wünsche mir Verlässlichkeit bei unseren Treffen.",
          "presentation": {
            "pose": "tense",
            "description": "Sam atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir reden wieder über denselben Termin. Andere Möglichkeiten wären auch denkbar.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam unterbricht die Wiederholung und richtet den Blick neu aus."
          }
        }
      },
      "reactions": [],
      "utility": {
        "allowPause": true,
        "noise": 1,
        "candidates": {
          "clarify": {
            "base": 50,
            "weights": {
              "motive.solidarity.need": 5,
              "motive.recognition.need": 4
            }
          },
          "reflect": {
            "base": 85,
            "when": {
              "paused": {
                "min": 100
              }
            },
            "weights": {
              "tension": -24,
              "trust": 12,
              "pressure": -6
            },
            "effects": {
              "tension": -7,
              "frustration": -5
            },
            "offer": {
              "label": "Was bedeutet dir das gemeinsame Essen?",
              "next": "clarify",
              "signal": {
                "tags": [
                  "acknowledgment",
                  "clear_information"
                ],
                "motives": {
                  "importance": 6,
                  "reliability": 5
                },
                "tension": -4
              }
            }
          },
          "restate": {
            "base": 70,
            "when": {
              "paused": {
                "min": 100
              }
            },
            "weights": {
              "tension": 20,
              "pressure": 10,
              "trust": -6,
              "motive.importance.need": 8
            },
            "effects": {
              "tension": -2
            }
          },
          "repair": {
            "base": 66,
            "when": {
              "turn": {
                "min": 5
              },
              "paused": {
                "max": 0
              },
              "schemaPeak": {
                "min": 35
              },
              "repetition": {
                "min": 25
              }
            },
            "weights": {
              "frustration": 14,
              "tension": 12,
              "trust": 8,
              "motive.autonomy.need": 10,
              "repetition": 8
            },
            "effects": {
              "tension": -5,
              "frustration": -8
            },
            "offer": {
              "label": "Lass uns über gemeinsame Zeit sprechen.",
              "next": "clarify",
              "signal": {
                "tags": [
                  "acknowledgment",
                  "clear_information"
                ],
                "motives": {
                  "importance": 6,
                  "reliability": 5
                },
                "tension": -4
              }
            }
          }
        }
      }
    },
    "pressure": {
      "speaker": "Sam",
      "line": "Seit Jahren machen wir das so. Wenn du nicht kommst, fühlt es sich an, als wäre dir die Familie weniger wichtig.",
      "presentation": {
        "pose": "tense",
        "description": "Sam spricht nach einer kurzen Pause."
      },
      "defaultStrategy": "indirect_appeal",
      "choices": {
        "boundary": {
          "label": "Ich freue mich über die Einladung und bleibe bei meinem Plan.",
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
          "label": "Was ist dir an dem Essen besonders wichtig?",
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
          "label": "Ich möchte über einen anderen Termin sprechen.",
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
          "label": "Ich komme gerne zum Essen.",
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
          "label": "Wir haben noch keinen Termin vereinbart. Was wünschst du dir?",
          "next": "evidence_review",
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
        "accept_boundary": {
          "line": "Ich bin enttäuscht, und ich kann deinen eigenen Plan stehen lassen.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam atmet aus und wendet sich dir zu."
          },
          "choiceLabels": {
            "boundary": "Danke. Dann bleibt es bei meinem Sonntagsplan."
          }
        },
        "reflect": {
          "line": "Ich bin enttäuscht und kann deinen eigenen Plan stehen lassen.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Mir fehlt gerade die Sicherheit, wann wir uns wiedersehen.",
          "presentation": {
            "pose": "tense",
            "description": "Sam atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Ich wiederhole meine Erwartung. Vielleicht finden wir einen anderen Zeitpunkt.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam unterbricht die Wiederholung und richtet den Blick neu aus."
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
      ],
      "utility": {
        "allowPause": true,
        "noise": 1,
        "candidates": {
          "indirect_appeal": {
            "base": 50,
            "weights": {
              "motive.solidarity.need": 5,
              "motive.recognition.need": 4
            }
          },
          "accept_boundary": {
            "base": 76,
            "when": {
              "credit": {
                "min": 58
              },
              "tension": {
                "max": 65
              },
              "paused": {
                "max": 0
              }
            },
            "weights": {
              "trust": 5,
              "credit": 4,
              "tension": -4
            }
          },
          "reflect": {
            "base": 85,
            "when": {
              "paused": {
                "min": 100
              }
            },
            "weights": {
              "tension": -24,
              "trust": 12,
              "pressure": -6
            },
            "effects": {
              "tension": -7,
              "frustration": -5
            },
            "offer": {
              "label": "Was bedeutet dir das gemeinsame Essen?",
              "next": "clarify",
              "signal": {
                "tags": [
                  "acknowledgment",
                  "clear_information"
                ],
                "motives": {
                  "importance": 6,
                  "reliability": 5
                },
                "tension": -4
              }
            }
          },
          "restate": {
            "base": 70,
            "when": {
              "paused": {
                "min": 100
              }
            },
            "weights": {
              "tension": 20,
              "pressure": 10,
              "trust": -6,
              "motive.importance.need": 8
            },
            "effects": {
              "tension": -2
            }
          },
          "repair": {
            "base": 66,
            "when": {
              "turn": {
                "min": 5
              },
              "paused": {
                "max": 0
              },
              "schemaPeak": {
                "min": 35
              },
              "repetition": {
                "min": 25
              }
            },
            "weights": {
              "frustration": 14,
              "tension": 12,
              "trust": 8,
              "motive.autonomy.need": 10,
              "repetition": 8
            },
            "effects": {
              "tension": -5,
              "frustration": -8
            },
            "offer": {
              "label": "Lass uns über gemeinsame Zeit sprechen.",
              "next": "clarify",
              "signal": {
                "tags": [
                  "acknowledgment",
                  "clear_information"
                ],
                "motives": {
                  "importance": 6,
                  "reliability": 5
                },
                "tension": -4
              }
            }
          }
        }
      }
    },
    "cooperate": {
      "speaker": "Sam",
      "line": "Dann plane ich dich wieder ein. Hast du wirklich Lust darauf, oder wäre ein anderer Termin angenehmer?",
      "presentation": {
        "pose": "open",
        "description": "Sam hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "negotiate",
      "choices": {
        "limit": {
          "label": "Ich komme aus eigenem Wunsch.",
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
          "label": "Ich übernehme den bisherigen Termin.",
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
          "label": "Ich möchte den Termin noch einmal überdenken.",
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
        },
        "evidence": {
          "label": "Wir haben noch keinen Termin vereinbart. Was wünschst du dir?",
          "next": "evidence_review",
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
        "reflect": {
          "line": "Wir können den Termin gemeinsam abstimmen, wenn du so weit bist.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich möchte wissen, ob deine Zusage wirklich zu deinem Plan passt.",
          "presentation": {
            "pose": "tense",
            "description": "Sam atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir könnten den Termin offenlassen, bis du dich entschieden hast.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam unterbricht die Wiederholung und richtet den Blick neu aus."
          }
        }
      },
      "reactions": [],
      "utility": {
        "allowPause": true,
        "noise": 1,
        "candidates": {
          "negotiate": {
            "base": 50,
            "weights": {
              "motive.solidarity.need": 5,
              "motive.recognition.need": 4
            }
          },
          "reflect": {
            "base": 85,
            "when": {
              "paused": {
                "min": 100
              }
            },
            "weights": {
              "tension": -24,
              "trust": 12,
              "pressure": -6
            },
            "effects": {
              "tension": -7,
              "frustration": -5
            },
            "offer": {
              "label": "Was bedeutet dir das gemeinsame Essen?",
              "next": "clarify",
              "signal": {
                "tags": [
                  "acknowledgment",
                  "clear_information"
                ],
                "motives": {
                  "importance": 6,
                  "reliability": 5
                },
                "tension": -4
              }
            }
          },
          "restate": {
            "base": 70,
            "when": {
              "paused": {
                "min": 100
              }
            },
            "weights": {
              "tension": 20,
              "pressure": 10,
              "trust": -6,
              "motive.importance.need": 8
            },
            "effects": {
              "tension": -2
            }
          },
          "repair": {
            "base": 66,
            "when": {
              "turn": {
                "min": 5
              },
              "paused": {
                "max": 0
              },
              "schemaPeak": {
                "min": 35
              },
              "repetition": {
                "min": 25
              }
            },
            "weights": {
              "frustration": 14,
              "tension": 12,
              "trust": 8,
              "motive.autonomy.need": 10,
              "repetition": 8
            },
            "effects": {
              "tension": -5,
              "frustration": -8
            },
            "offer": {
              "label": "Lass uns über gemeinsame Zeit sprechen.",
              "next": "clarify",
              "signal": {
                "tags": [
                  "acknowledgment",
                  "clear_information"
                ],
                "motives": {
                  "importance": 6,
                  "reliability": 5
                },
                "tension": -4
              }
            }
          }
        }
      }
    },
    "bounded": {
      "ending": "Eigener Sonntag",
      "line": "Du behältst deinen Wochenendplan.",
      "feedback": "Zugehörigkeit und eigenständige Zeit können nebeneinander bestehen.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "negotiated": {
      "ending": "Neuer Termin",
      "line": "Ihr sprecht über eine andere Gelegenheit für gemeinsame Zeit.",
      "feedback": "Offene Aushandlung schafft Raum für beide Anliegen.",
      "defaultStrategy": "negotiate",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "cooperation": {
      "ending": "Freiwilliger Besuch",
      "line": "Du entscheidest dich für das gemeinsame Essen.",
      "feedback": "Teilnahme kann eine selbst gewählte Form von Nähe sein.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "consequence": {
      "ending": "Gewohnheit bleibt",
      "line": "Du übernimmst den bisherigen Termin und dein anderer Plan entfällt.",
      "feedback": "Deine Zeitentscheidung hat eine konkrete Konsequenz.",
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
    },
    "evidence_review": {
      "speaker": "Sam",
      "line": "Stimmt, du hast für Sonntag noch nicht zugesagt. Ich habe einfach so geplant wie sonst. Ich könnte auch fragen, wann es dir passt.",
      "presentation": {
        "pose": "reflective",
        "description": "Sam sieht sich die Fundstücke an."
      },
      "defaultStrategy": "clarify",
      "choices": {
        "negotiate": {
          "label": "Schauen wir gemeinsam in den Kalender.",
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
        "boundary": {
          "label": "Ich möchte die Einladung für mich entscheiden lassen.",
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
        "yes": {
          "label": "Ich komme gerne zum Essen.",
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
        "reflect": {
          "line": "Stimmt, du hast für Sonntag noch nicht zugesagt. Ich habe einfach so geplant wie sonst. Ich könnte auch fragen, wann es dir passt.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam hält inne."
          }
        },
        "restate": {
          "line": "Stimmt, du hast für Sonntag noch nicht zugesagt. Ich habe einfach so geplant wie sonst. Ich könnte auch fragen, wann es dir passt.",
          "presentation": {
            "pose": "tense",
            "description": "Sam spricht zögernd weiter."
          }
        },
        "repair": {
          "line": "Stimmt, du hast für Sonntag noch nicht zugesagt. Ich habe einfach so geplant wie sonst. Ich könnte auch fragen, wann es dir passt.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam betrachtet die Fundstücke erneut."
          }
        }
      },
      "reactions": [],
      "utility": {
        "allowPause": true,
        "noise": 1,
        "candidates": {
          "clarify": {
            "base": 50,
            "weights": {
              "motive.solidarity.need": 5,
              "motive.recognition.need": 4
            }
          },
          "reflect": {
            "base": 85,
            "when": {
              "paused": {
                "min": 100
              }
            },
            "weights": {
              "tension": -24,
              "trust": 12,
              "pressure": -6
            },
            "effects": {
              "tension": -7,
              "frustration": -5
            },
            "offer": {
              "label": "Was bedeutet dir das gemeinsame Essen?",
              "next": "evidence_review",
              "signal": {
                "tags": [
                  "acknowledgment",
                  "clear_information"
                ],
                "motives": {
                  "importance": 6,
                  "reliability": 5
                },
                "tension": -4
              }
            }
          },
          "restate": {
            "base": 70,
            "when": {
              "paused": {
                "min": 100
              }
            },
            "weights": {
              "tension": 20,
              "pressure": 10,
              "trust": -6,
              "motive.importance.need": 8
            },
            "effects": {
              "tension": -2
            }
          },
          "repair": {
            "base": 66,
            "when": {
              "turn": {
                "min": 5
              },
              "paused": {
                "max": 0
              },
              "schemaPeak": {
                "min": 35
              },
              "repetition": {
                "min": 25
              }
            },
            "weights": {
              "frustration": 14,
              "tension": 12,
              "trust": 8,
              "motive.autonomy.need": 10,
              "repetition": 8
            },
            "effects": {
              "tension": -5,
              "frustration": -8
            },
            "offer": {
              "label": "Lass uns über gemeinsame Zeit sprechen.",
              "next": "evidence_review",
              "signal": {
                "tags": [
                  "acknowledgment",
                  "clear_information"
                ],
                "motives": {
                  "importance": 6,
                  "reliability": 5
                },
                "tension": -4
              }
            }
          }
        }
      }
    }
  },
  "presentation": {
    "chapter": "02",
    "location": "Das Familienessen",
    "time": "So · 13:15",
    "description": "Der Tisch ist gedeckt. Auf der Kommode liegen der Familienkalender und eine Einladung.",
    "alt": "Das Familienessen mit interaktiven Gegenständen und Ausgang",
    "ambience": "family",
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
    "motives": "Sam sucht Nähe und Verlässlichkeit; zugleich ist Autonomie bedeutsam.",
    "schemas": "Vertraute Abläufe können Sicherheit vermitteln. Eine Erwartung an andere kann als kompensatorische Regel auftreten.",
    "relationship": "Beziehungskredit bildet frühere Beziehungserfahrungen ab. Er erzeugt keinen Anspruch auf Hilfe.",
    "strategies": {
      "direct_request": "Ein Anliegen wurde ausgesprochen.",
      "clarify": "Eine Interpretation wurde genauer besprochen.",
      "negotiate": "Eine gemeinsame Aushandlung wurde angeboten.",
      "indirect_appeal": "Die Figur versuchte, über eine indirekte Erwartung Einfluss zu nehmen.",
      "accept_boundary": "Die Figur erlebte eine Begrenzung oder eine Entscheidung.",
      "withdraw": "Die Begegnung endete.",
      "reflect": "Die Figur hielt inne und ließ Raum für eine weitere Entscheidung.",
      "restate": "Die Figur benannte ihr eigenes Anliegen noch einmal direkt.",
      "repair": "Die Figur unterbrach eine Wiederholung und bot einen anderen Zugang an."
    }
  },
  "investigation": {
    "objective": "Entwirre, was eine Tradition, eine Einladung und eine persönliche Zusage unterscheidet.",
    "puzzle": "connection",
    "category": "agreement"
  },
  "comparisons": {
    "item0:item1": "Ein wiederkehrender Termin und eine Einladung zeigen eine Erwartung, keine persönliche Zusage.",
    "item2:item3": "Ein eigener Plan und eine schöne gemeinsame Erinnerung können gleichzeitig bedeutsam sein.",
    "item0:item2": "Der wiederkehrende Termin kann mit deinem eigenen Sonntag kollidieren. Beide Planungen sind erkennbar.",
    "item0:item3": "Das Foto zeigt frühere gemeinsame Zeit; der Kalender beschreibt zukünftige Wiederholung.",
    "item1:item2": "Die Einladung und dein eigener Plan eröffnen eine Entscheidung über den Sonntag.",
    "item1:item3": "Die Einladung knüpft an gemeinsame Erinnerungen an. Eine aktuelle Zusage ist darin nicht dokumentiert."
  }
}
DATA, true, 512, JSON_THROW_ON_ERROR);
