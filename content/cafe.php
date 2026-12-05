<?php
declare(strict_types=1);
// Authored fictional content.
return json_decode(<<<'DATA'
{
  "id": "cafe",
  "title": "Eine offene Rechnung",
  "subtitle": "Ein früherer Gefallen steht plötzlich im Raum.",
  "scene": "assets/svg/cafe.svg",
  "npcId": "noor",
  "start": "start",
  "exit": "left",
  "objects": {
    "item0": {
      "label": "Veranstaltungsplan",
      "kind": "board",
      "x": 57,
      "y": 24,
      "clue": "item0"
    },
    "item1": {
      "label": "Alte Nachricht",
      "kind": "screen",
      "x": 38,
      "y": 72,
      "clue": "item1"
    },
    "item2": {
      "label": "Dein Kalender",
      "kind": "folder",
      "x": 63,
      "y": 68,
      "clue": "item2"
    },
    "item3": {
      "label": "Kassenbon",
      "kind": "document",
      "x": 18,
      "y": 39,
      "clue": "item3"
    }
  },
  "clues": {
    "item0": {
      "title": "Veranstaltungsplan",
      "text": "Aufbau am kommenden Samstag, 09–15 Uhr. Aufgaben: Tische, Technik und Dekoration.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Die Veranstaltung umfasst mehrere Aufgaben und mögliche Helfende."
        }
      ]
    },
    "item1": {
      "title": "Alte Nachricht",
      "text": "Nachricht vor drei Wochen: „Ich helfe gerne beim Umzug.“ Eine spätere Gegenleistung wurde nicht vereinbart.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Noor hatte die Umzugshilfe freiwillig angeboten, ohne spätere Gegenleistung."
        }
      ]
    },
    "item2": {
      "title": "Dein Kalender",
      "text": "Gestern eingetragen: Samstag ist bereits für eigene Aktivitäten geplant.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Am Samstag sind bereits eigene Aktivitäten geplant."
        }
      ]
    },
    "item3": {
      "title": "Kassenbon",
      "text": "Heutiger Kassenbon, Montag 15:20 Uhr. Beim Kaffee fragt Noor nach Unterstützung für kommenden Samstag.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Der Bon enthält die heute bestellten Getränke. Keine weiteren Vereinbarungen."
        }
      ]
    },
    "connection": {
      "title": "Entdeckter Zusammenhang",
      "text": "Die Umzugshilfe vor drei Wochen war freiwillig. Die heutige Bitte um einen neuen Beitrag zum Aufbau ist eine separate Aushandlung.",
      "detail": [
        {
          "label": "Verknüpfung",
          "value": "Veranstaltungsplan + Alte Nachricht"
        }
      ]
    }
  },
  "puzzles": {
    "connection": {
      "label": "Zeitlinie rekonstruieren",
      "requires": [
        "item0",
        "item1",
        "item2",
        "item3"
      ],
      "reward": "connection",
      "challenge": {
        "type": "sequence",
        "prompt": "Bringe die vier Ereignisse von früh nach spät in eine Reihenfolge.",
        "hint": "Die alte Nachricht stammt vor dem eigenen Samstagsplan; die neue Bitte kommt beim heutigen Kaffee. Der Aufbau liegt noch in der Zukunft.",
        "feedback": "Mindestens ein Ereignis steht an der falschen Stelle. Achte auf die Zeitangaben in Nachricht, Kalender und Veranstaltungsplan.",
        "items": {
          "setup": "Aufbau am kommenden Samstag",
          "request": "Heutige Bitte im Café",
          "move": "Umzugshilfe vor drei Wochen",
          "plans": "Deine gestern eingetragenen Samstagspläne"
        },
        "answer": [
          "move",
          "plans",
          "request",
          "setup"
        ]
      }
    }
  },
  "nodes": {
    "start": {
      "speaker": "Noor",
      "line": "Weißt du noch, wie ich dir beim Umzug geholfen habe? Am Samstag brauche ich jemanden für den ganzen Aufbau. Ich dachte direkt an dich.",
      "presentation": {
        "pose": "open",
        "description": "Noor hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "direct_request",
      "choices": {
        "ask": {
          "label": "Was genau brauchst du für den Aufbau?",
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
          "label": "Ich bin am Samstag nicht verfügbar.",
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
          "label": "Ich kann mir vorstellen, zu helfen.",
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
          "label": "Ich erinnere mich an deine freiwillige Hilfe. Welche Unterstützung wünschst du dir jetzt?",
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
          "line": "Schön, dich zu sehen. Für den Aufbau am Samstag suche ich Unterstützung. Ich würde dich gerne fragen und dir die Entscheidung offenlassen.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor atmet aus und wendet sich dir zu."
          }
        },
        "reflect": {
          "line": "Ich kann noch andere Menschen für den Aufbau fragen. Nimm dir Zeit für deine Entscheidung.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich wünsche mir Unterstützung beim Aufbau. Welche Zeit hättest du überhaupt?",
          "presentation": {
            "pose": "tense",
            "description": "Noor atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Ich komme auf die Umzugshilfe zurück. Das war damals meine Entscheidung; heute frage ich neu.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor unterbricht die Wiederholung und richtet den Blick neu aus."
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
              "label": "Welche konkrete Aufgabe ist noch offen?",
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
              "label": "Lass uns die aktuelle Bitte genauer ansehen.",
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
      "speaker": "Noor",
      "line": "Es sind ein paar Stunden Arbeit. Ich würde mich über Hilfe freuen, und ich habe noch niemanden gefragt.",
      "presentation": {
        "pose": "reflective",
        "description": "Noor hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "clarify",
      "choices": {
        "negotiate": {
          "label": "Ich kann dir eine begrenzte Zeit anbieten.",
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
          "label": "Ich bin am Samstag nicht verfügbar.",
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
          "label": "Ich kann mir vorstellen, zu helfen.",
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
          "label": "Ich erinnere mich an deine freiwillige Hilfe. Welche Unterstützung wünschst du dir jetzt?",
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
          "line": "Ich schaue mir an, welche Aufgaben ich selbst übernehmen kann.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich bin angespannt wegen der offenen Aufgaben. Mir hilft eine konkrete Rückmeldung.",
          "presentation": {
            "pose": "tense",
            "description": "Noor atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Vielleicht beschreiben wir erst einmal die einzelnen Aufgaben.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor unterbricht die Wiederholung und richtet den Blick neu aus."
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
              "label": "Welche konkrete Aufgabe ist noch offen?",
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
              "label": "Lass uns die aktuelle Bitte genauer ansehen.",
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
      "speaker": "Noor",
      "line": "Ich habe damals auch alles stehen und liegen lassen. Jetzt hätte ich wirklich gehofft, dass du mir etwas zurückgibst.",
      "presentation": {
        "pose": "tense",
        "description": "Noor spricht nach einer kurzen Pause."
      },
      "defaultStrategy": "indirect_appeal",
      "choices": {
        "boundary": {
          "label": "Ich schätze deine Hilfe und halte meinen Samstag frei.",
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
          "label": "Was genau brauchst du für den Aufbau?",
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
          "label": "Ich kann dir eine begrenzte Zeit anbieten.",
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
          "label": "Ich kann mir vorstellen, zu helfen.",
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
          "label": "Ich erinnere mich an deine freiwillige Hilfe. Welche Unterstützung wünschst du dir jetzt?",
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
          "line": "Verstanden. Ich frage noch andere Menschen, auch wenn ich auf deine Hilfe gehofft hatte.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor atmet aus und wendet sich dir zu."
          },
          "choiceLabels": {
            "boundary": "Danke. Dann wünsche ich dir gutes Gelingen beim Aufbau."
          }
        },
        "reflect": {
          "line": "Ich hatte auf Hilfe gehofft. Ich kann auch andere Möglichkeiten organisieren.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich bin enttäuscht, weil ich Unterstützung brauche. Ich möchte das direkt sagen.",
          "presentation": {
            "pose": "tense",
            "description": "Noor atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Ich wiederhole den früheren Gefallen. Lass uns die aktuelle Bitte getrennt betrachten.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor unterbricht die Wiederholung und richtet den Blick neu aus."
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
              "label": "Welche konkrete Aufgabe ist noch offen?",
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
              "label": "Lass uns die aktuelle Bitte genauer ansehen.",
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
      "speaker": "Noor",
      "line": "Danke. Kannst du den ganzen Tag bleiben, oder möchtest du nur eine bestimmte Aufgabe übernehmen?",
      "presentation": {
        "pose": "open",
        "description": "Noor hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "negotiate",
      "choices": {
        "limit": {
          "label": "Ich helfe für zwei Stunden.",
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
          "label": "Ich übernehme den ganzen Aufbau.",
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
          "label": "Ich möchte doch erst meine Pläne prüfen.",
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
          "label": "Ich erinnere mich an deine freiwillige Hilfe. Welche Unterstützung wünschst du dir jetzt?",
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
          "line": "Ich kann die Aufgaben so verteilen, dass du deinen Rahmen wählen kannst.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Mir ist eine klare Zeitabsprache wichtig.",
          "presentation": {
            "pose": "tense",
            "description": "Noor atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir können die Aufgaben neu aufteilen, ohne den ganzen Samstag zu verplanen.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor unterbricht die Wiederholung und richtet den Blick neu aus."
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
              "label": "Welche konkrete Aufgabe ist noch offen?",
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
              "label": "Lass uns die aktuelle Bitte genauer ansehen.",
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
      "ending": "Freier Samstag",
      "line": "Du behältst deine Pläne.",
      "feedback": "Dankbarkeit und eine eigene Entscheidung schließen sich nicht aus.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "negotiated": {
      "ending": "Zwei Stunden",
      "line": "Ihr vereinbart einen begrenzten Beitrag.",
      "feedback": "Ein konkreter Rahmen macht Unterstützung transparent.",
      "defaultStrategy": "negotiate",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "cooperation": {
      "ending": "Gemeinsamer Aufbau",
      "line": "Du entscheidest dich für den Aufbau in begrenztem Umfang.",
      "feedback": "Ein freiwilliger Gefallen kann Beziehung stärken.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "consequence": {
      "ending": "Ganzer Tag",
      "line": "Du übernimmst den Aufbau und deine Pläne verschieben sich.",
      "feedback": "Die Zeitentscheidung hat eine sichtbare Konsequenz.",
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
      "speaker": "Noor",
      "line": "Ja, beim Umzug habe ich damals einfach gerne geholfen. Für Samstag fehlt mir noch jemand für die Tische. Es wäre auch möglich, nur dafür zu kommen.",
      "presentation": {
        "pose": "reflective",
        "description": "Noor sieht sich die Fundstücke an."
      },
      "defaultStrategy": "clarify",
      "choices": {
        "negotiate": {
          "label": "Für die Tische kann ich zwei Stunden einplanen.",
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
          "label": "Danke für damals. Samstag bleibt bei meinem Plan.",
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
          "label": "Ich kann mir vorstellen, zu helfen.",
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
          "line": "Ja, beim Umzug habe ich damals einfach gerne geholfen. Für Samstag fehlt mir noch jemand für die Tische. Es wäre auch möglich, nur dafür zu kommen.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor hält inne."
          }
        },
        "restate": {
          "line": "Ja, beim Umzug habe ich damals einfach gerne geholfen. Für Samstag fehlt mir noch jemand für die Tische. Es wäre auch möglich, nur dafür zu kommen.",
          "presentation": {
            "pose": "tense",
            "description": "Noor spricht zögernd weiter."
          }
        },
        "repair": {
          "line": "Ja, beim Umzug habe ich damals einfach gerne geholfen. Für Samstag fehlt mir noch jemand für die Tische. Es wäre auch möglich, nur dafür zu kommen.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor betrachtet die Fundstücke erneut."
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
              "label": "Welche konkrete Aufgabe ist noch offen?",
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
              "label": "Lass uns die aktuelle Bitte genauer ansehen.",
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
    "chapter": "03",
    "location": "Das Café",
    "time": "Mo · 15:20",
    "description": "Kaffeeduft liegt in der Luft. Noor sitzt am Fenstertisch. Auf der Ablage liegt eine Veranstaltungsnotiz.",
    "alt": "Das Café mit interaktiven Gegenständen und Ausgang",
    "ambience": "cafe",
    "actor": {
      "id": "noor",
      "name": "Noor",
      "x": 76,
      "y": 78,
      "width": 21,
      "asset": "assets/svg/noor.svg",
      "variants": {
        "reflective": "assets/svg/noor-reflective.svg",
        "tense": "assets/svg/noor-tense.svg"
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
    "motives": "Noor wünscht sich Wichtigkeit, Solidarität und gegenseitige Unterstützung.",
    "schemas": "Noors fiktives Beziehungsschema kann frühere Hilfe mit der Erwartung neuer Hilfe verbinden.",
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
    "objective": "Rekonstruiere die zeitliche Reihenfolge von Gefallen, eigener Planung und neuer Bitte.",
    "puzzle": "connection",
    "category": "exchange"
  },
  "comparisons": {
    "item0:item1": "Die alte freiwillige Hilfe und der zukünftige Aufbau sind getrennte Ereignisse.",
    "item1:item2": "Der frühere Gefallen enthält keine spätere Zeitvereinbarung; der Samstagsplan entstand danach.",
    "item0:item2": "Die Aufbauzeit überschneidet sich mit deinen eigenen Plänen. Eine begrenzte Hilfe wäre eine neue Zeitentscheidung.",
    "item0:item3": "Der Kassenbon datiert das heutige Treffen; der Aufbau liegt noch in der Zukunft.",
    "item1:item3": "Die Nachricht stammt von einem früheren Ereignis. Die Bitte beim Kaffee ist eine neue Situation.",
    "item2:item3": "Dein Samstagsplan entstand vor der heutigen Bitte. Du kannst diese Information in die Aushandlung einbringen."
  }
}
DATA, true, 512, JSON_THROW_ON_ERROR);
