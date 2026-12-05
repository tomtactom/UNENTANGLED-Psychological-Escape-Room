<?php
declare(strict_types=1);
return json_decode(<<<'DATA'
{
  "version": 1,
  "title": "Das siebte Fenster · Die Lichtprobe",
  "intro": "Heute Abend öffnet die Ausstellung. Finde deine Zeichnung und entscheide, wie du teilnehmen möchtest. In der Galerie fehlt der siebte Rahmen. Was ist mit ihm passiert?",
  "rooms": {
    "hall": {
      "name": "Eingangshalle",
      "scene": "assets/svg/mystery-hall.svg",
      "description": "Ein ehemaliges Atelier. Heute Abend öffnet die Ausstellung. Durch die offenen Türen hörst du die Vorbereitungen.",
      "links": [
        "office",
        "workshop",
        "cafe",
        "gallery"
      ]
    },
    "office": {
      "name": "Büro",
      "scene": "assets/svg/office.svg",
      "description": "Auf dem Tisch liegen die letzten Unterlagen. Deine eigene Zeichnung wartet in der Schublade.",
      "links": [
        "hall",
        "workshop"
      ]
    },
    "workshop": {
      "name": "Werkstatt",
      "scene": "assets/svg/mystery-workshop.svg",
      "description": "Werkzeug, Glas und alte Projektorteile. Ein Transportkasten steht unter der Werkbank.",
      "links": [
        "hall",
        "office",
        "gallery"
      ]
    },
    "cafe": {
      "name": "Café",
      "scene": "assets/svg/cafe.svg",
      "description": "Zwischen Tassen und Musikproben liegt eine Sammlung von Erinnerungen.",
      "links": [
        "hall",
        "gallery"
      ]
    },
    "gallery": {
      "name": "Galerie",
      "scene": "assets/svg/mystery-gallery.svg",
      "description": "Sechs Bilder hängen bereits. Der Platz in der Mitte wirkt leer, und ein Lichtstrahl trifft die Wand.",
      "links": [
        "hall",
        "workshop",
        "cafe"
      ]
    }
  },
  "items": {
    "key": {
      "name": "Messingschlüssel",
      "description": "Der kleine Schlüssel passt zur eigenen Schublade.",
      "icon": "⚿"
    },
    "drawing": {
      "name": "Deine Zeichnung",
      "description": "Eine selbst gewählte Ansicht des Hauses.",
      "icon": "▧"
    },
    "film": {
      "name": "Transparenzfolie",
      "description": "Eine Folie mit der Grafik für Alex’ Präsentation.",
      "icon": "▤"
    },
    "filter": {
      "name": "Glasfilter",
      "description": "Sechs drehbare Glaselemente aus dem Transportkasten.",
      "icon": "◈"
    },
    "frame": {
      "name": "Siebter Rahmen",
      "description": "Ein Rahmen mit beweglicher Rückseite und einer spiegelnden Fläche.",
      "icon": "▣"
    }
  },
  "evidence": {
    "manifest": {
      "name": "Transportliste",
      "text": "Position 7: Rahmen mit Rückwand. 16:20 in die Werkstatt gebracht. Kürzel S.",
      "source": "Transportliste in der Werkstatt"
    },
    "photo": {
      "name": "Lichtprobe",
      "text": "Die Lichtprobe von 16:15 zeigt einen hellen Reflex am siebten Feld. Auf der Rückseite ist ein Lichtweg skizziert: Eintritt links oben, Austritt rechts unten; sechs Glaselemente.",
      "source": "Fotostreifen im Café"
    },
    "receipt": {
      "name": "Reparaturzettel",
      "text": "„Rückwand drehen, Streulicht prüfen.“ Der Auftrag ist für Rahmen 7 eingetragen.",
      "source": "Werkbank"
    },
    "alex_view": {
      "name": "Alex’ Erinnerung",
      "text": "Alex sah eine Lücke, als die Präsentation begann. Alex vermutet zunächst, dass das Ausstellungsstück vergessen wurde.",
      "source": "Gespräch mit Alex"
    },
    "sam_view": {
      "name": "Sams Erinnerung",
      "text": "Sam hat Rahmen 7 zur Werkstatt gebracht, nachdem das Glas das Licht zurückwarf. Sam kennt den weiteren Verbleib nicht.",
      "source": "Gespräch mit Sam"
    },
    "noor_view": {
      "name": "Noors Erinnerung",
      "text": "Noor sah bei der Probe nur einen hellen Fleck. Noor hielt die Lücke zunächst für Teil des Entwurfs.",
      "source": "Gespräch mit Noor"
    },
    "projection": {
      "name": "Verdeckte Projektion",
      "text": "Bei korrekt gedrehten Glasscheiben erscheint ein Satz: „Das siebte Bild entsteht erst, wenn jemand davorsteht.“",
      "source": "Optikversuch"
    },
    "artist_note": {
      "name": "Notiz hinter dem Spiegel",
      "text": "„Der Spiegel gibt jeder Person einen Platz, ohne einen Namen vorzugeben.“",
      "source": "Geöffnete Rückwand"
    }
  },
  "objects": {
    "letter": {
      "room": "hall",
      "label": "Einladung",
      "x": 32,
      "y": 50,
      "text": "Dein Name steht auf einer offenen Karte. Du kannst heute eine eigene Zeichnung ausstellen. In der Galerie ist ein ungewöhnlicher Rahmen verschwunden."
    },
    "hook": {
      "room": "office",
      "label": "Schlüsselbrett",
      "x": 19,
      "y": 25,
      "text": "Ein Messingschlüssel hängt hinter einer Karte.",
      "take": "key",
      "requires": {
        "flagsAbsent": [
          "key_received"
        ]
      }
    },
    "drawer": {
      "room": "office",
      "label": "Schublade",
      "x": 51,
      "y": 77,
      "text": "Die Schublade ist verschlossen. Eine kleine Messingöffnung zeigt das passende Schloss.",
      "use": {
        "key": {
          "text": "Die Schublade öffnet sich. Darin liegt deine Zeichnung.",
          "give": [
            "drawing"
          ],
          "flags": [
            "drawer_open"
          ],
          "once": "drawer_open"
        }
      },
      "after": {
        "flag": "drawer_open",
        "text": "Die Schublade steht offen. Dein Beitrag ist bereit."
      }
    },
    "laptop": {
      "room": "office",
      "label": "Laptop",
      "x": 31,
      "y": 50,
      "text": "Alex' letzte Folie enthält einen Platzhalter für die Ausstellungsgrafik. Eine Exportnotiz verweist auf die Folienmappe.",
      "after": {
        "flag": "slides_done",
        "text": "Die Grafik ist eingefügt. Alex’ Präsentation ist fertig."
      },
      "use": {
        "film": {
          "text": "Du setzt die Grafikfolie neben den Laptop. Alex kann die Folie in die Präsentation übernehmen.",
          "flags": [
            "slides_done"
          ],
          "consume": [
            "film"
          ],
          "once": "slides_done"
        }
      }
    },
    "folder": {
      "room": "office",
      "label": "Folienmappe",
      "x": 42,
      "y": 65,
      "text": "Zwischen den Unterlagen steckt eine transparente Grafikfolie.",
      "take": "film"
    },
    "manifest": {
      "room": "workshop",
      "label": "Transportliste",
      "x": 20,
      "y": 31,
      "text": "Ein Eintrag verweist auf Position 7 und einen Transport um 16:20.",
      "evidence": "manifest"
    },
    "repair": {
      "room": "workshop",
      "label": "Reparaturzettel",
      "x": 70,
      "y": 38,
      "text": "Der Zettel enthält einen Auftrag für die Rückwand von Rahmen 7.",
      "evidence": "receipt"
    },
    "crate": {
      "room": "workshop",
      "label": "Transportkasten",
      "x": 40,
      "y": 73,
      "text": "Im Transportkasten liegen sechs Glaselemente und ein Rahmen mit einer verdeckten Rückwand.",
      "take": "filter",
      "after": {
        "flag": "optics_solved",
        "text": "Der Rahmen ist untersucht und bereit für die Galerie."
      }
    },
    "projector": {
      "room": "workshop",
      "label": "Lichttisch",
      "x": 52,
      "y": 48,
      "text": "Sechs drehbare Glaselemente werden in den Lichttisch eingesetzt. Die alte Lichtprobe kann einen Hinweis geben.",
      "use": {
        "filter": {
          "text": "Du setzt die sechs Glaselemente ein. Der Lichttisch lässt sich jetzt ausprobieren.",
          "flags": [
            "optics_ready"
          ],
          "once": "optics_ready"
        }
      }
    },
    "photo": {
      "room": "cafe",
      "label": "Fotostreifen",
      "x": 29,
      "y": 65,
      "text": "Eine Aufnahme zeigt die Lichtprobe der Galerie vor dem Transport.",
      "evidence": "photo"
    },
    "jukebox": {
      "room": "cafe",
      "label": "Musikliste",
      "x": 62,
      "y": 27,
      "text": "Noor hat eine Mischung aus ruhigen und lebhaften Stücken zusammengestellt."
    },
    "bench": {
      "room": "cafe",
      "label": "Fenstertisch",
      "x": 46,
      "y": 42,
      "text": "Hier ist Platz für eine kurze Pause. Niemand erwartet eine Entscheidung von dir."
    },
    "wall": {
      "room": "gallery",
      "label": "Leeres Feld",
      "x": 50,
      "y": 39,
      "text": "Die Halterung für Rahmen 7 ist frei. Am Rand sind Kratzer vom letzten Aufbau.",
      "use": {
        "frame": {
          "text": "Du setzt den Rahmen ein. Auf der Rückseite erscheint der alte Satz, den die Lichtprobe sichtbar gemacht hat.",
          "flags": [
            "frame_installed"
          ],
          "once": "frame_installed",
          "consume": [
            "frame"
          ]
        }
      },
      "after": {
        "flag": "frame_installed",
        "text": "Die spiegelnde Fläche zeigt einen Ausschnitt der Galerie und den Menschen davor."
      }
    },
    "display": {
      "room": "gallery",
      "label": "Dein Ausstellungsplatz",
      "x": 20,
      "y": 54,
      "text": "Eine leere Halterung mit deinem Namen.",
      "use": {
        "drawing": {
          "text": "Deine Zeichnung hängt jetzt neben den sechs Bildern. Dein eigener Beitrag ist sichtbar.",
          "flags": [
            "art_installed"
          ],
          "once": "art_installed",
          "consume": [
            "drawing"
          ]
        }
      },
      "after": {
        "flag": "art_installed",
        "text": "Deine Zeichnung hängt hier."
      }
    },
    "light": {
      "room": "gallery",
      "label": "Lichtschalter",
      "x": 78,
      "y": 52,
      "text": "Das Licht ist auf die Bilder gerichtet.",
      "toggle": "soft_light",
      "after": {
        "flag": "soft_light",
        "text": "Das Licht ist jetzt gedimmt; die Spiegelung verändert sich."
      }
    },
    "notebook": {
      "room": "hall",
      "label": "Hausplan",
      "x": 65,
      "y": 48,
      "text": "Alle Räume sind offen. Die Menschen bewegen sich zwischen ihnen. Du kannst jederzeit zurückkehren."
    },
    "secret": {
      "room": "workshop",
      "label": "Geöffnete Rückwand",
      "x": 41,
      "y": 55,
      "text": "Hinter der Rückwand steckt eine kleine Karte: „Ich wollte kein Bild über die anderen hängen. Der Spiegel gibt jeder Person einen Platz, ohne einen Namen vorzugeben.“",
      "visibleWhen": "optics_solved",
      "evidence": "artist_note"
    },
    "shared_cup": {
      "room": "cafe",
      "label": "Zwei Tassen",
      "x": 46,
      "y": 34,
      "text": "Sam und Noor haben einen ruhigen Platz für die Gäste eingerichtet. Zwei Tassen stehen am Fenster.",
      "visibleWhen": "shared_cafe"
    },
    "caption": {
      "room": "gallery",
      "label": "Neue Bildunterschrift",
      "x": 40,
      "y": 28,
      "text": "Alex hat die Beschriftung ergänzt: „Rahmen 7 · Werkstatt, Lichtprüfung“. Der Transport wurde in den Ausstellungsunterlagen festgehalten.",
      "visibleWhen": "caption_revised"
    },
    "light_note": {
      "room": "gallery",
      "label": "Neue Lichtprobe",
      "x": 68,
      "y": 50,
      "text": "Noor hat den Lichtkegel anhand der alten Aufnahme korrigiert. Ein neuer Versuch zeigt die Wand ohne grellen Reflex.",
      "visibleWhen": "lighting_corrected"
    }
  },
  "actors": {
    "alex": {
      "name": "Alex",
      "asset": "assets/svg/alex.svg",
      "home": "office",
      "positions": {
        "office": [
          73,
          69
        ],
        "gallery": [
          75,
          76
        ],
        "hall": [
          23,
          77
        ]
      },
      "tasks": [
        {
          "id": "slides",
          "room": "office",
          "label": "arbeitet an der Präsentation",
          "base": 57,
          "weights": {
            "motive.recognition.need": 25,
            "tension": -12
          },
          "once": "slides_done"
        },
        {
          "id": "hang",
          "room": "gallery",
          "label": "richtet die Bilder aus",
          "base": 42,
          "weights": {
            "motive.autonomy.need": 20
          },
          "once": "alex_hung"
        },
        {
          "id": "break",
          "room": "hall",
          "label": "betrachtet die Zeichnungen am Eingang",
          "base": 36,
          "weights": {
            "tension": 32
          }
        },
        {
          "id": "check",
          "room": "gallery",
          "label": "prüft die Bildabstände",
          "base": 33,
          "weights": {
            "motive.recognition.need": 18
          }
        },
        {
          "id": "caption",
          "room": "gallery",
          "label": "ergänzt die Beschriftung zu Rahmen 7",
          "base": 82,
          "weights": {
            "motive.recognition.need": 18
          },
          "once": "caption_revised",
          "requiresKnowledge": [
            "manifest"
          ]
        }
      ],
      "topics": {
        "project": {
          "label": "Was machst du gerade?",
          "lines": [
            "Die Grafik fehlt noch. Ich schaue im Ordner nach.",
            "Ich habe mich in der letzten Folie verrannt. Ein kurzer Hinweis wäre hilfreich."
          ],
          "signal": {
            "tags": [
              "clear_information"
            ],
            "motives": {
              "recognition": 3
            }
          }
        },
        "memory": {
          "label": "Was hast du in der Galerie gesehen?",
          "evidence": "alex_view",
          "lines": [
            "Ich kam zur Probe, da war das siebte Feld schon leer. Ich dachte, jemand hätte das Bild vergessen.",
            "Ich habe eigentlich nur die Lücke gesehen. Was davor passierte, weiß ich nicht."
          ]
        },
        "drawing": {
          "label": "Meine Zeichnung zeigen",
          "requiresItem": "drawing",
          "lines": [
            "Das ist ja deine Ansicht vom Fenster! Ich mag die Linien.",
            "Die Perspektive ist interessant. Stell sie ruhig so aus, wie du sie gezeichnet hast."
          ],
          "signal": {
            "tags": [
              "recognition"
            ],
            "motives": {
              "recognition": 5
            }
          }
        },
        "help": {
          "label": "Alex die Grafikfolie anbieten",
          "requiresItem": "film",
          "consume": [
            "film"
          ],
          "flags": [
            "slides_done"
          ],
          "lines": [
            "Genau die Grafik! Danke, ich füge sie selbst ein.",
            "Die Folie hilft. Ich kümmere mich um den Rest."
          ],
          "signal": {
            "tags": [
              "recognition",
              "concrete_help"
            ],
            "motives": {
              "recognition": 12,
              "solidarity": 10
            },
            "tension": -12
          },
          "requiresAbsent": [
            "slides_done"
          ]
        },
        "boundary": {
          "label": "Ich kümmere mich jetzt um meine Zeichnung.",
          "lines": [
            "Okay, ich suche die Datei selbst.",
            "Ach, ich hatte auf Unterstützung gehofft. Ich schaue erst einmal selbst weiter."
          ],
          "signal": {
            "tags": [
              "request_declined",
              "support_limited"
            ],
            "motives": {
              "solidarity": -9
            },
            "tension": 8
          }
        }
      },
      "perception": {
        "observation": "Als Alex zur Probe kam, war das siebte Feld leer.",
        "initial": "Vielleicht hat jemand das Bild vergessen.",
        "uncertain": "Ich weiß nur, dass ich die Lücke gesehen habe. Was davor passierte, war ich nicht dabei.",
        "revised": "Die Transportliste dokumentiert den Weg in die Werkstatt. Meine erste Vermutung passt dazu nicht.",
        "revisesOn": [
          "manifest",
          "receipt"
        ]
      }
    },
    "sam": {
      "name": "Sam",
      "asset": "assets/svg/sam.svg",
      "home": "workshop",
      "positions": {
        "workshop": [
          76,
          76
        ],
        "cafe": [
          72,
          72
        ],
        "gallery": [
          26,
          77
        ]
      },
      "tasks": [
        {
          "id": "repair",
          "room": "workshop",
          "label": "sortiert Werkzeug",
          "base": 56,
          "weights": {
            "motive.autonomy.need": 15
          },
          "once": "sam_sorted"
        },
        {
          "id": "coffee",
          "room": "cafe",
          "label": "stellt eine Tasse ans Fenster",
          "base": 46,
          "weights": {
            "motive.solidarity.need": 18
          },
          "once": "sam_coffee"
        },
        {
          "id": "visit",
          "room": "gallery",
          "label": "schaut sich die Rahmen an",
          "base": 38,
          "weights": {
            "tension": -10,
            "motive.recognition.need": 22
          }
        },
        {
          "id": "rest",
          "room": "cafe",
          "label": "trinkt in Ruhe einen Kaffee",
          "base": 35,
          "weights": {
            "tension": 25
          }
        }
      ],
      "topics": {
        "project": {
          "label": "Was bereitest du vor?",
          "lines": [
            "Ich repariere noch die Rückwände. Danach mache ich eine Pause.",
            "Ich möchte die Werkstatt erst fertig sortieren."
          ]
        },
        "memory": {
          "label": "Weißt du etwas über Rahmen 7?",
          "evidence": "sam_view",
          "lines": [
            "Ich habe ihn um 16:20 in die Werkstatt gebracht. Das Glas hat das Licht zurückgeworfen.",
            "Ich wollte die Reflexion prüfen. Der Rahmen steht vielleicht noch im Kasten."
          ]
        },
        "key": {
          "label": "Hast du den Schlüssel zu meiner Schublade gesehen?",
          "flags": [
            "key_received"
          ],
          "give": [
            "key"
          ],
          "requiresAbsent": [
            "drawer_open",
            "key_received"
          ],
          "lines": [
            "Ja, ich habe einen Ersatzschlüssel. Hier, bitte.",
            "Den Ersatzschlüssel habe ich eingesteckt. Du kannst ihn nehmen."
          ],
          "signal": {
            "tags": [
              "clear_information"
            ],
            "motives": {
              "autonomy": 5
            }
          }
        },
        "boundary": {
          "label": "Ich möchte erst selbst nachsehen.",
          "lines": [
            "Klar, die Werkstatt ist offen.",
            "Ich räume hier weiter auf. Sag Bescheid, falls du etwas findest."
          ],
          "signal": {
            "tags": [
              "acknowledgment"
            ],
            "motives": {
              "autonomy": 5
            }
          }
        }
      },
      "perception": {
        "observation": "Sam trug den Rahmen nach dem hellen Reflex in die Werkstatt.",
        "initial": "Vielleicht lag es an der Rückwand.",
        "uncertain": "Ich habe ihn getragen. Welche Idee hinter dem Rahmen steckt, weiß ich nicht.",
        "revised": "Der Reparaturzettel hält die Prüfung der Rückwand fest. Das erklärt den Transport.",
        "revisesOn": [
          "receipt",
          "photo"
        ]
      }
    },
    "noor": {
      "name": "Noor",
      "asset": "assets/svg/noor.svg",
      "home": "cafe",
      "positions": {
        "cafe": [
          74,
          72
        ],
        "gallery": [
          82,
          77
        ],
        "hall": [
          78,
          75
        ]
      },
      "tasks": [
        {
          "id": "music",
          "room": "cafe",
          "label": "stellt die Musik zusammen",
          "base": 55,
          "weights": {
            "motive.solidarity.need": 18
          },
          "once": "music_done"
        },
        {
          "id": "lighting",
          "room": "gallery",
          "label": "probiert die Beleuchtung aus",
          "base": 45,
          "weights": {
            "motive.importance.need": 25
          },
          "once": "lighting_ready"
        },
        {
          "id": "welcome",
          "room": "hall",
          "label": "begrüßt ankommende Gäste",
          "base": 35,
          "weights": {
            "motive.solidarity.need": 22,
            "tension": -10
          }
        },
        {
          "id": "listen",
          "room": "cafe",
          "label": "hört in ein Musikstück hinein",
          "base": 36,
          "weights": {
            "motive.autonomy.need": 20
          }
        },
        {
          "id": "glare",
          "room": "gallery",
          "label": "richtet den Lichtkegel neu aus",
          "base": 82,
          "weights": {
            "motive.importance.need": 18
          },
          "once": "lighting_corrected",
          "requiresKnowledge": [
            "photo"
          ]
        }
      ],
      "topics": {
        "project": {
          "label": "Wie läuft die Vorbereitung?",
          "lines": [
            "Ich probiere Musik und Licht aus. Manche mögen es ruhiger.",
            "Ich freue mich auf die Ausstellung. Die Beleuchtung ist noch nicht ganz fertig."
          ]
        },
        "memory": {
          "label": "Was ist bei der Lichtprobe passiert?",
          "evidence": "noor_view",
          "lines": [
            "Da war dieser helle Fleck. Ich hielt ihn erst für Absicht.",
            "Ich konnte das siebte Bild gar nicht erkennen. Vielleicht war es die Spiegelung."
          ]
        },
        "boundary": {
          "label": "Ich schaue mich noch etwas um.",
          "lines": [
            "Mach das. Die Türen sind offen.",
            "Viel Spaß beim Entdecken, ich bleibe noch hier."
          ],
          "signal": {
            "tags": [
              "acknowledgment"
            ],
            "motives": {
              "solidarity": 2
            }
          }
        }
      },
      "perception": {
        "observation": "Noor sah bei der Probe einen hellen Fleck anstelle des Bildes.",
        "initial": "Vielleicht gehörte die Lücke absichtlich zur Ausstellung.",
        "uncertain": "Ich konnte wegen der Spiegelung nichts erkennen. Mehr weiß ich noch nicht.",
        "revised": "Die Lichtprobe zeigt den Reflex. Die Lücke war nicht einfach ein leerer Platz.",
        "revisesOn": [
          "photo",
          "manifest"
        ]
      }
    }
  },
  "optics": {
    "hint": "Die alte Lichtprobe zeigt den Eintritt des Lichtstrahls am linken oberen Rand und den Austritt rechts unten. Alle sechs Glasfelder gehörten zum Lichtweg.",
    "text": "Der Lichtweg erreicht den Ausgang. Auf der Rückwand erscheint eine bisher verdeckte Beschriftung: „Das siebte Bild entsteht erst, wenn jemand davorsteht.“ Du kannst den Rahmen jetzt mitnehmen."
  },
  "hypothesis": {
    "prompt": "Welche Erklärung wird durch die Spuren gestützt? Verbinde drei unterschiedliche Belege.",
    "options": {
      "transport": "Der Rahmen wurde wegen eines Lichtproblems zur Werkstatt gebracht.",
      "lost": "Der Rahmen wurde bei den Vorbereitungen vergessen.",
      "deliberate": "Die Lücke war von Anfang an als leeres Feld vorgesehen."
    },
    "answer": "transport",
    "required": [
      "manifest",
      "receipt"
    ],
    "alternatives": [
      "photo",
      "sam_view"
    ],
    "feedback": "Die Erklärung passt noch nicht zu drei unabhängigen Belegen. Unterscheide Beobachtung, Erinnerung und Vermutung."
  },
  "endings": {
    "exhibit": {
      "label": "Ausstellung eröffnen",
      "text": "Dein Bild und der siebte Rahmen sind ausgestellt. Im Spiegel erscheint deine eigene Ansicht – und die der nächsten Person."
    },
    "observe": {
      "label": "Als Gast bleiben",
      "text": "Du bleibst bei der Ausstellung und beobachtest, wie die anderen Menschen ihre eigenen Ansichten einbringen."
    },
    "leave": {
      "label": "Das Haus verlassen",
      "text": "Du gehst, wann es für dich passt. Die Ausstellung und deine Entdeckungen bleiben im Spielstand erhalten."
    }
  },
  "peerScenes": {
    "alex:sam": {
      "lines": [
        [
          "alex",
          "Ich dachte, die letzte Arbeit wäre einfach noch nicht da."
        ],
        [
          "sam",
          "Ich habe den Rahmen nach dem Reflex zur Werkstatt gebracht."
        ]
      ],
      "evidence": "sam_view"
    },
    "alex:noor": {
      "lines": [
        [
          "alex",
          "Auf meiner Liste war noch ein Bild offen."
        ],
        [
          "noor",
          "Ich sah bei der Probe vor allem den hellen Fleck. Vielleicht war die Lücke nur ein Lichtproblem."
        ]
      ],
      "evidence": "noor_view"
    },
    "sam:noor": {
      "lines": [
        [
          "sam",
          "Ich habe Rahmen 7 wegen des Reflexes weggetragen."
        ],
        [
          "noor",
          "Das passt zu dem, was ich bei der Lichtprobe gesehen habe. Lass uns die alte Aufnahme suchen."
        ]
      ],
      "evidence": "sam_view"
    }
  }
}
DATA, true, 512, JSON_THROW_ON_ERROR);
