<?php
declare(strict_types=1);
// Authored fictional content.
return json_decode(<<<'DATA'
{
  "id": "office",
  "title": "Freitag, 16:45 Uhr",
  "subtitle": "Deine Arbeit ist erledigt. Alex hat noch eine Bitte. Wie möchtest du den Feierabend gestalten?",
  "scene": "assets/svg/office.svg",
  "start": "start",
  "exit": "left",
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
      "label": "Belege zusammenführen",
      "requires": [
        "plan",
        "time",
        "done",
        "agreement"
      ],
      "reward": "responsibility",
      "challenge": {
        "type": "pair",
        "prompt": "Welche zwei Dokumente belegen gemeinsam die Aufgabenverteilung und den aktuellen Bearbeitungsstand?",
        "hint": "Ein Wunsch nach Feierabend und eine allgemeine Teamregel belegen noch keinen konkreten Arbeitsstand.",
        "feedback": "Diese Kombination belegt noch nicht beides. Suche nach einer konkreten Zuteilung und einer konkreten Abgabe.",
        "items": {
          "calendar": "Kalender: privater Abendplan",
          "plan": "Projektplan: Zuordnung der Arbeitspakete",
          "agreement": "Pinnwand: allgemeine Teamabsprache",
          "done": "Projektordner: Abgabestatus"
        },
        "answer": [
          "plan",
          "done"
        ]
      }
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
          "signal": {
            "tags": [
              "acknowledgment",
              "competence_exposed"
            ],
            "motives": {
              "importance": 12,
              "recognition": 5,
              "autonomy": 4
            },
            "trust": 4,
            "tension": -4
          }
        },
        "no": {
          "label": "Ich möchte heute keine weitere Aufgabe übernehmen.",
          "next": "pressure",
          "signal": {
            "tags": [
              "request_declined",
              "task_remains"
            ],
            "motives": {
              "solidarity": -18,
              "autonomy": -6
            },
            "tension": 21,
            "frustration": 10
          }
        },
        "yes": {
          "label": "Ich übernehme die Präsentation.",
          "next": "extra",
          "signal": {
            "tags": [
              "cooperation",
              "relief"
            ],
            "motives": {
              "solidarity": 18,
              "importance": 7
            },
            "exchange": 15,
            "tension": -8
          }
        },
        "evidence": {
          "label": "Laut Projektplan liegt die Präsentation bei dir. Möchtest du Hilfe oder eine Neuverteilung?",
          "next": "transparent",
          "requires": [
            "responsibility"
          ],
          "signal": {
            "tags": [
              "competence_exposed",
              "task_remains",
              "acknowledgment"
            ],
            "motives": {
              "recognition": -9,
              "importance": 5,
              "reliability": 10
            },
            "tension": 9
          }
        }
      },
      "presentation": {
        "pose": "open",
        "description": "Alex blickt kurz vom Schreibtisch zu dir."
      },
      "defaultStrategy": "competence_image",
      "variants": {
        "reflect": {
          "line": "Ich kann erst einmal selbst sortieren, was mir bei den Folien fehlt. Nimm dir ruhig einen Moment.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Mir ist gerade wichtig, zu wissen, wie ich mit der Präsentation weiterkomme.",
          "presentation": {
            "pose": "tense",
            "description": "Alex atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir drehen uns um dieselbe Frage. Ich schaue noch einmal, welche Aufgabe bei mir liegt.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex unterbricht die Wiederholung und richtet den Blick neu aus."
          }
        }
      },
      "utility": {
        "allowPause": true,
        "noise": 1,
        "candidates": {
          "competence_image": {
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
              "label": "Was ist bei der Präsentation noch offen?",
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
              "label": "Schauen wir auf die konkrete Aufgabenverteilung.",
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
      "speaker": "Alex",
      "line": "Ich weiß grundsätzlich, wie es geht. Ich brauche einfach länger und möchte heute auch früh los.",
      "choices": {
        "help": {
          "label": "Ich kann dir kurz zeigen, wie du die Folien vorbereitest.",
          "next": "helped",
          "signal": {
            "tags": [
              "concrete_help",
              "cooperation",
              "recognition"
            ],
            "motives": {
              "recognition": 18,
              "solidarity": 12,
              "autonomy": 5
            },
            "exchange": 6,
            "trust": 4,
            "tension": -9
          }
        },
        "negotiate": {
          "label": "Wir können morgen über eine andere Verteilung sprechen.",
          "next": "negotiated",
          "signal": {
            "tags": [
              "acknowledgment",
              "cooperation",
              "task_remains"
            ],
            "motives": {
              "reliability": 12,
              "importance": 10,
              "autonomy": 8
            },
            "trust": 4,
            "tension": -4
          }
        },
        "no": {
          "label": "Ich möchte meine Zeit heute anders nutzen.",
          "next": "pressure",
          "signal": {
            "tags": [
              "request_declined",
              "task_remains"
            ],
            "motives": {
              "solidarity": -18,
              "autonomy": -6
            },
            "tension": 21,
            "frustration": 10
          }
        },
        "yes": {
          "label": "Ich nehme die Präsentation freiwillig an.",
          "next": "extra",
          "signal": {
            "tags": [
              "cooperation",
              "relief"
            ],
            "motives": {
              "solidarity": 18,
              "importance": 7
            },
            "exchange": 15,
            "tension": -8
          }
        },
        "evidence": {
          "label": "Laut Projektplan liegt die Präsentation bei dir. Möchtest du Hilfe oder eine Neuverteilung?",
          "next": "transparent",
          "requires": [
            "responsibility"
          ],
          "signal": {
            "tags": [
              "competence_exposed",
              "task_remains",
              "acknowledgment"
            ],
            "motives": {
              "recognition": -9,
              "importance": 5,
              "reliability": 10
            },
            "tension": 9
          }
        }
      },
      "presentation": {
        "pose": "reflective",
        "description": "Alex hält kurz inne und schaut zum Bildschirm."
      },
      "defaultStrategy": "clarify",
      "reactions": [
        {
          "when": {
            "schemaPeak": {
              "min": 60
            },
            "pressure": {
              "min": 45
            },
            "motive.recognition.activation": {
              "min": 30
            }
          },
          "strategy": "competence_image"
        }
      ],
      "variants": {
        "competence_image": {
          "line": "Ich weiß schon, wie es grundsätzlich geht. Bei dir sieht das einfach besser aus. Vielleicht kannst du es doch übernehmen?",
          "presentation": {
            "pose": "tense",
            "description": "Alex blickt kurz zum Projektordner und verschränkt die Arme."
          }
        },
        "reflect": {
          "line": "Ich merke, dass ich gerade vor allem früher losmöchte. Ich kann die Folien auch selbst fertigstellen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich brauche eine klare Entscheidung über die Präsentation; die Zeit wird knapp.",
          "presentation": {
            "pose": "tense",
            "description": "Alex atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Ich wiederhole mich. Vielleicht können wir die Schwierigkeit konkreter benennen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex unterbricht die Wiederholung und richtet den Blick neu aus."
          }
        }
      },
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
          "competence_image": {
            "base": 76,
            "when": {
              "schemaPeak": {
                "min": 60
              },
              "pressure": {
                "min": 45
              },
              "motive.recognition.activation": {
                "min": 30
              },
              "paused": {
                "max": 0
              }
            },
            "weights": {
              "schemaPeak": 5,
              "pressure": 5,
              "tension": 3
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
              "label": "Was ist bei der Präsentation noch offen?",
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
              "label": "Schauen wir auf die konkrete Aufgabenverteilung.",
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
    "transparent": {
      "speaker": "Alex",
      "line": "Eine Neuverteilung wäre mir lieber. Die Auswertung ist auch noch offen.",
      "choices": {
        "negotiate": {
          "label": "Ich biete morgen ein Gespräch über die Verteilung an.",
          "next": "negotiated",
          "signal": {
            "tags": [
              "acknowledgment",
              "cooperation",
              "task_remains"
            ],
            "motives": {
              "reliability": 12,
              "importance": 10,
              "autonomy": 8
            },
            "trust": 4,
            "tension": -4
          }
        },
        "no": {
          "label": "Heute bleibt die vereinbarte Aufteilung bestehen.",
          "next": "bounded",
          "signal": {
            "tags": [
              "request_declined",
              "task_remains"
            ],
            "motives": {
              "solidarity": -18,
              "autonomy": -6
            },
            "tension": 21,
            "frustration": 10
          }
        },
        "help": {
          "label": "Ich habe zehn Minuten für eine konkrete Frage.",
          "next": "helped",
          "signal": {
            "tags": [
              "concrete_help",
              "cooperation",
              "recognition"
            ],
            "motives": {
              "recognition": 18,
              "solidarity": 12,
              "autonomy": 5
            },
            "exchange": 6,
            "trust": 4,
            "tension": -9
          }
        }
      },
      "presentation": {
        "pose": "reflective",
        "description": "Alex blickt auf den Projektordner."
      },
      "defaultStrategy": "negotiate",
      "variants": {
        "reflect": {
          "line": "Ich sehe die Aufgabenverteilung noch einmal an. Eine Änderung ist eine gemeinsame Entscheidung.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Mir ist eine klare Absprache über die Auswertung wichtig.",
          "presentation": {
            "pose": "tense",
            "description": "Alex atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir kommen so nicht weiter. Ich schlage vor, die Aufgaben einzeln zu betrachten.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex unterbricht die Wiederholung und richtet den Blick neu aus."
          }
        }
      },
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
              "label": "Was ist bei der Präsentation noch offen?",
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
              "label": "Schauen wir auf die konkrete Aufgabenverteilung.",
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
      "speaker": "Alex",
      "line": "Oh. Ich hatte gedacht, wir unterstützen uns im Team. Jetzt wird mein Abend ziemlich kurz.",
      "choices": {
        "boundary": {
          "label": "Ich verstehe, dass du enttäuscht bist. Ich bleibe bei meiner Entscheidung.",
          "next": "bounded",
          "signal": {
            "tags": [
              "acknowledgment",
              "request_declined",
              "support_limited"
            ],
            "motives": {
              "importance": 10,
              "solidarity": -10,
              "boundaries": 5
            },
            "tension": 5
          }
        },
        "ask": {
          "label": "Was genau erhoffst du dir von meiner Unterstützung?",
          "next": "clarify",
          "signal": {
            "tags": [
              "acknowledgment",
              "competence_exposed"
            ],
            "motives": {
              "importance": 12,
              "recognition": 5,
              "autonomy": 4
            },
            "trust": 4,
            "tension": -4
          }
        },
        "yes": {
          "label": "Ich entscheide mich, die Präsentation zu übernehmen.",
          "next": "extra",
          "signal": {
            "tags": [
              "cooperation",
              "relief"
            ],
            "motives": {
              "solidarity": 18,
              "importance": 7
            },
            "exchange": 15,
            "tension": -8
          }
        },
        "negotiate": {
          "label": "Lass uns morgen eine gemeinsame Lösung suchen.",
          "next": "negotiated",
          "signal": {
            "tags": [
              "acknowledgment",
              "cooperation",
              "task_remains"
            ],
            "motives": {
              "reliability": 12,
              "importance": 10,
              "autonomy": 8
            },
            "trust": 4,
            "tension": -4
          }
        },
        "evidence": {
          "label": "Laut Projektplan liegt die Präsentation bei dir. Möchtest du Hilfe oder eine Neuverteilung?",
          "next": "transparent",
          "requires": [
            "responsibility"
          ],
          "signal": {
            "tags": [
              "competence_exposed",
              "task_remains",
              "acknowledgment"
            ],
            "motives": {
              "recognition": -9,
              "importance": 5,
              "reliability": 10
            },
            "tension": 9
          }
        }
      },
      "presentation": {
        "pose": "tense",
        "description": "Alex verschränkt die Arme und spricht nach einer kurzen Pause."
      },
      "defaultStrategy": "indirect_appeal",
      "reactions": [
        {
          "when": {
            "tension": {
              "min": 70
            }
          },
          "strategy": "indirect_appeal"
        },
        {
          "when": {
            "credit": {
              "min": 55
            },
            "tension": {
              "max": 69
            },
            "motive.solidarity.activation": {
              "max": 38
            }
          },
          "strategy": "accept_boundary"
        }
      ],
      "variants": {
        "accept_boundary": {
          "line": "Schade, ich hatte auf Hilfe gehofft. Ich verstehe, dass du deinen Abend verplant hast.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex atmet aus und nickt kurz."
          },
          "choiceLabels": {
            "boundary": "Danke. Ich mache jetzt Feierabend."
          }
        },
        "reflect": {
          "line": "Ich habe kurz darüber nachgedacht. Meine Enttäuschung ist da, und du kannst deinen Feierabend planen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich bin gerade angespannt, weil die Präsentation offen ist. Ich suche nach einer Lösung.",
          "presentation": {
            "pose": "tense",
            "description": "Alex atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Ich merke, dass ich wieder auf dieselbe Bitte zurückkomme. Ich kann auch andere Möglichkeiten suchen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex unterbricht die Wiederholung und richtet den Blick neu aus."
          }
        }
      },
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
                "min": 55
              },
              "tension": {
                "max": 69
              },
              "motive.solidarity.activation": {
                "max": 38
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
              "label": "Was ist bei der Präsentation noch offen?",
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
              "label": "Schauen wir auf die konkrete Aufgabenverteilung.",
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
    "extra": {
      "speaker": "Alex",
      "line": "Danke! Dann könnte ich dir auch die Auswertung schicken. Wie sieht es damit aus?",
      "choices": {
        "limit": {
          "label": "Bei der Präsentation bleibt es.",
          "next": "limited",
          "signal": {
            "tags": [
              "cooperation",
              "support_limited"
            ],
            "motives": {
              "solidarity": 7,
              "boundaries": 5
            },
            "exchange": 5
          }
        },
        "all": {
          "label": "Ich übernehme auch die Auswertung.",
          "next": "overload",
          "signal": {
            "tags": [
              "cooperation",
              "relief"
            ],
            "motives": {
              "solidarity": 20,
              "importance": 10
            },
            "exchange": 20,
            "tension": -10
          }
        },
        "reconsider": {
          "label": "Ich möchte die Verteilung doch unverändert lassen.",
          "next": "pressure",
          "signal": {
            "tags": [
              "request_declined",
              "task_remains",
              "competence_exposed"
            ],
            "motives": {
              "solidarity": -20,
              "reliability": -10
            },
            "tension": 24,
            "frustration": 8
          }
        },
        "evidence": {
          "label": "Laut Projektplan liegt die Präsentation bei dir. Möchtest du Hilfe oder eine Neuverteilung?",
          "next": "transparent",
          "requires": [
            "responsibility"
          ],
          "signal": {
            "tags": [
              "competence_exposed",
              "task_remains",
              "acknowledgment"
            ],
            "motives": {
              "recognition": -9,
              "importance": 5,
              "reliability": 10
            },
            "tension": 9
          }
        }
      },
      "presentation": {
        "pose": "open",
        "description": "Alex richtet sich auf und spricht weiter."
      },
      "defaultStrategy": "direct_request",
      "reactions": [
        {
          "when": {
            "reciprocity": {
              "min": 30
            },
            "motive.solidarity.satisfaction": {
              "min": 65
            }
          },
          "strategy": "indirect_appeal"
        }
      ],
      "variants": {
        "indirect_appeal": {
          "line": "Du hast mir schon so viel geholfen. Ohne dich wird das mit der Auswertung heute wirklich schwierig.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält den Projektordner einen Moment in der Hand."
          }
        },
        "reflect": {
          "line": "Moment, die Auswertung ist eine eigene Aufgabe. Lass uns die beiden Aufgaben getrennt betrachten.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Die Auswertung ist noch offen. Ich möchte konkret fragen, ob du dafür Zeit hast.",
          "presentation": {
            "pose": "tense",
            "description": "Alex atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir besprechen schon wieder zusätzliche Arbeit. Ich schaue, was ich selbst übernehmen kann.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex unterbricht die Wiederholung und richtet den Blick neu aus."
          }
        }
      },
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
          "indirect_appeal": {
            "base": 76,
            "when": {
              "reciprocity": {
                "min": 30
              },
              "motive.solidarity.satisfaction": {
                "min": 65
              },
              "paused": {
                "max": 0
              }
            },
            "weights": {
              "schemaPeak": 5,
              "pressure": 5,
              "tension": 3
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
              "label": "Was ist bei der Präsentation noch offen?",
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
              "label": "Schauen wir auf die konkrete Aufgabenverteilung.",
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
      "ending": "Eigener Feierabend",
      "line": "Du gehst mit der ursprünglichen Aufgabenverteilung aus dem Raum.",
      "feedback": "Eine Grenze kann bestehen bleiben, auch wenn Alex enttäuscht ist.",
      "presentation": {
        "pose": "neutral",
        "description": "Das Gespräch endet. Du gehst."
      },
      "defaultStrategy": "accept_boundary"
    },
    "helped": {
      "ending": "Hilfe zur Selbstständigkeit",
      "line": "Du bietest begrenzte Unterstützung an. Alex behält die Aufgabe.",
      "feedback": "Zuwendung und Eigenverantwortung können gleichzeitig Raum erhalten.",
      "presentation": {
        "pose": "neutral",
        "description": "Die Szene klingt aus."
      },
      "defaultStrategy": "accept_boundary"
    },
    "negotiated": {
      "ending": "Offene Verhandlung",
      "line": "Ihr vereinbart ein weiteres Gespräch über die Aufgabenverteilung.",
      "feedback": "Ein Angebot zur Klärung eröffnet Möglichkeiten; sein Ergebnis bleibt offen.",
      "presentation": {
        "pose": "neutral",
        "description": "Ihr beendet das Gespräch für heute."
      },
      "defaultStrategy": "negotiate"
    },
    "limited": {
      "ending": "Freiwillige Unterstützung",
      "line": "Du übernimmst eine Aufgabe und definierst den Umfang.",
      "feedback": "Entscheidend ist der von dir gewählte Rahmen.",
      "presentation": {
        "pose": "neutral",
        "description": "Die Szene klingt aus."
      },
      "defaultStrategy": "accept_boundary"
    },
    "overload": {
      "ending": "Zusätzliche Arbeit",
      "line": "Du verbringst mehr Zeit im Büro als ursprünglich geplant.",
      "feedback": "Die Entscheidung hat einen konkreten Preis: weniger freie Zeit. Du kannst andere Wege erkunden.",
      "presentation": {
        "pose": "neutral",
        "description": "Der Bildschirm bleibt an."
      },
      "defaultStrategy": "accept_boundary"
    },
    "left": {
      "ending": "Unterbrechung",
      "line": "Du verlässt das Büro. Die offene Frage kann zu einem späteren Zeitpunkt geklärt werden.",
      "feedback": "Auch das Beenden einer Interaktion ist ein möglicher Ausgang.",
      "presentation": {
        "pose": "neutral",
        "description": "Du verlässt das Büro."
      },
      "defaultStrategy": "withdraw"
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
    },
    "alt": "Büro mit Bildschirm, Kalender, Projektordner und Tür"
  },
  "debrief": {
    "intro": "Diese Auswertung beschreibt ausschließlich die fiktive Spielfigur und die tatsächlich gespielte Szene. Die dahinterliegenden Werte sind Spielparameter.",
    "motives": "Alex wünscht sich unter anderem Anerkennung und Solidarität. Unterschiedliche Reaktionen können diese Motive berühren.",
    "schemas": "Für Alex wurden ein Selbstschema zur Kompetenz und ein Beziehungsschema zur Verfügbarkeit anderer entworfen. Normen betreffen das eigene Verhalten, Regeln die Erwartungen an andere.",
    "relationship": "Beziehungskredit bildet in der Simulation frühere Beziehungserfahrungen ab. Unterstützung erzeugt keinen Anspruch auf weitere Hilfe.",
    "strategies": {
      "direct_request": "Ein Wunsch wurde offen formuliert.",
      "clarify": "Eine Schwierigkeit wurde genauer beschrieben.",
      "negotiate": "Eine offene Aushandlung wurde angeboten.",
      "indirect_appeal": "Die Figur versuchte, über einen indirekten Appell Entlastung zu erreichen.",
      "competence_image": "Die Figur stellte ihre Kompetenz als geringer dar, um eine Aufgabe abzugeben.",
      "accept_boundary": "Die Figur erlebte eine Entscheidung bzw. eine Begrenzung der Interaktion.",
      "withdraw": "Die Begegnung endete.",
      "reflect": "Die Figur hielt inne und ließ Raum für eine weitere Entscheidung.",
      "restate": "Die Figur benannte ihr eigenes Anliegen noch einmal direkt.",
      "repair": "Die Figur unterbrach eine Wiederholung und bot einen anderen Zugang an."
    }
  },
  "npcId": "alex",
  "investigation": {
    "objective": "Rekonstruiere, welche Arbeit vereinbart und welche bereits erledigt wurde.",
    "puzzle": "responsibility",
    "category": "agreement"
  },
  "comparisons": {
    "done:plan": "Die Zuteilung und der Abgabestatus ergänzen sich. Du kannst zwischen offener Arbeit und bereits erfüllten Aufgaben unterscheiden.",
    "agreement:time": "Dein Abendplan und die allgemeine Teamabsprache sind miteinander vereinbar. Freiwillige Unterstützung bleibt möglich.",
    "plan:time": "Die Zuordnung der Arbeit und dein eigener Zeitplan geben unterschiedliche Informationen.",
    "agreement:plan": "Der Projektplan regelt die konkreten Aufgaben. Die Teamabsprache beschreibt, wie Änderungen gemeinsam ausgehandelt werden können.",
    "done:time": "Die abgegebenen Arbeitspakete und der eigene Abendplan geben Kontext für eine Entscheidung über weitere Arbeit.",
    "agreement:done": "Der Ordner dokumentiert erledigte Aufgaben; zusätzliche Unterstützung kann freiwillig vereinbart werden."
  }
}
DATA, true, 512, JSON_THROW_ON_ERROR);
