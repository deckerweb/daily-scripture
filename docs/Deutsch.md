# Anleitung · Daily Scripture 1.3.0

**Tagesverse und Bibelstellen für WordPress.** Worte, die den Tag erhellen.

## Einstellungen nach Aufgabe

- **Lesungen & Bibelstellen:** Tagesquellen, Überschriften, externe Linkübersetzung sowie optionale lokale Vorschau und automatische Bibelstellen-Links.
- **Gestaltung:** Layout, Überschriftenebene, Schrift, Farben und Live-Vorschau.
- **Dashboard:** verfügbare Widget-Lesungen. Persönliche Reihenfolge und Größen bleiben im Widget; der Network Admin nutzt die gewählte Bezugswebsite.
- **Einstellungen & Sicherung:** JSON-Import/-Export, optionale Datenbereinigung bei Deinstallation und kontogebundene Assistenzfreigaben.
- **Datenquellen** und **Bibelbibliothek:** Jahrespakete, Sprachzuordnungen und installierte Bibelausgaben.

Speichern erhält die Werte der anderen Bereiche. Ein vollständiger JSON-Import zeigt die geladenen Einstellungen vor dem Speichern zur Prüfung an.

Daily Scripture funktioniert auf einer einzelnen WordPress-Website und ist Multisite-kompatibel. Zur Auswahl stehen die **Herrnhuter Losungen (Die Losungen)**, Bible 2.0, eine unabhängige AO-Lab-Tagesstelle und eigene Bibelstellen. Die Bibelbibliothek bietet vier deutsche und **zwei englische Ausgaben: Berean Standard Bible (BSB) und World English Bible British Edition**. Die Sprache der Texte ist unabhängig von der Oberfläche.

![Gestaltung mit Vorschau](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/settings-de.png)

**Dieselbe Tagesstelle auf Deutsch und Englisch:**

![Zweisprachiges Dashboard](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/dashboard-de.png)

## In wenigen Schritten

1. Plugin-ZIP unter **Plugins → Installieren → Plugin hochladen** installieren und aktivieren. Voraussetzungen: WordPress 6.6+, PHP 8.1+, DOM/XML und für ZIP-Importe ZipArchive.
2. **Daily Scripture → Datenquellen**: Jahrespakete für Die Losungen/Bible 2.0 prüfen und bewusst importieren oder unterstützte Originalpakete manuell hochladen. Für AO Lab oder eigene Stellen zuerst eine Ausgabe in der **Bibelbibliothek** installieren.
3. Unter **Lesungen & Bibelstellen** Quelle und Überschriften wählen; dann **Gestaltung** öffnen, Layout wählen und Vorschau prüfen und **Einstellungen speichern**. Der Punkt am Speicherknopf kennzeichnet ungespeicherte Änderungen.
4. Den Block **Daily Scripture**, den Bibelstellen-Block, einen Shortcode oder das passende Elementor-/Bricks-Element einfügen. Im Dashboard wählen Benutzer ihre freigegebenen Lesungen selbst.

## Schritt für Schritt nach Thema

- [Quellen und Jahrespakete](Jahrespakete.md)
- [Bibelbibliothek und AO-Lab-Tagesvers](Bibelbibliothek-und-Tagesvers.md)
- [Mehrsprachige Seiten](Mehrsprachige-Seiten.md)
- [Dashboard und Multisite](Dashboard-und-Multisite.md)
- [Gestaltung, Editoren und Einstellungsübertragung](Gestaltung-und-Editoren.md)
- [Bibelstellen und lokale Vorschau](Bibelstellen-und-Vorschau.md)
- [KI- und Assistenzzugriff](KI-und-Assistenzzugriff.md)
- [Hilfe und Sicherheit](Hilfe-und-Sicherheit.md)

## Kurze Beispiele

`[daily_scripture source="aolab" translation_aolab="bsb-2026"]`

`[daily_scripture source="bible2" edition_bible2="auto"]`

`[daily_scripture_passage translation="webbritish-2020" book="JOH" chapter="3" from="16" to="17"]`

Vollständige kopierbare Beispiele stehen im Admin unter **Shortcodes**. Die automatische Sprachwahl braucht ausdrückliche deutsche/englische Zuordnungen; sie übersetzt keine Bibeltexte. AO Lab liefert **eine Tagesstelle**, auf Wunsch in zwei Bibelausgaben, keine zwei unterschiedlichen Verse. „Die Losungen + Bible 2.0“ kombiniert nur diese beiden Jahresquellen.

Texte werden getrennt vom Plugin installiert. Downloads starten nur auf ausdrückliche Anforderung; die jeweiligen Rechte und vollständigen Quellenhinweise bleiben maßgeblich. Für Die Losungen wird derzeit nur der offizielle deutsche Download angeboten.

[FAQ](FAQ-Deutsch.md) · [Vollständiger Änderungsverlauf](Changelog-Deutsch.md) · [Plugin-Website](https://deckerwebplugins.com/de/plugins/daily-scripture/)

[Bibelstellen und lokale Vorschau](Bibelstellen-und-Vorschau.md)

## Assistenzzugriff

Die optionale kontogebundene Einstellungsanbindung erklärt [KI- und Assistenzzugriff](KI-und-Assistenzzugriff.md). Lesen, Vorschau und Schreiben sind getrennt freizugeben; Zugriffsfreigaben und Textdateien lassen sich darüber nicht ändern.
