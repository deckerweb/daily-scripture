=== Daily Scripture ===
Contributors: deckerweb
Tags: bible, scripture, daily, shortcode, block
Tested up to: 7.2
Requires at least: 6.6
Requires PHP: 8.1
Stable tag: 1.3.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Tägliche Verse und eigene Bibelstellen. Lokal gespeichert, mit Vorschau, zehn Layouts, Gutenberg, Elementor, Bricks und kompaktem Dashboard.

== Description ==

**Losungen und Bibelverse für WordPress**

**Worte, die den Tag erhellen.** Die Losungen (Herrnhuter Losungen), „Das Wort für heute“ von Bible 2.0 und selbst gewählte Bibelstellen: Daily Scripture bringt tägliche Lesungen auf deine WordPress-Website. Wähle ein Layout, passe die Schrift an und prüfe die Vorschau. Die Texte liegen lokal, die Gestaltung passt zu dir.

**Neu in 1.3.0:** übersichtliche Einstellungsbereiche, optionale lokale Bibelvorschauen und automatische DE/EN-Bibelstellen-Links, schnelle Referenzeingabe, wählbare Überschriftenebenen und ein Datenschutz-Textvorschlag. Optionaler kontogebundener Assistenzzugriff mit getrennten Freigaben; neue vorbereitete Änderungen gelten 30 Minuten. Nur diese Zusatzfunktion benötigt WordPress 6.9/PHP 8.2.

Für einzelne WordPress-Websites und Multisite. Vier deutsche und zwei englische Bibeln (BSB und WEB British), zweisprachige Jahrespakete, AO-Lab-Tagesvers, persönliche Dashboard-Lesungen, Gutenberg, Shortcodes, Elementor und Bricks. Texte werden getrennt installiert; die jeweiligen Quellenrechte bleiben maßgeblich.

