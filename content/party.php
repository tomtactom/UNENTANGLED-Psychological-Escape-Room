<?php
declare(strict_types=1);
// Authored fictional content.
return json_decode(<<<'DATA'
{
  "id": "party",
  "title": "Zwischen den Stimmen",
  "subtitle": "Eine Einladung, widersprüchliche Eindrücke und eigene Entscheidungen.",
  "scene": "assets/svg/party.svg",
  "npcId": "noor",
  "start": "start",
  "exit": "left",
  "objects": {
    "item0": {
      "label": "Einladung",
      "kind": "board",
      "x": 18,
      "y": 25,
      "clue": "item0"
    },
    "item1": {
      "label": "Nachricht",
      "kind": "screen",
      "x": 57,
      "y": 57,
      "clue": "item1"
    },
    "item2": {
      "label": "Ruhebereich",
      "kind": "folder",
      "x": 29,
      "y": 68,
      "clue": "item2"
    },
    "item3": {
      "label": "Getränkekarte",
      "kind": "document",
      "x": 63,
      "y": 28,
      "clue": "item3"
    }
  },
  "clues": {
    "item0": {
      "title": "Einladung",
      "text": "Die Einladung lässt offen, wann Gäste kommen und gehen.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Die Einladung lässt offen, wann Gäste kommen und gehen."
        }
      ]
    },
    "item1": {
      "title": "Nachricht",
      "text": "Noor schrieb: Ich freue mich, wenn du vorbeikommst.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Noor schrieb: Ich freue mich, wenn du vorbeikommst."
        }
      ]
    },
    "item2": {
      "title": "Ruhebereich",
      "text": "Neben dem Raum gibt es eine ruhige Sitzecke.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Neben dem Raum gibt es eine ruhige Sitzecke."
        }
      ]
    },
    "item3": {
      "title": "Getränkekarte",
      "text": "Die Karte enthält Angebote für alle Gäste, keine Aufgabe für dich.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Die Karte enthält Angebote für alle Gäste, keine Aufgabe für dich."
        }
      ]
    },
    "connection": {
      "title": "Entdeckter Zusammenhang",
      "text": "Die Einladung und der Ruhebereich sind überprüfbar. Die Interpretation von Noors Blick bleibt eine offene Vermutung.",
      "detail": [
        {
          "label": "Verknüpfung",
          "value": "Einladung + Nachricht"
        }
      ]
    }
  },
  "puzzles": {
    "connection": {
      "label": "Beobachtung oder Vermutung?",
      "requires": [
        "item0",
        "item1",
        "item2",
        "item3"
      ],
      "reward": "connection",
      "challenge": {
        "type": "hypothesis",
        "prompt": "Welche zwei Aussagen sind anhand der Fundstücke tatsächlich belegt? Wähle genau zwei.",
        "hint": "Die Einladung und der verfügbare Ruhebereich sind überprüfbar. Die Absicht hinter einem Blick ist keine gesicherte Information.",
        "feedback": "Einige Aussagen gehen über das Beobachtbare hinaus. Bleibe bei den dokumentierten Informationen.",
        "items": {
          "lonely": "Noor will dich absichtlich unter Druck setzen.",
          "invitation": "Die Einladung lässt offen, wann Gäste gehen.",
          "judgment": "Noor hält dich für unhöflich.",
          "quiet": "Ein ruhiger Bereich ist zugänglich.",
          "debt": "Du hast Noor weitere Gesellschaft zugesagt."
        },
        "answer": [
          "invitation",
          "quiet"
        ]
      }
    }
  },
  "nodes": {
    "start": {
      "speaker": "Noor",
      "line": "Schön, dass du da bist. Du warst vorhin so still. Ist alles okay? Du könntest mir auch noch ein bisschen Gesellschaft leisten.",
      "presentation": {
        "pose": "open",
        "description": "Noor hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "direct_request",
      "choices": {
        "ask": {
          "label": "Was hast du vorhin wahrgenommen?",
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
          "label": "Ich möchte gerade etwas Zeit für mich.",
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
          "label": "Ich möchte gerne mit dir reden.",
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
          "label": "Ich verstehe die Einladung als offen. Was wünschst du dir gerade?",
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
          "line": "Schön, dich wiederzusehen. Ich würde gerne etwas mit dir reden, falls du gerade Raum dafür hast.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor atmet aus und wendet sich dir zu."
          }
        },
        "reflect": {
          "line": "Du kannst in Ruhe überlegen, ob du reden möchtest. Ich schaue mich inzwischen um.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich wünsche mir gerade Gesellschaft. Du kannst mir sagen, was für dich passt.",
          "presentation": {
            "pose": "tense",
            "description": "Noor atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Ich möchte nicht aus deinem Schweigen auf deine Wünsche schließen. Ich kann direkt fragen.",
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
              "label": "Was hast du vorhin wahrgenommen?",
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
              "label": "Lass uns die Situation offen besprechen.",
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
      "line": "Ich war unsicher, wie du dich fühlst. Ich würde gerne reden. Du kannst mir sagen, was gerade für dich passt.",
      "presentation": {
        "pose": "reflective",
        "description": "Noor hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "clarify",
      "choices": {
        "negotiate": {
          "label": "Ich biete ein kurzes Gespräch an.",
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
          "label": "Ich möchte gerade etwas Zeit für mich.",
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
          "label": "Ich möchte gerne mit dir reden.",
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
          "label": "Ich verstehe die Einladung als offen. Was wünschst du dir gerade?",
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
          "line": "Ich hatte einen Eindruck, und deine Sicht kann anders sein.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich bin unsicher, was du gerade brauchst. Ich möchte dich direkt fragen.",
          "presentation": {
            "pose": "tense",
            "description": "Noor atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir können das Gespräch auch offenlassen und später wieder aufnehmen.",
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
              "label": "Was hast du vorhin wahrgenommen?",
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
              "label": "Lass uns die Situation offen besprechen.",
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
      "line": "Ich hatte gehofft, dass du länger bei mir bleibst. Ich fühle mich gerade etwas allein.",
      "presentation": {
        "pose": "reflective",
        "description": "Noor spricht leise und schaut in Richtung der anderen Gäste."
      },
      "defaultStrategy": "direct_request",
      "choices": {
        "boundary": {
          "label": "Ich gehe jetzt in den Ruhebereich.",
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
          "label": "Was hast du vorhin wahrgenommen?",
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
          "label": "Ich biete ein kurzes Gespräch an.",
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
          "label": "Ich möchte gerne mit dir reden.",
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
          "label": "Ich verstehe die Einladung als offen. Was wünschst du dir gerade?",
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
          "line": "Danke, dass du es sagst. Ich schaue, mit wem ich noch sprechen kann.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor atmet aus und wendet sich dir zu."
          },
          "choiceLabels": {
            "boundary": "Danke. Ich gehe kurz in den Ruhebereich."
          }
        },
        "indirect_appeal": {
          "line": "Wenn du jetzt gehst, fühlt es sich für mich an, als wäre ich dir nicht wichtig. Ich hätte wirklich gerne, dass du bleibst.",
          "presentation": {
            "pose": "tense",
            "description": "Noor spricht leiser und hält kurz inne."
          }
        },
        "reflect": {
          "line": "Ich merke meine Einsamkeit. Ich kann mich auch an andere Menschen wenden.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich fühle mich gerade allein und würde gerne reden. Das ist mein Wunsch.",
          "presentation": {
            "pose": "tense",
            "description": "Noor atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Ich komme auf denselben Wunsch zurück. Vielleicht ist ein anderes Gespräch gerade passend.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor unterbricht die Wiederholung und richtet den Blick neu aus."
          }
        }
      },
      "reactions": [
        {
          "when": {
            "tension": {
              "min": 78
            },
            "schemaPeak": {
              "min": 55
            }
          },
          "strategy": "indirect_appeal"
        },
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
              "tension": {
                "min": 78
              },
              "schemaPeak": {
                "min": 55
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
              "label": "Was hast du vorhin wahrgenommen?",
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
              "label": "Lass uns die Situation offen besprechen.",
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
      "line": "Das klingt gut. Möchtest du hier bleiben, kurz nach draußen gehen oder später wiederkommen?",
      "presentation": {
        "pose": "open",
        "description": "Noor hält kurz inne und wendet sich dir zu."
      },
      "defaultStrategy": "negotiate",
      "choices": {
        "limit": {
          "label": "Ich entscheide mich für ein längeres Gespräch.",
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
          "label": "Ich bleibe noch den ganzen Abend.",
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
          "label": "Ich möchte noch einmal in mich hineinhorchen.",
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
          "label": "Ich verstehe die Einladung als offen. Was wünschst du dir gerade?",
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
          "line": "Wir können kurz reden oder eine Pause machen. Du kannst deinen Rahmen wählen.",
          "presentation": {
            "pose": "reflective",
            "description": "Noor hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Mir hilft eine klare Absprache darüber, wie lange du reden möchtest.",
          "presentation": {
            "pose": "tense",
            "description": "Noor atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir können auch später wieder miteinander sprechen.",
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
              "label": "Was hast du vorhin wahrgenommen?",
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
              "label": "Lass uns die Situation offen besprechen.",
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
      "ending": "Eigene Pause",
      "line": "Du gehst in die ruhigere Ecke.",
      "feedback": "Eine Irritation kann Anlass für eine Pause sein, ohne eine Absicht zu beweisen.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "negotiated": {
      "ending": "Kurzes Gespräch",
      "line": "Ihr vereinbart eine kurze Unterhaltung.",
      "feedback": "Ein direkter Wunsch kann klarer sein als eine Vermutung.",
      "defaultStrategy": "negotiate",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "cooperation": {
      "ending": "Freiwillige Gesellschaft",
      "line": "Du entscheidest dich für weitere gemeinsame Zeit.",
      "feedback": "Eigene Interessen können mit Kontakt zusammenpassen.",
      "defaultStrategy": "accept_boundary",
      "presentation": {
        "pose": "neutral",
        "description": "Die Begegnung klingt aus."
      }
    },
    "consequence": {
      "ending": "Länger geblieben",
      "line": "Du bleibst und verschiebst deine Pause.",
      "feedback": "Mehrdeutige Signale bleiben mehrdeutig.",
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
      "line": "Ich habe dich vorhin still gesehen und war unsicher. Ich kann nicht wissen, was das für dich bedeutet. Magst du reden oder gerade lieber Pause machen?",
      "presentation": {
        "pose": "reflective",
        "description": "Noor sieht sich die Fundstücke an."
      },
      "defaultStrategy": "clarify",
      "choices": {
        "negotiate": {
          "label": "Ein kurzes Gespräch passt gerade.",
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
          "label": "Ich gehe erstmal in den Ruhebereich.",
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
          "label": "Ich möchte gerne mit dir reden.",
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
          "line": "Ich habe dich vorhin still gesehen und war unsicher. Ich kann nicht wissen, was das für dich bedeutet. Magst du reden oder gerade lieber Pause machen?",
          "presentation": {
            "pose": "reflective",
            "description": "Noor hält inne."
          }
        },
        "restate": {
          "line": "Ich habe dich vorhin still gesehen und war unsicher. Ich kann nicht wissen, was das für dich bedeutet. Magst du reden oder gerade lieber Pause machen?",
          "presentation": {
            "pose": "tense",
            "description": "Noor spricht zögernd weiter."
          }
        },
        "repair": {
          "line": "Ich habe dich vorhin still gesehen und war unsicher. Ich kann nicht wissen, was das für dich bedeutet. Magst du reden oder gerade lieber Pause machen?",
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
              "label": "Was hast du vorhin wahrgenommen?",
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
              "label": "Lass uns die Situation offen besprechen.",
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
    "chapter": "06",
    "location": "Die Party",
    "time": "Fr · 21:15",
    "description": "Gedämpfte Musik, warmes Licht und mehrere Gesprächsgruppen. Noor wartet in einer ruhigeren Ecke.",
    "alt": "Die Party mit interaktiven Gegenständen und Ausgang",
    "ambience": "party",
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
    "motives": "Noor wünscht sich Kontakt und Wichtigkeit. Ein authentischer Wunsch nach Gesellschaft ist möglich.",
    "schemas": "Die Erwartung, übersehen zu werden, kann die Interpretation beeinflussen. Irritation ist kein Beweis für Manipulation.",
    "relationship": "Beziehungskredit bildet frühere Beziehungserfahrungen ab. Er erzeugt keinen Anspruch auf Hilfe.",
    "strategies": {
      "direct_request": "Noor äußerte einen Wunsch oder beschrieb Einsamkeit. Das kann eine authentische Bitte sein; ein Störgefühl allein beweist keine verdeckte Absicht.",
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
    "objective": "Unterscheide gesicherte Beobachtungen von offenen Vermutungen über Absichten.",
    "puzzle": "connection",
    "category": "perspective"
  },
  "comparisons": {
    "item0:item1": "Die Einladung und die Nachricht dokumentieren einen Wunsch nach Kontakt, keine eindeutige Absicht hinter Noors Blick.",
    "item0:item2": "Offene Teilnahme und der Ruhebereich geben dir mehrere Handlungsmöglichkeiten.",
    "item0:item3": "Ein offenes Treffen und eine allgemein zugängliche Getränkekarte beschreiben Möglichkeiten für alle Gäste.",
    "item1:item2": "Der Wunsch nach Kontakt und der zugängliche Ruhebereich können nebeneinander bestehen.",
    "item1:item3": "Eine Nachricht und die Angebote für alle Gäste geben keine eindeutige Auskunft über Noors aktuelle Absicht.",
    "item2:item3": "Der Raum bietet verschiedene Möglichkeiten, Zeit auf der Party zu verbringen."
  }
}
DATA, true, 512, JSON_THROW_ON_ERROR);
