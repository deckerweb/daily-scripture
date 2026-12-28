# Gestaltung, Editoren und Einstellungsübertragung · Daily Scripture 1.3.0

[Anleitung](Deutsch.md) · [FAQ](FAQ-Deutsch.md) · [English](Design-and-editors.md)

## Einstellungen nach Aufgabe

- **Lesungen & Bibelstellen:** Tagesquellen, Überschriften, externe Linkübersetzung sowie optionale lokale Vorschau und automatische Bibelstellen-Links.
- **Gestaltung:** Layout, Überschriftenebene, Schrift, Farben und Live-Vorschau.
- **Dashboard:** verfügbare Widget-Lesungen. Persönliche Reihenfolge und Größen bleiben im Widget; der Network Admin nutzt die gewählte Bezugswebsite.
- **Einstellungen & Sicherung:** JSON-Import/-Export, optionale Datenbereinigung bei Deinstallation und kontogebundene Assistenzfreigaben.
- **Datenquellen** und **Bibelbibliothek:** Jahrespakete, Sprachzuordnungen und installierte Bibelausgaben.

Speichern erhält die Werte der anderen Bereiche. Ein vollständiger JSON-Import zeigt die geladenen Einstellungen vor dem Speichern zur Prüfung an.

![Gestaltungseinstellungen und Vorschau](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/settings-de.png)

Quelle und Layout wählen, Vorschau prüfen und Einstellungen speichern.

## Vorschau und Schrift

Bei 100 % sind die Schriftgrößen aufeinander abgestimmt: Überschrift 28 px, Verse 22 px, Stellenangabe 18 px, Datum 16 px und Zusatzinformationen 14 px. Der Gesamtregler verändert diese Größen gemeinsam. Im Expertenmodus lassen sich einzelne Werte überschreiben, zum Beispiel mit `1.75rem` oder `var(--text-xxl, 28px)`.

CSS-Variablen müssen auf der Website verfügbar sein und eine gültige Schriftgröße liefern. Die isolierte Admin-Vorschau lädt keine Variablen aus Bricks oder anderen Frameworks; sie verwendet den Ersatzwert. Relative Einheiten allein erzeugen keine Anpassung an Bildschirmbreiten. Eine entsprechend definierte CSS-Variable kann das übernehmen. Die Vorschau bietet verschiedene Breiten und eine Simulation strenger Theme-Abstände; die fertige Seite bitte zusätzlich im verwendeten Theme ansehen.

## Shortcodes

![Kopierbare Shortcodes](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/shortcodes-de.png)

Tagesverse mit den gespeicherten Vorgaben:

```text
[daily_scripture]
```

Die Losungen in kompakter Darstellung:

```text
[daily_scripture source="herrnhuter" layout="minimal" density="compact"]
```

Eine eigene Bibelstelle aus der zuvor installierten Übersetzung:

```text
[daily_scripture_passage translation="luther-1912" book="JOH" chapter="3" from="16" to="17" title="Ein Wort für dich"]
```

Tagesverse unterstützen `source` (`herrnhuter`, `bible2`, `both`, `aolab`). Eigene Bibelstellen unterstützen `translation`, `book`, `chapter`, `from`, `to` und `title`; ohne `to` wird nur der erste Vers ausgegeben. Bis zu 50 Verse innerhalb eines Kapitels sind möglich. Ohne eigenen Titel erscheint die Bibelstellenangabe.

Beide Shortcodes unterstützen `layout`, `density` (`standard`, `compact`) und `theme` (`light`, `dark`, `auto`, `custom`). Ohne Darstellungsoptionen gelten die Website-Einstellungen. Alle Layoutwerte, Buchkürzel und weitere kopierbare Beispiele stehen auf der Pluginseite **Shortcodes**.

## Plugin-Updates über GitHub

Updates kommen direkt aus dem [DECKERWEB-Repository auf GitHub](https://github.com/deckerweb/daily-scripture/releases) und erscheinen bei aktivem Daily Scripture im **regulären WordPress-Updatesystem**. Aktualisiere wie gewohnt über Plugins oder Dashboard → Aktualisierungen; ein zusätzliches Updater-Plugin ist nicht nötig. Automatische Updates bleiben deine Entscheidung.

Die [deutsche Anleitung](https://deckerwebplugins.com/docs/de/daily-scripture/guide/), die [englische Anleitung](https://deckerwebplugins.com/docs/en/daily-scripture/guide/) und die thematischen FAQs erklären Einstellungen, Quellen und häufige Fragen. Eine [lokale Kopie](Deutsch.md) liegt im Plugin. Im Admin-Footer findest du die Dokumentation und den Changelog-Dialog. Zwischengespeicherte Updateprüfungen können ein neues Angebot bis zu 30 Minuten verzögern; ein manuelles ZIP-Update ist ebenfalls möglich.

## Sicherung und Deinstallation

Der JSON-Export enthält die **gespeicherten** Werte. Ein Design umfasst Darstellung und Datumsformat; der vollständige Export zusätzlich Quellenwahl und sonstige Website-Optionen. Texte, Jahrespakete, persönliche Dashboard-Einstellungen und Builder-Stile sind nicht enthalten. Ein Import wird erst ins Formular übernommen und nach **Einstellungen speichern** wirksam.

Deaktivieren behält Texte und Einstellungen. Deinstallation bereinigt temporäre Caches und geplante Prüfungen. Einstellungen, persönliche Widget-Werte, Jahresdaten und Bibelausgaben bleiben standardmäßig erhalten. Mit aktivierter Löschoption werden Einstellungen, persönliche Werte und erkannte Textdateien dieser Website entfernt; unbekannte Dateien und Schutzdateien bleiben erhalten. Sichere deine Texte bei Bedarf mit der normalen Dateisicherung deiner Website.

Die modernen WordPress-Farbwähler öffnen in einem Modal; Änderungen werden erst mit dem Speichern übernommen.
