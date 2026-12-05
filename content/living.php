<?php
declare(strict_types=1);
// Fictional authored consequence events; private server data.
return json_decode(<<<'DATA'
{
  "house_preparations": {
    "title": "Ein Tisch am Fenster",
    "after": [],
    "delay": 1,
    "cast": [
      "sam",
      "noor"
    ],
    "linkDelta": {
      "rapport": 8,
      "coordination": 16
    },
    "variants": {
      "default": {
        "message": "Noor und Sam haben sich im Café getroffen. Sie richten gemeinsam einen freien Tisch für Gäste ein.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Ich stelle die Tasse lieber hier ans Fenster. Da ist es ruhiger."
          },
          {
            "actor": "sam",
            "text": "Gute Idee. Ich hole noch einen Stuhl. Der Platz bleibt frei, auch wenn gerade niemand kommt."
          }
        ],
        "scene": {
          "room": "cafe",
          "label": "Freier Fensterplatz",
          "text": "Ein zusätzlicher Stuhl steht neben dem Fenstertisch. Eine kleine Karte trägt die Aufschrift „Hier ist Platz“.",
          "x": 19,
          "y": 75,
          "kind": "object"
        }
      }
    }
  },
  "office_aftermath": {
    "title": "Nach dem Feierabend",
    "after": [
      "office"
    ],
    "source": "office",
    "delay": 1,
    "cast": [
      "alex",
      "noor"
    ],
    "variants": {
      "bounded": {
        "message": "Die Präsentation bleibt bei Alex. Alex hat den eigenen Abend umgeplant und die offenen Folien bearbeitet.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Ich habe die Folien nach Feierabend selbst überarbeitet."
          },
          {
            "actor": "noor",
            "text": "Ich habe dir die Grafikvorlage geschickt. Die Ausarbeitung bleibt bei dir."
          }
        ],
        "scene": {
          "room": "office",
          "label": "Abgabe aktualisiert",
          "text": "Alex' eigene Präsentation wurde ergänzt. Dein ursprünglicher Abendplan blieb bestehen.",
          "x": 53,
          "y": 31,
          "kind": "document"
        },
        "choices": {
          "note": {
            "label": "Ich notiere den tatsächlichen Arbeitsstand.",
            "reply": "Die Übergabenotiz wurde um deinen beobachteten Stand ergänzt.",
            "scene": {
              "room": "office",
              "label": "Ergänzte Notiz",
              "text": "Der tatsächliche Arbeitsstand ist in der Übergabenotiz vermerkt.",
              "x": 53,
              "y": 31,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Übergabe so stehen.",
            "reply": "Der vorhandene Stand bleibt unverändert. Alex und Noor führen ihre Arbeit weiter."
          }
        },
        "linkDelta": {
          "coordination": 12,
          "rapport": 8
        }
      },
      "helped": {
        "message": "Alex hat die besprochene kurze Unterstützung genutzt und den Rest der Folien selbst fertiggestellt.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Der Hinweis auf die Struktur hat mir geholfen. Danach ging es allein weiter."
          },
          {
            "actor": "noor",
            "text": "Ich habe die fertige Datei gesehen. Sie liegt jetzt im Ordner."
          }
        ],
        "scene": {
          "room": "office",
          "label": "Fertiggestellte Folien",
          "text": "Die Präsentation wurde von Alex fertiggestellt. Die kurze Unterstützung ist abgeschlossen.",
          "x": 53,
          "y": 31,
          "kind": "document"
        },
        "choices": {
          "note": {
            "label": "Ich notiere den tatsächlichen Arbeitsstand.",
            "reply": "Die Übergabenotiz wurde um deinen beobachteten Stand ergänzt.",
            "scene": {
              "room": "office",
              "label": "Ergänzte Notiz",
              "text": "Der tatsächliche Arbeitsstand ist in der Übergabenotiz vermerkt.",
              "x": 53,
              "y": 31,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Übergabe so stehen.",
            "reply": "Der vorhandene Stand bleibt unverändert. Alex und Noor führen ihre Arbeit weiter."
          }
        },
        "linkDelta": {
          "coordination": 15,
          "rapport": 10
        }
      },
      "negotiated": {
        "message": "Alex hat eine neue Besprechung zur Aufgabenverteilung in den Kalender eingetragen. Noch ist keine zusätzliche Arbeit vereinbart.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Ich habe einen freien Termin gefunden. Die Verteilung ist noch offen."
          },
          {
            "actor": "noor",
            "text": "Ich halte den Termin als Vorschlag fest, ohne jemanden einzutragen."
          }
        ],
        "scene": {
          "room": "office",
          "label": "Terminvorschlag",
          "text": "Ein neuer Termin ist vorgeschlagen. Eine Aufgabenänderung steht noch aus.",
          "x": 53,
          "y": 31,
          "kind": "document"
        },
        "choices": {
          "note": {
            "label": "Ich notiere den tatsächlichen Arbeitsstand.",
            "reply": "Die Übergabenotiz wurde um deinen beobachteten Stand ergänzt.",
            "scene": {
              "room": "office",
              "label": "Ergänzte Notiz",
              "text": "Der tatsächliche Arbeitsstand ist in der Übergabenotiz vermerkt.",
              "x": 53,
              "y": 31,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Übergabe so stehen.",
            "reply": "Der vorhandene Stand bleibt unverändert. Alex und Noor führen ihre Arbeit weiter."
          }
        },
        "linkDelta": {
          "coordination": 7,
          "rapport": 5
        }
      },
      "limited": {
        "message": "Alex hat den vereinbarten zusätzlichen Beitrag eingearbeitet und die restliche Arbeit übernommen.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Der vereinbarte Teil ist da. Den Rest habe ich ergänzt."
          },
          {
            "actor": "noor",
            "text": "Ich habe die beiden Beiträge im Übergabeordner getrennt vermerkt."
          }
        ],
        "scene": {
          "room": "office",
          "label": "Ergänzte Übergabe",
          "text": "Der begrenzte Beitrag und Alex' restliche Arbeit sind getrennt dokumentiert.",
          "x": 53,
          "y": 31,
          "kind": "document"
        },
        "choices": {
          "note": {
            "label": "Ich notiere den tatsächlichen Arbeitsstand.",
            "reply": "Die Übergabenotiz wurde um deinen beobachteten Stand ergänzt.",
            "scene": {
              "room": "office",
              "label": "Ergänzte Notiz",
              "text": "Der tatsächliche Arbeitsstand ist in der Übergabenotiz vermerkt.",
              "x": 53,
              "y": 31,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Übergabe so stehen.",
            "reply": "Der vorhandene Stand bleibt unverändert. Alex und Noor führen ihre Arbeit weiter."
          }
        },
        "linkDelta": {
          "coordination": 12,
          "rapport": 8
        }
      },
      "overload": {
        "message": "Die zusätzliche Arbeit hat deinen Feierabend verschoben. Alex und Noor haben die verspätete Übergabe bemerkt.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Die Arbeit ist fertig geworden, und der Abendplan hat sich verschoben."
          },
          {
            "actor": "noor",
            "text": "Ich sehe, dass die Übergabe spät war. Lass uns die Verteilung beim nächsten Mal früher klären."
          }
        ],
        "scene": {
          "room": "office",
          "label": "Späte Übergabe",
          "text": "Die zusätzliche Arbeit ist eingetragen. Der ursprünglich freie Abend ist vergangen.",
          "x": 53,
          "y": 31,
          "kind": "document"
        },
        "choices": {
          "note": {
            "label": "Ich notiere den tatsächlichen Arbeitsstand.",
            "reply": "Die Übergabenotiz wurde um deinen beobachteten Stand ergänzt.",
            "scene": {
              "room": "office",
              "label": "Ergänzte Notiz",
              "text": "Der tatsächliche Arbeitsstand ist in der Übergabenotiz vermerkt.",
              "x": 53,
              "y": 31,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Übergabe so stehen.",
            "reply": "Der vorhandene Stand bleibt unverändert. Alex und Noor führen ihre Arbeit weiter."
          }
        },
        "linkDelta": {
          "coordination": -10,
          "rapport": -5
        }
      },
      "left": {
        "message": "Die offene Präsentation blieb beim Verlassen zunächst ungeklärt. Alex hat danach selbst eine Zwischenversion gespeichert.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Ich habe erst einmal eine Zwischenversion abgelegt."
          },
          {
            "actor": "noor",
            "text": "Dann können wir morgen nachsehen, was noch offen ist."
          }
        ],
        "scene": {
          "room": "office",
          "label": "Zwischenversion",
          "text": "Der Ordner enthält eine Zwischenversion. Es wurde keine neue Aufgabe für dich eingetragen.",
          "x": 53,
          "y": 31,
          "kind": "document"
        },
        "choices": {
          "note": {
            "label": "Ich notiere den tatsächlichen Arbeitsstand.",
            "reply": "Die Übergabenotiz wurde um deinen beobachteten Stand ergänzt.",
            "scene": {
              "room": "office",
              "label": "Ergänzte Notiz",
              "text": "Der tatsächliche Arbeitsstand ist in der Übergabenotiz vermerkt.",
              "x": 53,
              "y": 31,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Übergabe so stehen.",
            "reply": "Der vorhandene Stand bleibt unverändert. Alex und Noor führen ihre Arbeit weiter."
          }
        },
        "linkDelta": {
          "coordination": 4,
          "rapport": 3
        }
      }
    }
  },
  "family_aftermath": {
    "title": "Der nächste Sonntag",
    "after": [
      "family"
    ],
    "source": "family",
    "delay": 1,
    "cast": [
      "sam"
    ],
    "variants": {
      "bounded": {
        "message": "Sam hat den Tisch für den nächsten Sonntag ohne festen Platz für dich geplant.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Ich frage beim nächsten Mal vorher. Für diesen Sonntag plane ich mit denen, die zugesagt haben."
          }
        ],
        "scene": {
          "room": "family",
          "label": "Offener Platz für Gäste",
          "text": "Der nächste Kalendertermin enthält keine Zusage von dir.",
          "x": 54,
          "y": 34,
          "kind": "schedule"
        },
        "choices": {
          "invite": {
            "label": "Ich möchte später auf eine Einladung zurückkommen.",
            "reply": "Sam lässt die Einladung offen. Es wurde keine Teilnahme eingetragen.",
            "scene": {
              "room": "family",
              "label": "Einladung offen",
              "text": "Eine neue Einladung liegt bereit, ohne dass bereits eine Zeit vereinbart wurde.",
              "x": 54,
              "y": 34,
              "kind": "schedule"
            }
          },
          "quiet": {
            "label": "Ich lasse den Kalender so.",
            "reply": "Der aktuelle Kalender bleibt unverändert."
          }
        }
      },
      "negotiated": {
        "message": "Sam hat zwei alternative Termine aufgeschrieben und eine offene Einladung formuliert.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Mittwoch oder Sonntag wären möglich. Ich habe beide Zeiten erst einmal offengelassen."
          }
        ],
        "scene": {
          "room": "family",
          "label": "Zwei Terminvorschläge",
          "text": "Zwei mögliche Zeiten stehen im Kalender; noch ist keine davon fest vereinbart.",
          "x": 54,
          "y": 34,
          "kind": "schedule"
        },
        "choices": {
          "invite": {
            "label": "Ich möchte später auf eine Einladung zurückkommen.",
            "reply": "Sam lässt die Einladung offen. Es wurde keine Teilnahme eingetragen.",
            "scene": {
              "room": "family",
              "label": "Einladung offen",
              "text": "Eine neue Einladung liegt bereit, ohne dass bereits eine Zeit vereinbart wurde.",
              "x": 54,
              "y": 34,
              "kind": "schedule"
            }
          },
          "quiet": {
            "label": "Ich lasse den Kalender so.",
            "reply": "Der aktuelle Kalender bleibt unverändert."
          }
        }
      },
      "cooperation": {
        "message": "Das gemeinsame Essen hat stattgefunden. Sam hat ein neues Foto auf die Kommode gestellt.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Das war ein schöner gemeinsamer Nachmittag. Auf dem Foto fehlt natürlich die halbe Tischdekoration."
          }
        ],
        "scene": {
          "room": "family",
          "label": "Neues Foto",
          "text": "Ein neues Foto erinnert an den gemeinsam verbrachten Sonntag.",
          "x": 54,
          "y": 34,
          "kind": "schedule"
        },
        "choices": {
          "invite": {
            "label": "Ich möchte später auf eine Einladung zurückkommen.",
            "reply": "Sam lässt die Einladung offen. Es wurde keine Teilnahme eingetragen.",
            "scene": {
              "room": "family",
              "label": "Einladung offen",
              "text": "Eine neue Einladung liegt bereit, ohne dass bereits eine Zeit vereinbart wurde.",
              "x": 54,
              "y": 34,
              "kind": "schedule"
            }
          },
          "quiet": {
            "label": "Ich lasse den Kalender so.",
            "reply": "Der aktuelle Kalender bleibt unverändert."
          }
        }
      },
      "consequence": {
        "message": "Das Essen fand zum bisherigen Termin statt. Dein anderer Sonntagsplan konnte nicht stattfinden.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Wir haben am alten Termin gegessen. Der andere Plan ist dabei ausgefallen."
          }
        ],
        "scene": {
          "room": "family",
          "label": "Alter Termin",
          "text": "Der bisherige Termin blieb im Kalender. Der andere Sonntagsplan wurde gestrichen.",
          "x": 54,
          "y": 34,
          "kind": "schedule"
        },
        "choices": {
          "invite": {
            "label": "Ich möchte später auf eine Einladung zurückkommen.",
            "reply": "Sam lässt die Einladung offen. Es wurde keine Teilnahme eingetragen.",
            "scene": {
              "room": "family",
              "label": "Einladung offen",
              "text": "Eine neue Einladung liegt bereit, ohne dass bereits eine Zeit vereinbart wurde.",
              "x": 54,
              "y": 34,
              "kind": "schedule"
            }
          },
          "quiet": {
            "label": "Ich lasse den Kalender so.",
            "reply": "Der aktuelle Kalender bleibt unverändert."
          }
        }
      },
      "left": {
        "message": "Sam hat den nächsten Termin als unverbindliche Einladung markiert.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Ich lasse deine Teilnahme offen. Wer Zeit hat, kommt dazu."
          }
        ],
        "scene": {
          "room": "family",
          "label": "Offene Einladung",
          "text": "Der Kalender enthält einen Termin ohne persönliche Zusage.",
          "x": 54,
          "y": 34,
          "kind": "schedule"
        },
        "choices": {
          "invite": {
            "label": "Ich möchte später auf eine Einladung zurückkommen.",
            "reply": "Sam lässt die Einladung offen. Es wurde keine Teilnahme eingetragen.",
            "scene": {
              "room": "family",
              "label": "Einladung offen",
              "text": "Eine neue Einladung liegt bereit, ohne dass bereits eine Zeit vereinbart wurde.",
              "x": 54,
              "y": 34,
              "kind": "schedule"
            }
          },
          "quiet": {
            "label": "Ich lasse den Kalender so.",
            "reply": "Der aktuelle Kalender bleibt unverändert."
          }
        }
      }
    }
  },
  "cafe_aftermath": {
    "title": "Der Aufbau",
    "after": [
      "cafe"
    ],
    "source": "cafe",
    "delay": 1,
    "cast": [
      "noor",
      "sam"
    ],
    "variants": {
      "bounded": {
        "message": "Noor hat andere Unterstützung organisiert. Dein Samstag blieb frei.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Ich habe die Tische mit zwei anderen Leuten aufgebaut."
          },
          {
            "actor": "sam",
            "text": "Ich habe die Tischschilder übernommen. Wir waren rechtzeitig fertig."
          }
        ],
        "scene": {
          "room": "cafe",
          "label": "Neuer Aufbauplan",
          "text": "Die Aufbauaufgaben sind ohne deinen Beitrag verteilt.",
          "x": 47,
          "y": 35,
          "kind": "schedule"
        },
        "choices": {
          "record": {
            "label": "Ich möchte meinen Beitrag bzw. die offene Planung im Protokoll festhalten.",
            "reply": "Noor hat die Notiz ergänzt. Es wurde keine zusätzliche Aufgabe vereinbart.",
            "scene": {
              "room": "cafe",
              "label": "Ergänztes Aufbauprotokoll",
              "text": "Die bisherige Aufgabenverteilung wurde dokumentiert. Weitere Hilfe bleibt offen.",
              "x": 47,
              "y": 35,
              "kind": "schedule"
            }
          },
          "quiet": {
            "label": "Ich lasse die Organisation bei der Gruppe.",
            "reply": "Die Gruppe setzt die eigene Planung fort."
          }
        },
        "linkDelta": {
          "coordination": 10,
          "rapport": 8
        }
      },
      "negotiated": {
        "message": "Der Aufbau fand mit dem vereinbarten zweistündigen Beitrag statt. Noor hat den Rest verteilt.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Die zwei Stunden haben für die Tische gereicht."
          },
          {
            "actor": "sam",
            "text": "Ich habe danach die Dekoration übernommen."
          }
        ],
        "scene": {
          "room": "cafe",
          "label": "Aufbauprotokoll",
          "text": "Dein zeitlich begrenzter Beitrag ist separat vermerkt; weitere Aufgaben wurden verteilt.",
          "x": 47,
          "y": 35,
          "kind": "schedule"
        },
        "choices": {
          "record": {
            "label": "Ich möchte meinen Beitrag bzw. die offene Planung im Protokoll festhalten.",
            "reply": "Noor hat die Notiz ergänzt. Es wurde keine zusätzliche Aufgabe vereinbart.",
            "scene": {
              "room": "cafe",
              "label": "Ergänztes Aufbauprotokoll",
              "text": "Die bisherige Aufgabenverteilung wurde dokumentiert. Weitere Hilfe bleibt offen.",
              "x": 47,
              "y": 35,
              "kind": "schedule"
            }
          },
          "quiet": {
            "label": "Ich lasse die Organisation bei der Gruppe.",
            "reply": "Die Gruppe setzt die eigene Planung fort."
          }
        },
        "linkDelta": {
          "coordination": 10,
          "rapport": 9
        }
      },
      "cooperation": {
        "message": "Noor und die Gruppe haben den Aufbau gemeinsam beendet.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Es war gut, dass wir die Aufgaben einzeln verteilt haben."
          },
          {
            "actor": "sam",
            "text": "Der letzte Karton ist auch schon weg."
          }
        ],
        "scene": {
          "room": "cafe",
          "label": "Abgeschlossener Aufbau",
          "text": "Der gemeinsame Aufbau ist beendet. Die vereinbarten Beiträge sind sichtbar.",
          "x": 47,
          "y": 35,
          "kind": "schedule"
        },
        "choices": {
          "record": {
            "label": "Ich möchte meinen Beitrag bzw. die offene Planung im Protokoll festhalten.",
            "reply": "Noor hat die Notiz ergänzt. Es wurde keine zusätzliche Aufgabe vereinbart.",
            "scene": {
              "room": "cafe",
              "label": "Ergänztes Aufbauprotokoll",
              "text": "Die bisherige Aufgabenverteilung wurde dokumentiert. Weitere Hilfe bleibt offen.",
              "x": 47,
              "y": 35,
              "kind": "schedule"
            }
          },
          "quiet": {
            "label": "Ich lasse die Organisation bei der Gruppe.",
            "reply": "Die Gruppe setzt die eigene Planung fort."
          }
        },
        "linkDelta": {
          "coordination": 13,
          "rapport": 12
        }
      },
      "consequence": {
        "message": "Du warst beim ganzen Aufbau. Deine ursprünglichen Samstagspläne wurden verschoben.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Wir waren erst am Nachmittag fertig. Der ganze Tag ist dafür draufgegangen."
          },
          {
            "actor": "sam",
            "text": "Beim nächsten Aufbau würde ich die Schichten vorher aufteilen."
          }
        ],
        "scene": {
          "room": "cafe",
          "label": "Ganztägiger Aufbau",
          "text": "Der Aufbau wurde erledigt. Deine anderen Pläne fielen in diesen Zeitraum.",
          "x": 47,
          "y": 35,
          "kind": "schedule"
        },
        "choices": {
          "record": {
            "label": "Ich möchte meinen Beitrag bzw. die offene Planung im Protokoll festhalten.",
            "reply": "Noor hat die Notiz ergänzt. Es wurde keine zusätzliche Aufgabe vereinbart.",
            "scene": {
              "room": "cafe",
              "label": "Ergänztes Aufbauprotokoll",
              "text": "Die bisherige Aufgabenverteilung wurde dokumentiert. Weitere Hilfe bleibt offen.",
              "x": 47,
              "y": 35,
              "kind": "schedule"
            }
          },
          "quiet": {
            "label": "Ich lasse die Organisation bei der Gruppe.",
            "reply": "Die Gruppe setzt die eigene Planung fort."
          }
        },
        "linkDelta": {
          "coordination": -4,
          "rapport": -3
        }
      },
      "left": {
        "message": "Noor hat den offenen Aufbauplan anschließend mit Sam besprochen.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Die Hilfe war noch nicht vereinbart. Ich habe erst einmal die freien Aufgaben aufgeschrieben."
          },
          {
            "actor": "sam",
            "text": "Ich frage in der Gruppe, wer Zeit hat."
          }
        ],
        "scene": {
          "room": "cafe",
          "label": "Offene Aufgabenliste",
          "text": "Die Aufgaben werden neu verteilt; für dich ist kein Beitrag eingetragen.",
          "x": 47,
          "y": 35,
          "kind": "schedule"
        },
        "choices": {
          "record": {
            "label": "Ich möchte meinen Beitrag bzw. die offene Planung im Protokoll festhalten.",
            "reply": "Noor hat die Notiz ergänzt. Es wurde keine zusätzliche Aufgabe vereinbart.",
            "scene": {
              "room": "cafe",
              "label": "Ergänztes Aufbauprotokoll",
              "text": "Die bisherige Aufgabenverteilung wurde dokumentiert. Weitere Hilfe bleibt offen.",
              "x": 47,
              "y": 35,
              "kind": "schedule"
            }
          },
          "quiet": {
            "label": "Ich lasse die Organisation bei der Gruppe.",
            "reply": "Die Gruppe setzt die eigene Planung fort."
          }
        },
        "linkDelta": {
          "coordination": 6,
          "rapport": 5
        }
      }
    }
  },
  "apartment_aftermath": {
    "title": "Ein Abend später",
    "after": [
      "apartment"
    ],
    "source": "apartment",
    "delay": 1,
    "cast": [
      "sam"
    ],
    "variants": {
      "bounded": {
        "message": "Der Abend blieb für dich frei. Sam hat sich eine eigene Beschäftigung gesucht.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Ich habe den Film allein angefangen. Dein Buch liegt noch da."
          }
        ],
        "scene": {
          "room": "apartment",
          "label": "Leseplatz",
          "text": "Das Buch liegt neben einer Lampe. Der Abend für dich blieb frei.",
          "x": 31,
          "y": 37,
          "kind": "object"
        },
        "choices": {
          "plan": {
            "label": "Ich möchte meine nächste Zeit offenlassen.",
            "reply": "Sam notiert, dass noch keine neue Verabredung besteht.",
            "scene": {
              "room": "apartment",
              "label": "Offene Abendplanung",
              "text": "Der nächste gemeinsame Abend ist weiterhin nicht vereinbart.",
              "x": 31,
              "y": 37,
              "kind": "object"
            }
          },
          "quiet": {
            "label": "Ich lasse die Erinnerung an den Abend stehen.",
            "reply": "Die Dinge bleiben an ihrem Platz."
          }
        }
      },
      "negotiated": {
        "message": "Sam hat einen Vorschlag für einen anderen Abend hinterlassen.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Ich habe einen anderen Abend vorgeschlagen. Wir können später darüber reden."
          }
        ],
        "scene": {
          "room": "apartment",
          "label": "Neue Nachricht",
          "text": "Auf dem Tisch liegt ein neuer Vorschlag, ohne festgelegte Zusage.",
          "x": 31,
          "y": 37,
          "kind": "object"
        },
        "choices": {
          "plan": {
            "label": "Ich möchte meine nächste Zeit offenlassen.",
            "reply": "Sam notiert, dass noch keine neue Verabredung besteht.",
            "scene": {
              "room": "apartment",
              "label": "Offene Abendplanung",
              "text": "Der nächste gemeinsame Abend ist weiterhin nicht vereinbart.",
              "x": 31,
              "y": 37,
              "kind": "object"
            }
          },
          "quiet": {
            "label": "Ich lasse die Erinnerung an den Abend stehen.",
            "reply": "Die Dinge bleiben an ihrem Platz."
          }
        }
      },
      "cooperation": {
        "message": "Ihr habt gemeinsame Zeit verbracht. Sam hat die Filmkarte aufgehoben.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Ich habe die Karte aufgehoben. Den Film hätte ich übrigens auch allein weitergeschaut."
          }
        ],
        "scene": {
          "room": "apartment",
          "label": "Filmkarte",
          "text": "Eine Karte erinnert an die gemeinsam verbrachte Zeit.",
          "x": 31,
          "y": 37,
          "kind": "object"
        },
        "choices": {
          "plan": {
            "label": "Ich möchte meine nächste Zeit offenlassen.",
            "reply": "Sam notiert, dass noch keine neue Verabredung besteht.",
            "scene": {
              "room": "apartment",
              "label": "Offene Abendplanung",
              "text": "Der nächste gemeinsame Abend ist weiterhin nicht vereinbart.",
              "x": 31,
              "y": 37,
              "kind": "object"
            }
          },
          "quiet": {
            "label": "Ich lasse die Erinnerung an den Abend stehen.",
            "reply": "Die Dinge bleiben an ihrem Platz."
          }
        }
      },
      "consequence": {
        "message": "Der gemeinsame Abend wurde länger. Das Buch blieb geschlossen.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Wir haben länger zusammengesessen. Du bist mit dem Lesen nicht mehr angefangen."
          }
        ],
        "scene": {
          "room": "apartment",
          "label": "Ungeöffnetes Buch",
          "text": "Das Buch liegt geschlossen da; dein ursprünglicher Ruheplan wurde verschoben.",
          "x": 31,
          "y": 37,
          "kind": "object"
        },
        "choices": {
          "plan": {
            "label": "Ich möchte meine nächste Zeit offenlassen.",
            "reply": "Sam notiert, dass noch keine neue Verabredung besteht.",
            "scene": {
              "room": "apartment",
              "label": "Offene Abendplanung",
              "text": "Der nächste gemeinsame Abend ist weiterhin nicht vereinbart.",
              "x": 31,
              "y": 37,
              "kind": "object"
            }
          },
          "quiet": {
            "label": "Ich lasse die Erinnerung an den Abend stehen.",
            "reply": "Die Dinge bleiben an ihrem Platz."
          }
        }
      },
      "left": {
        "message": "Die missverständliche Nachricht blieb zunächst ungeklärt. Sam hat danach einen eigenen Abendplan gemacht.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Ich mache heute mein eigenes Ding. Über die Nachricht können wir ein anderes Mal sprechen."
          }
        ],
        "scene": {
          "room": "apartment",
          "label": "Eigener Abendplan",
          "text": "Zwei getrennte Abendpläne liegen vor. Eine gemeinsame Zusage ist nicht dokumentiert.",
          "x": 31,
          "y": 37,
          "kind": "object"
        },
        "choices": {
          "plan": {
            "label": "Ich möchte meine nächste Zeit offenlassen.",
            "reply": "Sam notiert, dass noch keine neue Verabredung besteht.",
            "scene": {
              "room": "apartment",
              "label": "Offene Abendplanung",
              "text": "Der nächste gemeinsame Abend ist weiterhin nicht vereinbart.",
              "x": 31,
              "y": 37,
              "kind": "object"
            }
          },
          "quiet": {
            "label": "Ich lasse die Erinnerung an den Abend stehen.",
            "reply": "Die Dinge bleiben an ihrem Platz."
          }
        }
      }
    }
  },
  "university_aftermath": {
    "title": "Die aktualisierte Präsentation",
    "after": [
      "university"
    ],
    "source": "university",
    "delay": 1,
    "cast": [
      "alex",
      "sam"
    ],
    "variants": {
      "bounded": {
        "message": "Dein eigener Beitrag wurde separat dokumentiert. Alex hat die Ergänzung gesehen.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Ich habe deine Aufstellung gesehen. Die Beiträge sind jetzt nachvollziehbar."
          },
          {
            "actor": "sam",
            "text": "Gut, dann können beide Dokumente im Ordner bleiben."
          }
        ],
        "scene": {
          "room": "university",
          "label": "Ergänzung zum Projekt",
          "text": "Die eigenständige Beitragsübersicht liegt beim Foliensatz.",
          "x": 55,
          "y": 33,
          "kind": "document"
        },
        "choices": {
          "append": {
            "label": "Ich möchte eine eigene Anmerkung zur Dokumentation hinterlassen.",
            "reply": "Deine Anmerkung wurde als eigener Vermerk gespeichert; der bestehende Foliensatz bleibt erhalten.",
            "scene": {
              "room": "university",
              "label": "Eigener Vermerk",
              "text": "Eine eigenständige Anmerkung ergänzt die Beitragsdokumentation.",
              "x": 55,
              "y": 33,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Unterlagen unverändert.",
            "reply": "Die vorhandenen Unterlagen bleiben verfügbar."
          }
        },
        "linkDelta": {
          "coordination": 9,
          "rapport": 9
        }
      },
      "negotiated": {
        "message": "Die gemeinsame Ergänzung wurde vorbereitet. Beide Beiträge stehen auf einer neuen Folie.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Wir haben die Recherche und Auswertung getrennt aufgeführt."
          },
          {
            "actor": "sam",
            "text": "Ich habe die neue Folie in die Vorlage übernommen."
          }
        ],
        "scene": {
          "room": "university",
          "label": "Neue Beitragsfolie",
          "text": "Recherche und Auswertung werden getrennt und mit den jeweiligen Namen genannt.",
          "x": 55,
          "y": 33,
          "kind": "document"
        },
        "choices": {
          "append": {
            "label": "Ich möchte eine eigene Anmerkung zur Dokumentation hinterlassen.",
            "reply": "Deine Anmerkung wurde als eigener Vermerk gespeichert; der bestehende Foliensatz bleibt erhalten.",
            "scene": {
              "room": "university",
              "label": "Eigener Vermerk",
              "text": "Eine eigenständige Anmerkung ergänzt die Beitragsdokumentation.",
              "x": 55,
              "y": 33,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Unterlagen unverändert.",
            "reply": "Die vorhandenen Unterlagen bleiben verfügbar."
          }
        },
        "linkDelta": {
          "coordination": 14,
          "rapport": 12
        }
      },
      "cooperation": {
        "message": "Die gemeinsame Überarbeitung wurde gespeichert. Alex und Sam haben die Datei für das Seminar vorbereitet.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Die neue Version enthält beide Beiträge."
          },
          {
            "actor": "sam",
            "text": "Ich habe sie für die nächste Besprechung abgelegt."
          }
        ],
        "scene": {
          "room": "university",
          "label": "Überarbeitete Datei",
          "text": "Die Präsentation enthält eine überarbeitete Beitragsdarstellung.",
          "x": 55,
          "y": 33,
          "kind": "document"
        },
        "choices": {
          "append": {
            "label": "Ich möchte eine eigene Anmerkung zur Dokumentation hinterlassen.",
            "reply": "Deine Anmerkung wurde als eigener Vermerk gespeichert; der bestehende Foliensatz bleibt erhalten.",
            "scene": {
              "room": "university",
              "label": "Eigener Vermerk",
              "text": "Eine eigenständige Anmerkung ergänzt die Beitragsdokumentation.",
              "x": 55,
              "y": 33,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Unterlagen unverändert.",
            "reply": "Die vorhandenen Unterlagen bleiben verfügbar."
          }
        },
        "linkDelta": {
          "coordination": 12,
          "rapport": 10
        }
      },
      "consequence": {
        "message": "Die ursprüngliche Darstellung blieb vorerst unverändert. Die Dokumentation der Beiträge liegt weiterhin daneben.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Ich habe die Folie noch nicht verändert."
          },
          {
            "actor": "sam",
            "text": "Die Versionsliste ist trotzdem im Ordner. Wir können später darauf zurückkommen."
          }
        ],
        "scene": {
          "room": "university",
          "label": "Unveränderte Folie",
          "text": "Die ursprüngliche Darstellung blieb bestehen; die Beitragsbelege sind weiterhin vorhanden.",
          "x": 55,
          "y": 33,
          "kind": "document"
        },
        "choices": {
          "append": {
            "label": "Ich möchte eine eigene Anmerkung zur Dokumentation hinterlassen.",
            "reply": "Deine Anmerkung wurde als eigener Vermerk gespeichert; der bestehende Foliensatz bleibt erhalten.",
            "scene": {
              "room": "university",
              "label": "Eigener Vermerk",
              "text": "Eine eigenständige Anmerkung ergänzt die Beitragsdokumentation.",
              "x": 55,
              "y": 33,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Unterlagen unverändert.",
            "reply": "Die vorhandenen Unterlagen bleiben verfügbar."
          }
        },
        "linkDelta": {
          "coordination": -3,
          "rapport": -2
        }
      },
      "left": {
        "message": "Die Frage nach den Beiträgen blieb offen. Alex hat die Ausgangsversion und den Versionsverlauf archiviert.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Ich habe die Datei noch nicht geändert."
          },
          {
            "actor": "sam",
            "text": "Ich lege den Verlauf daneben, damit nichts verloren geht."
          }
        ],
        "scene": {
          "room": "university",
          "label": "Archivierte Version",
          "text": "Originalfolie und Versionsverlauf liegen nebeneinander.",
          "x": 55,
          "y": 33,
          "kind": "document"
        },
        "choices": {
          "append": {
            "label": "Ich möchte eine eigene Anmerkung zur Dokumentation hinterlassen.",
            "reply": "Deine Anmerkung wurde als eigener Vermerk gespeichert; der bestehende Foliensatz bleibt erhalten.",
            "scene": {
              "room": "university",
              "label": "Eigener Vermerk",
              "text": "Eine eigenständige Anmerkung ergänzt die Beitragsdokumentation.",
              "x": 55,
              "y": 33,
              "kind": "document"
            }
          },
          "quiet": {
            "label": "Ich lasse die Unterlagen unverändert.",
            "reply": "Die vorhandenen Unterlagen bleiben verfügbar."
          }
        },
        "linkDelta": {
          "coordination": 5,
          "rapport": 5
        }
      }
    }
  },
  "party_aftermath": {
    "title": "Nach der Musik",
    "after": [
      "party"
    ],
    "source": "party",
    "delay": 1,
    "cast": [
      "noor"
    ],
    "variants": {
      "bounded": {
        "message": "Noor hat später mit anderen Gästen gesprochen. Im Ruhebereich steht ein Glas Wasser bereit.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Ich habe noch mit anderen Leuten geredet. Der ruhige Platz ist weiterhin da."
          }
        ],
        "scene": {
          "room": "party",
          "label": "Ruhiger Platz",
          "text": "Ein Glas Wasser steht neben dem ruhigen Sitzplatz.",
          "x": 46,
          "y": 34,
          "kind": "object"
        },
        "choices": {
          "memory": {
            "label": "Ich möchte die Begegnung als offene Erinnerung festhalten.",
            "reply": "Noor lässt die Erinnerung stehen; eine neue Verabredung entsteht daraus nicht.",
            "scene": {
              "room": "party",
              "label": "Erinnerungsnotiz",
              "text": "Eine kurze Erinnerung an die Party liegt im Raum.",
              "x": 46,
              "y": 34,
              "kind": "object"
            }
          },
          "quiet": {
            "label": "Ich lasse den Abend ausklingen.",
            "reply": "Der Abend bleibt abgeschlossen."
          }
        }
      },
      "negotiated": {
        "message": "Das kurze Gespräch endete im vereinbarten Rahmen. Noor hat sich anschließend wieder der Gruppe angeschlossen.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Das kurze Gespräch war schön. Danach bin ich zu den anderen gegangen."
          }
        ],
        "scene": {
          "room": "party",
          "label": "Freier Sitzplatz",
          "text": "Der Platz ist wieder frei. Es gibt keine weitere Verabredung.",
          "x": 46,
          "y": 34,
          "kind": "object"
        },
        "choices": {
          "memory": {
            "label": "Ich möchte die Begegnung als offene Erinnerung festhalten.",
            "reply": "Noor lässt die Erinnerung stehen; eine neue Verabredung entsteht daraus nicht.",
            "scene": {
              "room": "party",
              "label": "Erinnerungsnotiz",
              "text": "Eine kurze Erinnerung an die Party liegt im Raum.",
              "x": 46,
              "y": 34,
              "kind": "object"
            }
          },
          "quiet": {
            "label": "Ich lasse den Abend ausklingen.",
            "reply": "Der Abend bleibt abgeschlossen."
          }
        }
      },
      "cooperation": {
        "message": "Ihr habt weitere Zeit auf der Party verbracht. Noor hat ein Musikstück auf einem Zettel notiert.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Das Lied von vorhin habe ich mir aufgeschrieben."
          }
        ],
        "scene": {
          "room": "party",
          "label": "Musiknotiz",
          "text": "Ein kleiner Zettel erinnert an ein gemeinsam gehörtes Musikstück.",
          "x": 46,
          "y": 34,
          "kind": "object"
        },
        "choices": {
          "memory": {
            "label": "Ich möchte die Begegnung als offene Erinnerung festhalten.",
            "reply": "Noor lässt die Erinnerung stehen; eine neue Verabredung entsteht daraus nicht.",
            "scene": {
              "room": "party",
              "label": "Erinnerungsnotiz",
              "text": "Eine kurze Erinnerung an die Party liegt im Raum.",
              "x": 46,
              "y": 34,
              "kind": "object"
            }
          },
          "quiet": {
            "label": "Ich lasse den Abend ausklingen.",
            "reply": "Der Abend bleibt abgeschlossen."
          }
        }
      },
      "consequence": {
        "message": "Du bist länger geblieben und hast deine Pause verschoben. Später wurde die Musik leiser.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Wir haben länger geredet. Danach war es auf der Party ruhiger."
          }
        ],
        "scene": {
          "room": "party",
          "label": "Spätere Ruhe",
          "text": "Der ruhige Sitzplatz steht weiterhin zur Verfügung; die ursprünglich geplante Pause lag später.",
          "x": 46,
          "y": 34,
          "kind": "object"
        },
        "choices": {
          "memory": {
            "label": "Ich möchte die Begegnung als offene Erinnerung festhalten.",
            "reply": "Noor lässt die Erinnerung stehen; eine neue Verabredung entsteht daraus nicht.",
            "scene": {
              "room": "party",
              "label": "Erinnerungsnotiz",
              "text": "Eine kurze Erinnerung an die Party liegt im Raum.",
              "x": 46,
              "y": 34,
              "kind": "object"
            }
          },
          "quiet": {
            "label": "Ich lasse den Abend ausklingen.",
            "reply": "Der Abend bleibt abgeschlossen."
          }
        }
      },
      "left": {
        "message": "Die Begegnung endete offen. Noor hat sich anschließend den anderen Gästen zugewandt.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Ich habe später noch mit den anderen gesprochen. Die Party lief weiter."
          }
        ],
        "scene": {
          "room": "party",
          "label": "Offener Raum",
          "text": "Die Party ist weitergegangen. Eine weitere Unterhaltung wurde nicht vereinbart.",
          "x": 46,
          "y": 34,
          "kind": "object"
        },
        "choices": {
          "memory": {
            "label": "Ich möchte die Begegnung als offene Erinnerung festhalten.",
            "reply": "Noor lässt die Erinnerung stehen; eine neue Verabredung entsteht daraus nicht.",
            "scene": {
              "room": "party",
              "label": "Erinnerungsnotiz",
              "text": "Eine kurze Erinnerung an die Party liegt im Raum.",
              "x": 46,
              "y": 34,
              "kind": "object"
            }
          },
          "quiet": {
            "label": "Ich lasse den Abend ausklingen.",
            "reply": "Der Abend bleibt abgeschlossen."
          }
        }
      }
    }
  },
  "project_exchange": {
    "title": "Alex und Noor organisieren Material",
    "after": [
      "office",
      "cafe"
    ],
    "delay": 2,
    "cast": [
      "alex",
      "noor"
    ],
    "linkThreshold": 60,
    "variants": {
      "default": {
        "message": "Alex und Noor legen die Materialien getrennt ab. Über gemeinsame Aufgaben besteht noch keine feste Absprache.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Ich lege meine Unterlagen ins linke Fach."
          },
          {
            "actor": "noor",
            "text": "Ich behalte meine Liste separat. Wir können später vergleichen."
          }
        ],
        "scene": {
          "room": "university",
          "label": "Zwei Ablagefächer",
          "text": "Projektmaterial und Veranstaltungslisten sind getrennt abgelegt. Die Zuständigkeiten bleiben sichtbar.",
          "x": 22,
          "y": 26,
          "kind": "document"
        },
        "linkDelta": {
          "coordination": 6,
          "rapport": 3
        }
      },
      "linked": {
        "message": "Alex und Noor haben eine gemeinsame Materialliste abgestimmt und jeweils eigene Zuständigkeiten eingetragen.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Ich bringe die Moderationskarten mit."
          },
          {
            "actor": "alex",
            "text": "Ich nehme die Ausdrucke. Dann haben wir beides."
          }
        ],
        "scene": {
          "room": "university",
          "label": "Gemeinsame Materialliste",
          "text": "Zwei Namen stehen mit getrennten Aufgaben auf einer gemeinsam abgestimmten Materialliste.",
          "x": 22,
          "y": 26,
          "kind": "document"
        },
        "linkDelta": {
          "coordination": 10,
          "rapport": 8
        }
      }
    }
  },
  "quiet_corner": {
    "title": "Eine ruhigere Ecke",
    "after": [
      "family",
      "apartment"
    ],
    "delay": 2,
    "cast": [
      "sam",
      "noor"
    ],
    "linkThreshold": 65,
    "variants": {
      "default": {
        "message": "Sam und Noor haben unterschiedliche Ideen für die Sitzordnung. Sie stellen die Stühle getrennt auf.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Ich möchte die Stühle näher an die Gruppe rücken."
          },
          {
            "actor": "noor",
            "text": "Ich stelle noch einen etwas weiter weg. Dann gibt es verschiedene Plätze."
          }
        ],
        "scene": {
          "room": "party",
          "label": "Zwei Sitzbereiche",
          "text": "Neben der Gruppe gibt es einen einzelnen Stuhl am Rand. Die Sitzordnung ist offen.",
          "x": 46,
          "y": 75,
          "kind": "object"
        },
        "linkDelta": {
          "coordination": 4,
          "rapport": 2
        }
      },
      "linked": {
        "message": "Sam und Noor richten gemeinsam einen ruhigen Bereich ein. Die Idee entstand bei ihrem früheren Treffen im Café.",
        "dialogue": [
          {
            "actor": "noor",
            "text": "Der freie Platz im Café war eine gute Idee."
          },
          {
            "actor": "sam",
            "text": "Dann stellen wir hier zwei Stühle hin. Wer Ruhe möchte, kann sich dazusetzen."
          }
        ],
        "scene": {
          "room": "party",
          "label": "Ruhebereich erweitert",
          "text": "Zwei Stühle und ein kleines Schild markieren einen zusätzlich eingerichteten Ruhebereich.",
          "x": 46,
          "y": 75,
          "kind": "object"
        },
        "linkDelta": {
          "coordination": 10,
          "rapport": 7
        }
      }
    }
  },
  "shared_album": {
    "title": "Ein Foto für das Haus",
    "after": [
      "university",
      "party"
    ],
    "delay": 2,
    "cast": [
      "alex",
      "sam"
    ],
    "linkThreshold": 60,
    "variants": {
      "default": {
        "message": "Alex und Sam sammeln Erinnerungen an die Woche. Beide bringen eigene Bilder mit.",
        "dialogue": [
          {
            "actor": "alex",
            "text": "Ich habe ein Foto vom Seminarraum."
          },
          {
            "actor": "sam",
            "text": "Ich lege das Foto vom Sonntag daneben. Die Geschichten können getrennt bleiben."
          }
        ],
        "scene": {
          "room": "family",
          "label": "Zwei Erinnerungen",
          "text": "Zwei Fotos stehen nebeneinander: ein Seminarraum und ein gedeckter Tisch.",
          "x": 27,
          "y": 35,
          "kind": "object"
        },
        "linkDelta": {
          "coordination": 5,
          "rapport": 4
        }
      },
      "linked": {
        "message": "Alex und Sam haben die Fotos gemeinsam sortiert und ein kleines Album für die Woche zusammengestellt.",
        "dialogue": [
          {
            "actor": "sam",
            "text": "Die Bilder erzählen verschiedene Geschichten."
          },
          {
            "actor": "alex",
            "text": "Ich klebe sie nebeneinander. Jedes Bild bekommt seinen eigenen Text."
          }
        ],
        "scene": {
          "room": "family",
          "label": "Gemeinsames Album",
          "text": "Ein kleines Album mit eigenständigen Bildunterschriften liegt auf der Kommode.",
          "x": 27,
          "y": 35,
          "kind": "object"
        },
        "linkDelta": {
          "coordination": 8,
          "rapport": 8
        }
      }
    }
  }
}
DATA, true, 512, JSON_THROW_ON_ERROR);
