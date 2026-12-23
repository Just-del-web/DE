CHARITE KRANKENHAUS – HOSPITAL-MANAGEMENT-SYSTEM
================================================

TECHNOLOGIE
- PHP 8.1 oder neuer
- MySQL 8.0 / MariaDB 10.5+
- Apache (XAMPP geeignet)
- PDO MySQL-Erweiterung

INSTALLATION MIT XAMPP (WINDOWS)
1. Installieren/öffnen Sie XAMPP und starten Sie Apache und MySQL.
2. Entpacken Sie den Ordner charite_hospital_management nach:
   C:\xampp\htdocs\charite
3. Öffnen Sie phpMyAdmin: http://localhost/phpmyadmin
4. Importieren Sie database/schema.sql.
5. Öffnen Sie config/config.php und prüfen Sie DB_HOST, DB_NAME, DB_USER und DB_PASS.
   Standard für eine lokale XAMPP-Installation ist oft root ohne Passwort.
6. Öffnen Sie einmal http://localhost/charite/setup_demo.php
7. LÖSCHEN Sie danach setup_demo.php aus dem Projektordner.
8. Öffnen Sie http://localhost/charite/

DEMO-ZUGÄNGE
Administrator: admin@charite-demo.local
Arzt:         arzt@charite-demo.local
Passwort für beide: ChangeMe123!

Ändern Sie beide Passwörter unmittelbar nach dem ersten Login. Diese Konten sind nur für lokale Tests.

FUNKTIONEN
- Deutsche öffentliche Krankenhaus-Website
- Patientenregistrierung und Anmeldung
- Patientenportal mit eigenen Terminanfragen
- Terminwunsch nach Fachbereich und Datum
- Administrator-Dashboard mit Kennzahlen
- Terminstatus: ausstehend, bestätigt, abgeschlossen, storniert
- Arzt-Zuweisung und Ärzte-Dashboard
- Passwort-Hashing, PDO Prepared Statements, CSRF-Prüfung, rollenbasierte Zugriffskontrolle

WICHTIGE GRENZEN / PRODUKTIONSREIFE
Dies ist ein funktionsfähiges Lern- und Prototypsystem, aber noch KEIN für echte Patientendaten freigegebenes Krankenhausinformationssystem.
- Keine echten Diagnosen, Befunde, Medikamentendaten oder sonstigen Gesundheitsdaten eintragen.
- Vor einem realen Einsatz sind u.a. Datenschutz-/DSGVO-Prüfung, Bedrohungsmodell, Penetrationstest, HTTPS, sichere Backups, Audit-Protokolle, Zugriffskonzepte, Einwilligungs- und Löschprozesse, sichere E-Mail-Verifikation, Passwort-Reset, Rate-Limits, Protokollierung und Notfall-/Betriebskonzepte erforderlich.
- Das Demoformular speichert nur organisatorische Terminwünsche.
- Beispieladresse, Telefonnummer, E-Mail und Klinikname sind Platzhalter. Das Projekt ist nicht mit der Charité – Universitätsmedizin Berlin verbunden.
- Terminbestätigungen werden im Portal angezeigt; es wird keine E-Mail versendet.
- Die Anwendung ersetzt keine klinische Dokumentation, Abrechnung, Labor- oder Bildgebungssysteme.

SICHERHEIT
- Nutzen Sie einen dedizierten Datenbankbenutzer mit minimalen Rechten statt root.
- Entfernen Sie setup_demo.php nach der Initialisierung.
- Setzen Sie starke individuelle Passwörter und konfigurieren Sie HTTPS.
- Konfigurieren Sie BASE_URL in config/config.php, falls die App in einem Unterordner läuft.
