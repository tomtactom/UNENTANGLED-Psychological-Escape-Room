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
      "x": 39,
      "y": 73,
      "clue": "item0"
    },
    "item1": {
      "label": "Notiz",
      "kind": "screen",
      "x": 16,
      "y": 26,
      "clue": "item1"
    },
    "item2": {
      "label": "Buch",
      "kind": "folder",
      "x": 52,
      "y": 68,
      "clue": "item2"
    },
    "item3": {
      "label": "Schlüssel",
      "kind": "document",
      "x": 65,
      "y": 27,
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
      "text": "„Vielleicht“ ist der dokumentierte Wortlaut. Sam interpretierte ihn als Zusage; der eigene Abendplan ist eine andere Perspektive.",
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
      "label": "Perspektiven trennen",
      "requires": [
        "item0",
        "item1",
        "item2",
        "item3"
      ],
      "reward": "connection",
      "challenge": {
        "type": "perspective",
        "prompt": "Welche Information ist dokumentiert, welche gehört zu Sams Interpretation und welche zu deiner aktuellen Planung?",
        "hint": "Die Nachricht enthält das Wort Vielleicht. Eine Interpretation kann nachvollziehbar sein, ohne eine Vereinbarung zu belegen.",
        "feedback": "Prüfe, welche Aussagen tatsächlich im Text stehen und welche eine Perspektive beschreiben.",
        "items": {
          "sam": "Sam ging von einem gemeinsamen Abend aus.",
          "message": "„Vielleicht sehen wir uns später, ich melde mich noch.“",
          "own": "Du möchtest lesen und dich ausruhen.",
          "rule": "Gemeinsame Zeit wird jeweils neu abgestimmt."
        },
        "options": {
          "record": "Dokumentierter Wortlaut / Absprache",
          "other": "Sams Interpretation",
          "self": "Eigene aktuelle Planung"
        },
        "answer": {
          "sam": "other",
          "message": "record",
          "own": "self",
          "rule": "record"
        }
      }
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
          "line": "Wir haben schon über eigene Pläne gesprochen. Was bedeutet dein Wunsch nach Zeit für dich heute?",
          "presentation": {
            "pose": "reflective",
            "description": "Sam atmet aus und wendet sich dir zu."
          }
        },
        "reflect": {
          "line": "Ich hatte deine Nachricht anders verstanden. Nimm dir Raum für deine Entscheidung.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich wünsche mir Klarheit darüber, ob wir heute Zeit miteinander verbringen.",
          "presentation": {
            "pose": "tense",
            "description": "Sam atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Vielleicht sprechen wir erst über die Nachricht, bevor wir den Abend planen.",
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
              "label": "Wie hast du die Nachricht verstanden?",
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
              "label": "Lass uns die Nachricht noch einmal ansehen.",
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
        },
        "evidence": {
          "label": "Wir haben die Nachricht verschieden verstanden.",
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
          "line": "Das Wort Vielleicht lässt tatsächlich offen, wie der Abend aussieht.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich bin verunsichert und möchte verstehen, was du gemeint hast.",
          "presentation": {
            "pose": "tense",
            "description": "Sam atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir könnten die Abmachung noch einmal gemeinsam ansehen.",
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
              "label": "Wie hast du die Nachricht verstanden?",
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
              "label": "Lass uns die Nachricht noch einmal ansehen.",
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
        },
        "evidence": {
          "label": "Wir haben die Nachricht verschieden verstanden.",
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
          "line": "Ich merke, dass mich das trifft. Ich akzeptiere, dass du Raum für dich brauchst.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam atmet aus und wendet sich dir zu."
          },
          "choiceLabels": {
            "boundary": "Danke. Dann bis ein anderes Mal."
          }
        },
        "reflect": {
          "line": "Ich merke meine Enttäuschung. Du kannst dir Zeit für dich nehmen.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich bin gerade verunsichert. Ich wünsche mir Klarheit über unsere gemeinsame Zeit.",
          "presentation": {
            "pose": "tense",
            "description": "Sam atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Ich greife dieselbe Sorge wieder auf. Wir können den Wunsch nach Nähe getrennt von deinem Plan betrachten.",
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
              "label": "Wie hast du die Nachricht verstanden?",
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
              "label": "Lass uns die Nachricht noch einmal ansehen.",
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
        },
        "evidence": {
          "label": "Wir haben die Nachricht verschieden verstanden.",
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
          "line": "Wir können eine Zeit vereinbaren, die für uns beide passt.",
          "presentation": {
            "pose": "reflective",
            "description": "Sam hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Mir ist wichtig zu wissen, welchen Rahmen du gerade möchtest.",
          "presentation": {
            "pose": "tense",
            "description": "Sam atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir können auch einen anderen Abend wählen.",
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
              "label": "Wie hast du die Nachricht verstanden?",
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
              "label": "Lass uns die Nachricht noch einmal ansehen.",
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
    },
    "evidence_review": {
      "speaker": "Sam",
      "line": "Ich habe aus deinem Vielleicht eine Zusage gemacht. Jetzt sehe ich, dass du es offen gemeint hast. Was passt dir heute?",
      "presentation": {
        "pose": "reflective",
        "description": "Sam sieht sich die Fundstücke an."
      },
      "defaultStrategy": "clarify",
      "choices": {
        "negotiate": {
          "label": "Dann sprechen wir über einen anderen Abend.",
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
          "label": "Heute nehme ich mir den Abend für mich.",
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
        "reflect": {
          "line": "Ich habe aus deinem Vielleicht eine Zusage gemacht. Jetzt sehe ich, dass du es offen gemeint hast. Was passt dir heute?",
          "presentation": {
            "pose": "reflective",
            "description": "Sam hält inne."
          }
        },
        "restate": {
          "line": "Ich habe aus deinem Vielleicht eine Zusage gemacht. Jetzt sehe ich, dass du es offen gemeint hast. Was passt dir heute?",
          "presentation": {
            "pose": "tense",
            "description": "Sam spricht zögernd weiter."
          }
        },
        "repair": {
          "line": "Ich habe aus deinem Vielleicht eine Zusage gemacht. Jetzt sehe ich, dass du es offen gemeint hast. Was passt dir heute?",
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
              "label": "Wie hast du die Nachricht verstanden?",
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
              "label": "Lass uns die Nachricht noch einmal ansehen.",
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
      "withdraw": "Die Begegnung endete.",
      "reflect": "Die Figur hielt inne und ließ Raum für eine weitere Entscheidung.",
      "restate": "Die Figur benannte ihr eigenes Anliegen noch einmal direkt.",
      "repair": "Die Figur unterbrach eine Wiederholung und bot einen anderen Zugang an."
    }
  },
  "investigation": {
    "objective": "Trenne den tatsächlichen Wortlaut von den beiden Interpretationen.",
    "puzzle": "connection",
    "category": "perspective"
  },
  "comparisons": {
    "item0:item1": "Der Wortlaut lässt eine Möglichkeit offen; die Absprache sieht eine erneute Abstimmung vor.",
    "item0:item2": "Eine mögliche Verabredung und dein heutiger Wunsch nach Ruhe sind unterschiedliche Informationen.",
    "item0:item3": "Der Wortlaut beschreibt eine mögliche Begegnung. Dein eigener Zugang bleibt unabhängig davon verfügbar.",
    "item1:item2": "Die offene Abstimmung lässt Raum für die aktuelle Planung, zu lesen und auszuruhen.",
    "item1:item3": "Gemeinsame Zeit ist eine Absprache. Der Schlüssel steht für die praktisch verfügbare Möglichkeit zu gehen.",
    "item2:item3": "Der Ruheplan ist eine eigene Präferenz. Der Zugang ermöglicht, ihn umzusetzen."
  }
}
DATA, true, 512, JSON_THROW_ON_ERROR);
