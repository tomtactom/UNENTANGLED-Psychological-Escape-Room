# Version 0.2 – Abnahmecheck

## Automatisiert
- PHP-Syntax, tests/smoke.php, öffentliche API, CSRF, Revisionen und private Pfade.
- Frontend-Modulsyntax und Chromium-Browsertest (Playwright ausschließlich in der CI-Testumgebung, nicht im Hosting).
- Desktop/Mobil: Fundstücke, Posen, Ausgänge, Einstellungen, Überlauf, Konsolenfehler und Dialogfokus.
- SVG-Dateien wohlgeformt; vorhandene Dialogzustände und Endings erhalten.

## Manuelle Browser-Abnahme (vor öffentlichem Deployment)
1. Start, vier Hotspots (Computer, Kalender, Ordner, Pinnwand), Fundstückdialoge, erneut öffnen.
2. Projektplan + Ordner verbinden: zusätzliche Dialogoption erscheint. Alle sechs Ausgänge auf unterschiedlichen Wegen erreichen.
3. Pose und Raumklima bei Ablehnung und Rückfragen beobachten. Kein Hinweis verrät automatisch eine Manipulation.
4. Ton nach Erstaufruf aus. Einschalten, Raumklang und verschiedene Effekte hören; Lautstärke auf 0, ausschalten, Hintergrundtab prüfen. Kein Ton nach Reload bis zur expliziten Aktivierung.
5. Tab-Navigation, Escape zum Schließen von Dialogen, Fokus nach Dialogen, Zoom, schmaler Bildschirm, Touch und reduzierte Bewegung prüfen.
6. Markierungen ausblenden: Objektliste weiter bedienbar. Einstellungen nach Reload erhalten.
7. Zwei Tabs: veraltete Aktion liefert aktualisierten Zustand; erneutes Laden bei Netzfehler.
8. Plesk: .htaccess und nginx-Sperren, HTTPS, PHP-Session-Cookie, CSP, keine privaten Inhalte per HTTP.
9. Spieltests mit Nutzenden: Verständlichkeit der Interaktion, Atmosphäre, Lesbarkeit und wahrgenommene Handlungsfreiheit. Ergebnisse separat dokumentieren.
