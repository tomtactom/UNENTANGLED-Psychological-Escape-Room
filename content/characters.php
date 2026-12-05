<?php
declare(strict_types=1);
// Authored fictional content.
return json_decode(<<<'DATA'
{
  "alex": {
    "id": "alex",
    "motives": {
      "recognition": 80,
      "importance": 50,
      "reliability": 45,
      "solidarity": 55,
      "autonomy": 65,
      "boundaries": 40
    },
    "schemas": {
      "fear_of_failure": {
        "type": "self",
        "belief": "Ich wirke inkompetent, wenn mir etwas schwerfällt.",
        "sensitivity": 72,
        "initial": 22,
        "triggers": [
          "task_remains",
          "competence_exposed"
        ],
        "buffers": [
          "recognition",
          "concrete_help"
        ]
      },
      "fear_of_abandonment": {
        "type": "relationship",
        "belief": "Andere lassen mich allein, wenn ich Schwierigkeiten habe.",
        "sensitivity": 64,
        "initial": 12,
        "triggers": [
          "request_declined",
          "support_limited"
        ],
        "buffers": [
          "acknowledgment",
          "cooperation"
        ]
      }
    },
    "initialState": {
      "tension": 25,
      "trust": 60,
      "frustration": 10
    },
    "initialActivation": {
      "recognition": 38,
      "importance": 25,
      "reliability": 20,
      "solidarity": 35,
      "autonomy": 40,
      "boundaries": 22
    },
    "initialSatisfaction": {
      "recognition": 45,
      "importance": 55,
      "reliability": 55,
      "solidarity": 50,
      "autonomy": 45,
      "boundaries": 60
    },
    "norms": {
      "competent": {
        "schema": "fear_of_failure",
        "text": "Kompetent erscheinen.",
        "rigidity": 70,
        "triggers": [
          "competence_exposed",
          "task_remains"
        ]
      }
    },
    "rules": {
      "support": {
        "schema": "fear_of_abandonment",
        "text": "Andere sind für Unterstützung verfügbar.",
        "rigidity": 72,
        "triggers": [
          "request_declined",
          "support_limited"
        ]
      }
    },
    "relationship": {
      "credit": 55
    },
    "strategies": {
      "direct_request": {
        "mode": "authentic",
        "goal": "Unterstützung offen erfragen"
      },
      "clarify": {
        "mode": "authentic",
        "goal": "Schwierigkeit transparent machen"
      },
      "negotiate": {
        "mode": "authentic",
        "goal": "Aufgaben neu aushandeln"
      },
      "indirect_appeal": {
        "mode": "compensatory",
        "goal": "Entlastung über impliziten Appell",
        "image": "Überlastet und auf Hilfe angewiesen",
        "appeal": "Übernimm die Arbeit"
      },
      "competence_image": {
        "mode": "compensatory",
        "goal": "Unangenehme Aufgabe abgeben",
        "image": "Wenig kompetent bei dieser Aufgabe",
        "appeal": "Übernimm die Aufgabe"
      },
      "accept_boundary": {
        "mode": "authentic",
        "goal": "Entscheidung des Gegenübers anerkennen"
      },
      "withdraw": {
        "mode": "authentic",
        "goal": "Interaktion beenden"
      },
      "reflect": {
        "mode": "authentic",
        "goal": "Eigenes Anliegen mit Abstand prüfen und Raum für eine Antwort lassen"
      },
      "restate": {
        "mode": "authentic",
        "goal": "Anliegen unter Anspannung direkt benennen"
      },
      "repair": {
        "mode": "authentic",
        "goal": "Wiederholung unterbrechen und einen anderen Zugang zur Klärung anbieten"
      }
    }
  },
  "sam": {
    "id": "sam",
    "motives": {
      "recognition": 45,
      "importance": 60,
      "reliability": 65,
      "solidarity": 58,
      "autonomy": 80,
      "boundaries": 74
    },
    "schemas": {
      "self": {
        "type": "self",
        "belief": "Ich verliere an Wert, wenn ich Erwartungen enttäusche.",
        "sensitivity": 68,
        "initial": 20,
        "triggers": [
          "expectation_unmet",
          "criticism"
        ],
        "buffers": [
          "recognition",
          "acknowledgment"
        ]
      },
      "relationship": {
        "type": "relationship",
        "belief": "Andere entscheiden über meinen Freiraum.",
        "sensitivity": 72,
        "initial": 18,
        "triggers": [
          "request_declined",
          "support_limited",
          "control"
        ],
        "buffers": [
          "acknowledgment",
          "cooperation",
          "clear_information"
        ]
      }
    },
    "initialState": {
      "tension": 25,
      "trust": 60,
      "frustration": 10
    },
    "initialActivation": {
      "recognition": 38,
      "importance": 25,
      "reliability": 20,
      "solidarity": 35,
      "autonomy": 40,
      "boundaries": 22
    },
    "initialSatisfaction": {
      "recognition": 45,
      "importance": 55,
      "reliability": 55,
      "solidarity": 50,
      "autonomy": 45,
      "boundaries": 60
    },
    "norms": {
      "standard": {
        "schema": "self",
        "text": "Eigene Erwartungen erfüllen.",
        "rigidity": 66,
        "triggers": [
          "expectation_unmet",
          "criticism"
        ]
      }
    },
    "rules": {
      "expectation": {
        "schema": "relationship",
        "text": "Andere reagieren entsprechend meiner Erwartungen.",
        "rigidity": 70,
        "triggers": [
          "request_declined",
          "support_limited",
          "control"
        ]
      }
    },
    "relationship": {
      "credit": 52
    },
    "strategies": {
      "direct_request": {
        "mode": "authentic",
        "goal": "Unterstützung offen erfragen"
      },
      "clarify": {
        "mode": "authentic",
        "goal": "Schwierigkeit transparent machen"
      },
      "negotiate": {
        "mode": "authentic",
        "goal": "Aufgaben neu aushandeln"
      },
      "indirect_appeal": {
        "mode": "compensatory",
        "goal": "Entlastung über impliziten Appell",
        "image": "Überlastet und auf Hilfe angewiesen",
        "appeal": "Übernimm die Arbeit"
      },
      "competence_image": {
        "mode": "compensatory",
        "goal": "Unangenehme Aufgabe abgeben",
        "image": "Wenig kompetent bei dieser Aufgabe",
        "appeal": "Übernimm die Aufgabe"
      },
      "accept_boundary": {
        "mode": "authentic",
        "goal": "Entscheidung des Gegenübers anerkennen"
      },
      "withdraw": {
        "mode": "authentic",
        "goal": "Interaktion beenden"
      },
      "reflect": {
        "mode": "authentic",
        "goal": "Eigenes Anliegen mit Abstand prüfen und Raum für eine Antwort lassen"
      },
      "restate": {
        "mode": "authentic",
        "goal": "Anliegen unter Anspannung direkt benennen"
      },
      "repair": {
        "mode": "authentic",
        "goal": "Wiederholung unterbrechen und einen anderen Zugang zur Klärung anbieten"
      }
    }
  },
  "noor": {
    "id": "noor",
    "motives": {
      "recognition": 62,
      "importance": 82,
      "reliability": 56,
      "solidarity": 78,
      "autonomy": 40,
      "boundaries": 52
    },
    "schemas": {
      "self": {
        "type": "self",
        "belief": "Ich bin wenig wichtig, wenn ich keine Unterstützung erhalte.",
        "sensitivity": 68,
        "initial": 20,
        "triggers": [
          "expectation_unmet",
          "criticism"
        ],
        "buffers": [
          "recognition",
          "acknowledgment"
        ]
      },
      "relationship": {
        "type": "relationship",
        "belief": "Andere vergessen mich, wenn ich nicht auf mich aufmerksam mache.",
        "sensitivity": 72,
        "initial": 18,
        "triggers": [
          "request_declined",
          "support_limited",
          "uncertainty"
        ],
        "buffers": [
          "acknowledgment",
          "cooperation",
          "clear_information"
        ]
      }
    },
    "initialState": {
      "tension": 25,
      "trust": 60,
      "frustration": 10
    },
    "initialActivation": {
      "recognition": 38,
      "importance": 25,
      "reliability": 20,
      "solidarity": 35,
      "autonomy": 40,
      "boundaries": 22
    },
    "initialSatisfaction": {
      "recognition": 45,
      "importance": 55,
      "reliability": 55,
      "solidarity": 50,
      "autonomy": 45,
      "boundaries": 60
    },
    "norms": {
      "standard": {
        "schema": "self",
        "text": "Eigene Erwartungen erfüllen.",
        "rigidity": 66,
        "triggers": [
          "expectation_unmet",
          "criticism"
        ]
      }
    },
    "rules": {
      "expectation": {
        "schema": "relationship",
        "text": "Andere reagieren entsprechend meiner Erwartungen.",
        "rigidity": 70,
        "triggers": [
          "request_declined",
          "support_limited",
          "uncertainty"
        ]
      }
    },
    "relationship": {
      "credit": 52
    },
    "strategies": {
      "direct_request": {
        "mode": "authentic",
        "goal": "Unterstützung offen erfragen"
      },
      "clarify": {
        "mode": "authentic",
        "goal": "Schwierigkeit transparent machen"
      },
      "negotiate": {
        "mode": "authentic",
        "goal": "Aufgaben neu aushandeln"
      },
      "indirect_appeal": {
        "mode": "compensatory",
        "goal": "Entlastung über impliziten Appell",
        "image": "Überlastet und auf Hilfe angewiesen",
        "appeal": "Übernimm die Arbeit"
      },
      "competence_image": {
        "mode": "compensatory",
        "goal": "Unangenehme Aufgabe abgeben",
        "image": "Wenig kompetent bei dieser Aufgabe",
        "appeal": "Übernimm die Aufgabe"
      },
      "accept_boundary": {
        "mode": "authentic",
        "goal": "Entscheidung des Gegenübers anerkennen"
      },
      "withdraw": {
        "mode": "authentic",
        "goal": "Interaktion beenden"
      },
      "reflect": {
        "mode": "authentic",
        "goal": "Eigenes Anliegen mit Abstand prüfen und Raum für eine Antwort lassen"
      },
      "restate": {
        "mode": "authentic",
        "goal": "Anliegen unter Anspannung direkt benennen"
      },
      "repair": {
        "mode": "authentic",
        "goal": "Wiederholung unterbrechen und einen anderen Zugang zur Klärung anbieten"
      }
    }
  }
}
DATA, true, 512, JSON_THROW_ON_ERROR);