[Anleitung](https://deckerwebplugins.com/docs/de/daily-scripture/guide/) · [Alle Funktionen](https://github.com/deckerweb/daily-scripture/blob/main/README-de.md)

[Newsletter](https://deckerwebplugins.com/newsletter/?source=daily-scripture&platform=github&lang=de)

== Installation ==

1. Lade das **Plugin-ZIP** aus den [GitHub-Releases](https://github.com/deckerweb/daily-scripture/releases/latest).
2. Installiere es über **Plugins → Plugin hinzufügen → Plugin hochladen** und aktiviere es.
3. Öffne **Daily Scripture → Datenquellen**, prüfe die Verfügbarkeit und importiere ein offizielles Jahrespaket. Alternativ kannst du es manuell hochladen.
4. Wähle unter **Gestaltung** ein Layout, passe die Gesamtgröße an und prüfe die Vorschau. Speichere mit dem Button oben.
5. Füge den Block, das Builder-Element oder den Shortcode **Daily Scripture** ein. Für eigene Bibelstellen installierst du vorher eine Ausgabe unter **Bibelbibliothek**.

Vorausgesetzt werden WordPress 6.6+, PHP 8.1+ und DOM/XML. ZIP-Pakete benötigen ZipArchive. Elementor und Bricks sind optional. Der Pluginname bleibt auch auf Deutsch **Daily Scripture**.

== Frequently Asked Questions ==

= Brauche ich Elementor oder Bricks? =

Nein. Gutenberg, Shortcodes und das Dashboard-Widget funktionieren unabhängig von beiden Buildern.

= Sind Bibeltexte im Download enthalten? =

Nein. Jahrespakete und Bibelausgaben installierst du separat im Plugin. Beachte die Bedingungen der jeweiligen Quelle.

= Kann ich den offiziellen Losungstext durch eine andere Übersetzung ersetzen? =

Nein. Das offizielle Paar bleibt zusammen und unverändert. Für eigene Auswahltexte verwendest du die separate Bibelstellen-Ausgabe.

= Wird das nächste Jahr automatisch installiert? =

Nein. Prüfe unter Datenquellen die Verfügbarkeit und starte den Import vor dem Jahreswechsel selbst.

= Verändert ein JSON-Import sofort die Website? =

Nein. Prüfe ihn im Formular und speichere zum Anwenden. JSON enthält Einstellungen, keine gespeicherten Bibeltexte.

= Warum erscheinen noch die Verse von gestern? =

Prüfe die WordPress-Zeitzone, die installierten Jahresdaten und Seiten-/CDN-Caches. Zwischengespeicherte Seiten müssen zum Tageswechsel aktualisiert werden.

= Wie funktionieren Updates? =

Der enthaltene deckerweb-Updater liefert öffentliche GitHub-Releases über die regulären WordPress-Updates. Ein zusätzliches Updater-Plugin ist nicht nötig.

[Alle Fragen nach Themen](https://github.com/deckerweb/daily-scripture/wiki/FAQ-Deutsch)

== Changelog ==

= 1.3.0 =

- **Neu:** Optionaler kontogebundener Assistenzzugriff auf Einstellungen über deckerweb Abilities 0.3.0, mit Vorschau, festen 30 Minuten Gültigkeit für neue vorbereitete Änderungen und gesonderter Freigabe der Löschregel bei Deinstallation.
- **Neu:** Optionale lokale Versvorschau und automatische Bibelstellen-Links in Beiträgen und Seiten, mit deutscher und englischer Erkennung sowie gezielten Ausschlüssen.
- **Neu:** Deutsche oder englische Bibelstellen direkt im Bibelstellen-Block und Shortcode eingeben.
- **Neu:** Wählbare Überschriftenebenen unabhängig von der optischen Schriftgröße.
- **Neu:** Textvorschlag für die WordPress-Datenschutzerklärung zu lokalen Lesungen, Vorschauen und Anbieter-Verbindungen.
- **Verbessert:** Getrennte Einstellungsbereiche für Lesungen, Gestaltung, Dashboard und Sicherungen; vorhandene Einstellungen bleiben erhalten.
- **Verbessert:** Plugin-Details und Newsletter-Links im Admin.

= 1.2.0 =

- **Neu:** Zwei optionale englische Bibelausgaben: Berean Standard Bible und World English Bible British Edition, zusätzlich zu den vier deutschen Ausgaben.
- **Neu:** Parallele deutsche/englische Jahrespakete, ausdrückliche Zuordnung zur Seitensprache und optionale Polylang-/WPML-Unterstützung für Blöcke und Shortcodes; weitere Dashboard-Lesungen mit fester Jahresausgabe.
- **Neu:** Lokale AO-Lab-Tagesstellenauswahl mit wählbarer Bibelausgabe, deutscher/englischer Sprachzuordnung und zwei optionalen Dashboard-Ausgaben derselben Tagesstelle.
- **Verbessert:** Begrenzter Anfragecache mit Website-Trennung; lokaler DS-Ordnerschutz, exklusive temporäre Dateien und geschützte atomare Schreibvorgänge. Downloads und manuelle Importe bleiben unabhängig von Loopback-Prüfungen.
- **Verbessert:** Jahresübersicht je Ausgabe, sicheres Ersetzen/Löschen einzelner Ausgaben, einstellbare AO-Lab-Überschriften, verständlichere Quellenwahl, kopierbare Shortcodes und Markierung ungespeicherter Änderungen. Identische Dashboard-Ausgaben und wiederholte vollständige Lizenzhinweise werden zusammengefasst.
- **Verbessert:** Englische Stellenangaben und Sprachkennzeichnung, ausgabengerechte AO-Lab-Versnummerierung einschließlich Menge 1939, überarbeitete deutsche Banner und erweiterte bebilderte Dokumentation.
- **Behoben:** Vorhandene Jahresdaten und Bibelausgaben werden ohne neue Verzeichnis-/Schutzdatei-Schreibvorgänge gelesen; schreibgeschützte DS-Elternordner verhindern das Lesen gültiger Dateien nicht mehr.
- **Behoben:** WordPress-kompatible Bibelstellen-Shortcode-/Block-Callbacks und native Blockvorschau; Netzwerk-Deaktivierung entfernt Zeitpläne nur im betroffenen Netzwerk.
- **Behoben:** Jahresdaten-Diagnosen erzeugen keine fehlenden Speicherverzeichnisse; der Supportbericht nennt auch neben älteren Updatern die eingebundene Updater-Version.
- **Sonstiges:** deckerweb Library 1.3.0 und Updater V2 2.4.0; MIT-Hinweise für AO-Lab-Auswahl und SIL-Stellenzuordnung. Mindestanforderungen WordPress 6.6 / PHP 8.1 unverändert. Kein englischer Losungen-Download.

= 1.1.2 =

- **Behoben:** Der eingebettete deckerweb Updater 2.2.1 bleibt auch dann wirksam, wenn ein anderes Plugin zuerst einen älteren Updater lädt; Update-Caches bleiben getrennt und werden bei der Deinstallation bereinigt.

= 1.1.1 =

- **Verbessert:** Gemeinsame Plugin-Verwaltung und GitHub-Updates mit deckerweb Library 1.1.0 und Updater V2 2.2.0 aktualisiert, einschließlich klarerer Hinweise bei aktivem Git Updater.
- **Sonstiges:** Komponentenübersetzungen und Dokumentation aktualisiert; WordPress 6.6 und PHP 8.1 bleiben die Mindestanforderungen.

= 1.1.0 =

- **Neu:** Jahresübersicht für aktuelle und kommende Jahresdaten, temporäre Vorschau für Heute/Morgen/ein frei gewähltes Datum sowie erweiterte Site-Health-Angaben mit kopierbarem Support-Bericht unter Hilfe.
- **Verbessert:** Differenzierte Download-Diagnose mit sicheren technischen Codes und manueller Kopieralternative; isolierte Vorschau-Assets, robustere Dialoge und Manrope-Schriftzüge in den lokalisierten Bannern.
- **Behoben:** Losungen-Downloads können bei fehlendem Ausstellerzertifikat mit geprüften offiziellen Zwischenzertifikaten erneut versucht werden; die HTTPS-Prüfung bleibt aktiv. Führende Losungen-Einleitungen erscheinen kursiv und ohne sichtbare Slashes; Wortlaut und gespeicherte Originaldaten bleiben unverändert.
- **Sonstiges:** Eingebundene deckerweb Library 1.0.0; Updater V2 2.1.0 unverändert. PHP mindestens 8.1; WordPress 6.6 bleibt die Mindestversion. Aktualisierte englische/deutsche Dokumentation und Prüfungen für Einzelinstallationen und Multisite.

= 1.0.1 =

- **Behoben:** Netzwerkaktivierung wird mit der eingebundenen Library 0.8.1 unterstützt, auch bei erstmaliger Aktivierung neben einer älteren Library-Kopie.

= 1.0.0 =

- **Neu:** Persönliche Widget-Quellenwahl, mehrere Lesungen und anpassbare Reihenfolge für WordPress-Websites, auch in Multisite; eigene Bibelstellen und wählbare Bezugswebsite im Network Admin.
- **Verbessert:** Moderner WordPress-Farbwähler im Modal, übersichtliche Dashboard-Einstellungen und besser lesbare Widget-Abstände.
- **Behoben:** Strengere Paketprüfung bei Sammelupdates und getrennte Datenbereinigung in Multisite; Einstellungen bleiben standardmäßig erhalten.
- **Sonstiges:** Englische Oberfläche sowie deutsche Du-/Sie-Fassungen; aktualisierte Dokumentation und lokale Updategrafiken.

== Other Notes ==

Entwickelt von **David Decker – DECKERWEB**, damit tägliche Bibelverse auf Gemeinde-, Kunden- und persönlichen Websites gut lesbar ihren Platz finden.

Eine Idee oder einen Fehler gefunden? [Melde dich auf GitHub](https://github.com/deckerweb/daily-scripture/issues). Nenne Plugin-, WordPress- und PHP-Version sowie den betroffenen Editor und die Schritte zum Nachstellen.

Vertrauliche Sicherheitsmeldungen: [Sicherheitsmeldeweg](SECURITY-de.md). Unterstützung: [Ko-fi](https://ko-fi.com/deckerweb), [Buy Me a Coffee](https://buymeacoffee.com/daveshine), [PayPal](https://paypal.me/deckerweb).

Der Plugin-Code steht unter **GPL-2.0-or-later**. Für Bibeltexte und Jahrespakete gelten eigene Bedingungen. © 2026 David Decker – DECKERWEB · [Lizenz](LICENSE)

Gemeinsame Komponenten: deckerweb Library 1.3.0 und Updater 2.4.0, David Decker – DECKERWEB, GPL-2.0-or-later. Herkunft und Verhalten: [Komponenten](UPDATER-de.md).

Banner-Schrift: **Manrope**, Copyright 2018 The Manrope Project Authors, [SIL Open Font License 1.1](resources/licenses/Manrope-OFL.txt). Die SVG-Banner verwenden Schriftpfade und enthalten keine eingebetteten Rasterbilder oder externen Schriftressourcen.

[Newsletter](https://deckerwebplugins.com/newsletter/?source=daily-scripture&platform=github&lang=de)

Enthält deckerweb Abilities 0.3.0 und die offiziellen Einstellungs-/Website-Zustand-Hilfen von David Decker – DECKERWEB, GPL-2.0-or-later; Komponenten-Runtime unverändert.
