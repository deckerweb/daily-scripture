# KI- und Assistenzzugriff

[English](AI-and-assistant-access.md) · [Anleitung](Deutsch.md)

![Assistenzzugriff in den Einstellungen](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/assistance-de.png)

Unter **Daily Scripture → Einstellungen & Sicherung → KI- und Assistenzzugriff** legst du fest, welche Funktionen dein aktuelles WordPress-Benutzerkonto auf dieser Website verwenden darf. Anfangs ist alles ausgeschaltet. Ein Anwendungspasswort oder ein verbundenes KI-Konto allein erlaubt diese Funktionen nicht.

## Voraussetzungen und Einrichtung

Daily Scripture bleibt mit WordPress 6.6 und PHP 8.1 nutzbar. Die optionale Assistenzanbindung benötigt **mindestens WordPress 6.9 und PHP 8.2** sowie die mitgelieferte Komponente deckerweb Abilities. Ein Verbindungsplugin oder Konto wird nicht automatisch installiert oder verbunden.

Verwende einen kompatiblen authentifizierten WordPress-Abilities-Client, den separaten offiziellen MCP Adapter oder WPVibe. Richte diesen Zugang unabhängig ein und lasse die tatsächlichen Daily-Scripture-Funktionen ermitteln. Die lokale Verfügbarkeit bestätigt keine Cloud-Verbindung. Diese Freigaben begrenzen die Abilities von Daily Scripture, nicht alle allgemeinen Werkzeuge eines Verbindungsplugins.

Schalte nur die benötigten Schritte frei: Lesen, reine Vorschau, Vorschläge erstellen, riskante Vorschläge bestätigen, Vorschläge anwenden und bisherige Ergebnisse prüfen. Für Änderungen brauchst du zusätzlich **Schreibzugriff für Assistenten mit diesem Benutzerkonto erlauben**. Speichere mit der normalen Speichern-Schaltfläche. Zum Widerrufen entfernst du die entsprechenden Häkchen und speicherst; vor dem Anwenden werden die Rechte erneut geprüft. Andere Benutzerkonten und Websites erben diese Freigaben nicht.

## Verfügbare Funktionen

- `daily-scripture/status`: Plugin-Version und aktuelle Website-Zuordnung.
- `daily-scripture/change-settings-read` und `-preview`: unterstützte normale Einstellungen lesen oder Änderungen ohne Speichern berechnen.
- `daily-scripture/change-settings`: Quellen-, Darstellungs-, Schrift-, Farb- und Dashboard-Sichtbarkeitseinstellungen als Änderung vorschlagen. Nur ausdrücklich erlaubte Felder werden angenommen; ausgelassene Werte bleiben erhalten.
- `daily-scripture/change-cleanup-read`, `-preview` und `daily-scripture/change-cleanup`: die künftige Löschregel bei Deinstallation separat prüfen oder als Änderung vorschlagen.
- Zu jeder Änderungsfunktion gehören `-apply` und `-result`. Die tatsächlichen Eingabeschemata prüfen, statt Transportmethoden zu erraten.

Normale Vorschläge enthalten die genauen Änderungen und dürfen vom freigegebenen Assistenten ohne weitere Bestätigungsfrage angewendet werden. Bei der riskanten Löschregel muss der Assistent die vorherigen und neuen Werte, Auswirkungen und Warnung zeigen, die Zustimmung im Chat abwarten und genau diesen Vorschlag mit seinem gebundenen Bestätigungstoken anwenden. Dabei wird dem Assistenten vertraut; ein menschlicher Klick wird nicht unabhängig nachgewiesen. Das Token nicht protokollieren oder veröffentlichen.

Ein Vorschlag ändert noch keine Einstellung. Das Anwenden erfolgt getrennt, mit aktuellen Benutzer-/Websiterechten, erneuter Prüfung des Ausgangsstands und einer festen Anfrage-ID. Dieselbe ID bei Wiederholungen verwenden. Veraltete Vorschläge werden abgewiesen. Bei unklarem Ausgang das ursprüngliche Ergebnis abfragen; nicht automatisch erneut ändern oder einen Ersatzvorschlag erstellen. Eine allgemeine Rückgängig-Funktion wird nicht zugesagt.

## Geltungsbereich und Grenzen

Die Funktionen betreffen Einstellungen einer einzelnen Website. Sie laden keine Bibeltexte oder Jahrespakete herunter, importieren, überschreiben oder löschen sie nicht. Beiträge, persönliche Dashboard-Auswahl, Dashboard-Lesungsdefinitionen, Benutzer, Zugriffsfreigaben, Netzwerkeinstellungen und andere Plugins sind ausgenommen. Gutenberg, Shortcodes und Builder verwenden die vorhandenen Einstellungen wie bisher. Im Netzwerk wird die gewünschte Website über den Verbindungsweg gewählt; ein frei wählbares websiteübergreifendes Zielargument gibt es nicht.

Eine Änderung der Löschregel löscht **jetzt keine Daten**. Ist die Option aktiviert, greift die bisherige ausdrückliche Datenbereinigung erst bei einer späteren Deinstallation. Eine Deaktivierung erhält die Daten.

## Vorschläge, Datenschutz und Bereinigung

Die Komponente speichert begrenzte, nicht automatisch geladene Vorschlagsdaten auf der jeweiligen Website: erlaubte Einstellungen, Vorher-/Nachher-Ansicht, Benutzer-/Website-Bindung, Ablauf und Ergebnis. Zugangsdaten und Bibeltextsammlungen gehören nicht hinein. Neue vorbereitete Änderungen und ihre Bestätigung laufen 30 Minuten nach Erstellung ab; Datensätze können nach einem Tag bereinigt werden. Unter **Abgelaufene Assistenzvorschläge** lassen sich bei Bedarf begrenzte Bereinigungsdurchläufe starten. Unklare oder noch laufende Ergebnisse und Datensätze anderer Hosts bleiben erhalten; eine automatische Löschung wird nicht zugesagt. Zugriffsfreigaben sind von übertragbaren JSON-Sicherungen getrennt. Ein serverseitiger Beleg in der Einstellungsoption unterstützt den Ergebnisabgleich; er wird weder exportiert noch über die Funktionen änderbar.

Der Website-Zustand enthält einen berechtigungsabhängigen lokalen deckerweb-Abilities-Bereich. Er zeigt Registrierung und Freigaben, bestätigt aber keine externe Verbindung. Die Komponente richtet weder Telemetrie noch eine Anbieteranbindung ein. Ein separat verbundener Dienst kann die erlaubten Daten nach seinen eigenen Bedingungen verarbeiten.

Lesen, Bestätigen und Wiederholen verlängern die gespeicherte Frist nicht. Bereits vorhandene Vorschläge behalten ihren ursprünglichen Ablauf, auch ältere Zehn-Minuten-Vorschläge. Ein bereits gespeichertes Ergebnis darf nach Ablauf mit derselben Anfrage-ID und aktuellen Rechten erneut abgerufen werden; die Änderung wird dabei nicht nochmals angewendet.
