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
      "x": 30,
      "y": 55,
      "clue": "item0"
    },
    "item1": {
      "label": "Foliensatz",
      "kind": "screen",
      "x": 47,
      "y": 26,
      "clue": "item1"
    },
    "item2": {
      "label": "Aufgabenliste",
      "kind": "folder",
      "x": 17,
      "y": 61,
      "clue": "item2"
    },
    "item3": {
      "label": "Seminarhinweis",
      "kind": "document",
      "x": 66,
      "y": 51,
      "clue": "item3"
    }
  },
  "clues": {
    "item0": {
      "title": "Versionsverlauf",
      "text": "Versionsverlauf: Du hast Rechercheprotokoll und Literaturmatrix erstellt; Alex hat die Auswertungstabelle ergänzt.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Die Versionen zeigen Beiträge von dir und Alex."
        }
      ]
    },
    "item1": {
      "title": "Foliensatz",
      "text": "Die Titelfolie nennt euch beide. Die Vortragsnotiz nennt vor allem Alex' Arbeit.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Die mündliche Darstellung nennt hauptsächlich Alex."
        }
      ]
    },
    "item2": {
      "title": "Aufgabenliste",
      "text": "Aufgabenliste: Recherche und Literaturmatrix – du; Auswertung – Alex.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Recherche und Auswertung stammen aus unterschiedlichen Arbeitsbereichen."
        }
      ]
    },
    "item3": {
      "title": "Seminarhinweis",
      "text": "Die Lehrperson bietet Raum für eine schriftliche Ergänzung der tatsächlichen Projektbeiträge.",
      "detail": [
        {
          "label": "Beobachtung",
          "value": "Die Lehrperson bietet Raum für ergänzende Informationen."
        }
      ]
    },
    "connection": {
      "title": "Entdeckter Zusammenhang",
      "text": "Versionsverlauf und Aufgabenliste belegen Beiträge beider Beteiligten. Die mündliche Darstellung erwähnte vor allem Alex.",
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
      "label": "Beiträge zuordnen",
      "requires": [
        "item0",
        "item1",
        "item2",
        "item3"
      ],
      "reward": "connection",
      "challenge": {
        "type": "match",
        "prompt": "Verbinde jeden Beleg mit dem Beitrag, den er dokumentiert.",
        "hint": "Im Versionsverlauf stehen konkrete Abschnitte und Namen; die Titelfolie allein belegt nicht, was im Vortrag gesagt wurde.",
        "feedback": "Eine Zuordnung passt noch nicht zu den dokumentierten Beiträgen. Vergleiche Versionen und Aufgabenliste.",
        "items": {
          "research": "Rechercheprotokoll und Literaturmatrix",
          "analysis": "Auswertungstabelle",
          "slides": "Gemeinsame Titelfolie",
          "speech": "Notiz zum mündlichen Vortrag"
        },
        "options": {
          "self": "Dein Beitrag",
          "alex": "Alex' Beitrag",
          "both": "Beide genannt",
          "gap": "Vor allem Alex genannt"
        },
        "answer": {
          "research": "self",
          "analysis": "alex",
          "slides": "both",
          "speech": "gap"
        }
      }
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
          "line": "Wir haben schon zusammen gearbeitet. Ich habe unsere Präsentation vorhin vorgestellt und möchte mit dir abgleichen, wie unsere Beiträge dabei sichtbar geworden sind.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex atmet aus und wendet sich dir zu."
          }
        },
        "reflect": {
          "line": "Ich sehe die Präsentation noch einmal an. Wir können die Beiträge nachvollziehbar darstellen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Mir ist meine Arbeit am Projekt wichtig. Ich möchte auch verstehen, wie du deinen Beitrag erlebt hast.",
          "presentation": {
            "pose": "tense",
            "description": "Alex atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir könnten zuerst die dokumentierten Beiträge ansehen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex unterbricht die Wiederholung und richtet den Blick neu aus."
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
              "label": "Welche Beiträge waren im Vortrag sichtbar?",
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
              "label": "Lass uns die Beiträge konkret besprechen.",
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
        },
        "evidence": {
          "label": "Die Versionen zeigen unsere unterschiedlichen Beiträge. Lass uns das darstellen.",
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
          "line": "Ich habe deinen Beitrag bei der Vorstellung kaum erwähnt. Das lässt sich konkret besprechen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich bin angespannt, weil ich meine Arbeit sichtbar machen wollte.",
          "presentation": {
            "pose": "tense",
            "description": "Alex atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir reden über die Bewertung. Vielleicht schauen wir auf die tatsächlichen Beiträge.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex unterbricht die Wiederholung und richtet den Blick neu aus."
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
              "label": "Welche Beiträge waren im Vortrag sichtbar?",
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
              "label": "Lass uns die Beiträge konkret besprechen.",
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
        },
        "evidence": {
          "label": "Die Versionen zeigen unsere unterschiedlichen Beiträge. Lass uns das darstellen.",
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
          "line": "Ich habe deinen Beitrag zu wenig erwähnt. Lass uns die Darstellung ergänzen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex atmet aus und wendet sich dir zu."
          },
          "choiceLabels": {
            "boundary": "Danke. Ich mache meinen Beitrag zusätzlich transparent."
          }
        },
        "reflect": {
          "line": "Ich kann den Unterschied zwischen Rückmeldung und meiner Anspannung wahrnehmen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Ich merke, dass mich die Rückmeldung trifft. Ich möchte die Beiträge trotzdem besprechen.",
          "presentation": {
            "pose": "tense",
            "description": "Alex atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Ich wiederhole meine Sicht. Wir können den Versionsverlauf nutzen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex unterbricht die Wiederholung und richtet den Blick neu aus."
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
              "label": "Welche Beiträge waren im Vortrag sichtbar?",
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
              "label": "Lass uns die Beiträge konkret besprechen.",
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
        },
        "evidence": {
          "label": "Die Versionen zeigen unsere unterschiedlichen Beiträge. Lass uns das darstellen.",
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
          "line": "Wir können die Folien gemeinsam ergänzen oder die Beiträge getrennt darstellen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält inne und lässt einen Moment verstreichen."
          }
        },
        "restate": {
          "line": "Mir ist eine klare Darstellung wichtig. Was möchtest du ergänzen?",
          "presentation": {
            "pose": "tense",
            "description": "Alex atmet ein und spricht das eigene Anliegen direkt an."
          }
        },
        "repair": {
          "line": "Wir können die Beiträge Abschnitt für Abschnitt durchgehen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex unterbricht die Wiederholung und richtet den Blick neu aus."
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
              "label": "Welche Beiträge waren im Vortrag sichtbar?",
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
              "label": "Lass uns die Beiträge konkret besprechen.",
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
    },
    "evidence_review": {
      "speaker": "Alex",
      "line": "Die Recherche und Literaturmatrix sind von dir, die Auswertung von mir. In der Vorstellung habe ich hauptsächlich über meinen Teil gesprochen. Wir können das konkret ergänzen.",
      "presentation": {
        "pose": "reflective",
        "description": "Alex sieht sich die Fundstücke an."
      },
      "defaultStrategy": "clarify",
      "choices": {
        "negotiate": {
          "label": "Ergänzen wir die Beiträge anhand der Versionen.",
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
          "label": "Ich sende die dokumentierten Beiträge selbst an die Lehrperson.",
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
        "reflect": {
          "line": "Die Recherche und Literaturmatrix sind von dir, die Auswertung von mir. In der Vorstellung habe ich hauptsächlich über meinen Teil gesprochen. Wir können das konkret ergänzen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex hält inne."
          }
        },
        "restate": {
          "line": "Die Recherche und Literaturmatrix sind von dir, die Auswertung von mir. In der Vorstellung habe ich hauptsächlich über meinen Teil gesprochen. Wir können das konkret ergänzen.",
          "presentation": {
            "pose": "tense",
            "description": "Alex spricht zögernd weiter."
          }
        },
        "repair": {
          "line": "Die Recherche und Literaturmatrix sind von dir, die Auswertung von mir. In der Vorstellung habe ich hauptsächlich über meinen Teil gesprochen. Wir können das konkret ergänzen.",
          "presentation": {
            "pose": "reflective",
            "description": "Alex betrachtet die Fundstücke erneut."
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
              "label": "Welche Beiträge waren im Vortrag sichtbar?",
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
              "label": "Lass uns die Beiträge konkret besprechen.",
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
      "withdraw": "Die Begegnung endete.",
      "reflect": "Die Figur hielt inne und ließ Raum für eine weitere Entscheidung.",
      "restate": "Die Figur benannte ihr eigenes Anliegen noch einmal direkt.",
      "repair": "Die Figur unterbrach eine Wiederholung und bot einen anderen Zugang an."
    }
  },
  "investigation": {
    "objective": "Rekonstruiere die tatsächlichen Projektbeiträge und die Lücke in der Darstellung.",
    "puzzle": "connection",
    "category": "exchange"
  },
  "comparisons": {
    "item0:item1": "Die dokumentierten Beiträge und die mündliche Darstellung sind nicht deckungsgleich.",
    "item2:item3": "Die Aufgabenliste gibt konkrete Beiträge an; der Seminarhinweis eröffnet eine Ergänzung.",
    "item0:item2": "Versionsverlauf und Aufgabenliste belegen übereinstimmende Beiträge.",
    "item0:item3": "Die dokumentierten Arbeitsschritte bieten eine Grundlage für die angebotene Ergänzung.",
    "item1:item2": "Die mündliche Darstellung nennt weniger Beiträge als die Aufgabenliste dokumentiert.",
    "item1:item3": "Die bisherige Präsentation kann durch eine nachvollziehbare Ergänzung verändert werden."
  }
}
DATA, true, 512, JSON_THROW_ON_ERROR);
