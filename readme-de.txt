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

== Kurzvorstellung ==

**Losungen und Bibelverse für WordPress**

**Worte, die den Tag erhellen.** Die Losungen (Herrnhuter Losungen), „Das Wort für heute“ von Bible 2.0 und selbst gewählte Bibelstellen: Daily Scripture bringt tägliche Lesungen auf deine WordPress-Website. Wähle ein Layout, passe die Schrift an und prüfe die Vorschau. Die Texte liegen lokal, die Gestaltung passt zu dir.

Daily Scripture ergänzt deine WordPress-Website um tägliche Lesungen, ausgewählte Bibelstellen und persönliche Dashboard-Widgets. Wähle deine Quellen, gestalte die Ausgabe und zeige Lesungen mit Gutenberg, Shortcodes, Elementor oder Bricks an. Die Website-Funktionen sind auch in Multisite nutzbar, ergänzt um eine Leseansicht im Network Admin.

**Version:** 1.3.0 · **Voraussetzungen:** WordPress 6.6+ / PHP 8.1+ · **Lizenz:** GPL-2.0-or-later

[Download](https://github.com/deckerweb/daily-scripture/releases/latest) · [Anleitung](https://deckerwebplugins.com/docs/de/daily-scripture/guide/) · [English](README.md)

== Neu in 1.3.0 ==

Getrennte Einstellungsbereiche, lokale Versvorschau, automatische deutsche/englische Bibelstellen-Links und schnelle Referenzeingabe. Der optionale kontogebundene Assistenzzugriff kann ausgewählte Einstellungen lesen, als Vorschau prüfen und ändern; seine getrennten Freigaben sind anfangs ausgeschaltet. Nur diese Funktion benötigt WordPress 6.9/PHP 8.2. Siehe [KI- und Assistenzzugriff](docs/KI-und-Assistenzzugriff.md).

== Tageslesungen auf Deutsch und Englisch ==

Deutsche und englische Jahrespakete parallel nutzen, Ausgaben ausdrücklich der Seitensprache zuordnen und optional mit Polylang/WPML anzeigen. Die Bibelbibliothek enthält **vier deutsche sowie zwei englische Bibeln: BSB und WEB British**. Der unabhängige **AO-Lab-Tagesvers** verwendet eine wählbare lokale Bibelausgabe; zwei Dashboard-Ausgaben zeigen dieselbe Tagesstelle in unterschiedlichen Übersetzungen.

![Gestaltung und Vorschau](assets/screenshots/settings-de.png)

**Dieselbe Tagesstelle auf Deutsch und Englisch:**

![Zweisprachiges Dashboard](assets/screenshots/dashboard-de.png)

[Anleitung nach Themen](docs/Deutsch.md) · [FAQ](docs/FAQ-Deutsch.md)


== Inhaltsverzeichnis ==

* [Auf einen Blick](#auf-einen-blick)
* [Installation und erste Verse](#installation-und-erste-verse)
* [Tagesverse und Bibelbibliothek](#tagesverse-und-bibelbibliothek)
* [Layouts und Schriftgrößen](#layouts-und-schriftgroessen)
* [Editoren, Shortcodes und Dashboard](#editoren-shortcodes-und-dashboard)
* [Daten und Einstellungstransfer](#daten-und-einstellungstransfer)
* [Updates und Dokumentation](#updates-und-dokumentation)
* [Dashboard-Lesungen und Farbwähler](#dashboard-lesungen-und-farbwähler)
* [Einstellungen im Überblick](#einstellungen-im-überblick)
* [Häufige Fragen](#haeufige-fragen)
* [Changelog](#changelog)
* [Autor und Projekt](#autor-und-projekt)

<a name="auf-einen-blick"></a>

== Auf einen Blick ==

* **Jeden Tag ein Wort:** offizielle Verspaare der Losungen und von Bible 2.0, als Jahrespaket herunterladen oder manuell hochladen.
* **Eigene Bibelstellen auswählen:** eine unabhängige lokale Bibliothek mit vier deutschen Bibelausgaben sowie den englischen Ausgaben BSB und WEB British.
* **Passend zu deiner Website:** zehn Layouts, helle und dunkle Ansichten, kompakte Abstände, eigene Farben und eine Vorschau in mehreren Breiten.
* **Ausgewogen lesen:** eine gemeinsame Schriftgrößen-Skala, bei Bedarf ergänzt um Expertenwerte in px, em, rem, %, oder CSS-Variablen.
* **Im vertrauten Editor arbeiten:** Gutenberg-Blöcke, Elementor-Widgets und Bricks-Elemente für Tagesverse und eigene Bibelstellen; zwei Shortcodes funktionieren ohne Builder.
* **Ein kleiner Begleiter im Alltag:** Dashboard-Widget mit persönlichen Schriftgrößen und Abständen, eigenen Quellenüberschriften und der WordPress-Adminfarbe.
* **Für weitere Projekte vorbereitet:** geprüfter JSON-Einstellungstransfer, lokale Textspeicherung und Updates über das reguläre WordPress-Updatesystem.

<a name="installation-und-erste-verse"></a>

== Installation und erste Verse ==

1. Lade das **Plugin-ZIP** aus den [GitHub-Releases](https://github.com/deckerweb/daily-scripture/releases/latest).
2. Installiere es über **Plugins → Plugin hinzufügen → Plugin hochladen** und aktiviere es.
3. Öffne **Daily Scripture → Datenquellen**, prüfe die Verfügbarkeit und importiere ein offizielles Jahrespaket. Alternativ kannst du es manuell hochladen.
4. Wähle unter **Gestaltung** ein Layout, passe die Gesamtgröße an und prüfe die Vorschau. Speichere mit dem Button oben.
5. Füge den Block, das Builder-Element oder den Shortcode **Daily Scripture** ein. Für eigene Bibelstellen installierst du vorher eine Ausgabe unter **Bibelbibliothek**.

Vorausgesetzt werden WordPress 6.6+, PHP 8.1+ und DOM/XML. ZIP-Pakete benötigen ZipArchive. Elementor und Bricks sind optional. Der Pluginname bleibt auch auf Deutsch **Daily Scripture**.

<a name="tagesverse-und-bibelbibliothek"></a>

== Tagesverse und Bibelbibliothek ==

Tagesverse und selbst gewählte Bibelstellen sind getrennte Ausgaben. Das offizielle Losungen-Paar bleibt zusammen und unverändert; die Wahl einer lokalen Bibelausgabe schreibt diese Texte nicht um. Bible 2.0 verwendet die Texte und Hinweise des importierten Jahrespakets.

In der unabhängigen Bibelbibliothek wählst du Übersetzung, Buch, Kapitel und bis zu 50 Verse innerhalb eines Kapitels. Die Volltexte werden separat installiert. Englische BSB- und WEB-British-Ausgaben ergänzen die deutschen Ausgaben. Luther 1912, Elberfelder 1905 und Menge 1939 verwenden die geprüften gemeinfreien Quellen; die verwendete Schlachter-1951-Quelle steht unter **CC BY 4.0**. Quellen- und Lizenzhinweise bleiben zugänglich.

Bibleserver wird nur für Bibelstellen-Links verwendet. Die separat gewählte Zielübersetzung verändert das Linkziel, nicht den auf deiner Website angezeigten Text.

<a name="layouts-und-schriftgroessen"></a>

= Englische Bibelausgaben =

Die Bibelbibliothek bietet neben vier deutschen Ausgaben jetzt **Berean Standard Bible (BSB)** und **World English Bible – British Edition**. Beide englischen Texte sind gemeinfrei; der WEB-Name bezeichnet die unveränderte Quellausgabe. Installiere die gewünschte Ausgabe unter **Daily Scripture → Bibelbibliothek**. Bibeltexte werden nur auf Anforderung heruntergeladen und sind nicht im Plugin enthalten. Konto oder API-Schlüssel sind nicht erforderlich.

Wähle die installierte Ausgabe im Vers-Shortcode, Block, Builder-Element oder in einer Dashboard-Lesung. Die Oberfläche folgt deiner WordPress-Sprache; englische Bibeltexte bleiben Englisch und verwenden Angaben wie **John 3:16**. Bestehende deutsche Lesungen und gespeicherte Einstellungen bleiben erhalten. Offizielle Losungen und Bibel-2.0-Tageslesungen bleiben eigenständig und werden nicht übersetzt.

Beispiele: `[daily_scripture_passage translation="bsb-2026" book="JOH" chapter="3" from="16" to="17"]` und `[daily_scripture_passage translation="webbritish-2020" book="PSA" chapter="23" from="1" to="6"]`.

Einige Versnummern fehlen in den englischen Quelldateien oder haben dort keinen Text. Das Plugin erhält Nummerierung und Wortlaut. Eine Auswahl mit einer solchen Stelle zeigt einen Hinweis, statt Verse stillschweigend zu überspringen oder aus einer anderen Ausgabe zu ergänzen. Bibleserver bietet zusätzlich ESV, NIV und KJV als **reine externe Verweisziele** an; das Verweisziel ist von der lokalen Ausgabe unabhängig.

Quellen und Nutzungsbedingungen: [BSB](https://berean.bible/terms.htm), [WEB British](https://ebible.org/engwebpb/copyright.htm). Die Namensnennung gemäß CC BY 4.0 für Schlachter 1951 bleibt davon unberührt.

[Plugin-Website](https://deckerwebplugins.com/de/plugins/daily-scripture/)

== Layouts und Schriftgrößen ==

Beginne mit einem Layout und dem Regler für die Gesamtgröße: Überschrift, Vers, Bibelstelle, Datum und Quellenhinweise bleiben im Verhältnis zueinander. Wähle normale oder kompakte Abstände und anschließend helle, dunkle, geräteabhängige oder eigene Farben. Der Expertenmodus ergänzt individuelle Schriftgrößen und Farben.

Vorhandene CSS-Variablen wie `var(--text-xxl, 28px)` sind möglich. Gib einen Ersatzwert an: Die abgeschirmte Adminvorschau kann die Variablen deines Themes oder Builders nicht einlesen. Prüfe breite und schmale Ansichten und danach die veröffentlichte Seite. Der Vers steht im Mittelpunkt, mit klarer Überschrift und dezenteren Bibelstellen- und Lizenzangaben.

<a name="editoren-shortcodes-und-dashboard"></a>

== Editoren, Shortcodes und Dashboard ==

Gutenberg zeigt die Einstellungen in der Seitenleiste und eine serverseitig erzeugte Vorschau im Block. Blöcke können die gespeicherten Vorgaben übernehmen oder eigene Überschriften und Darstellungsoptionen verwenden. Elementor und Bricks bieten zusätzlich native Regler für Schriften, Farben, Rahmen und Abstände sowie responsive Werte.

`[daily_scripture]` gibt Tagesverse aus, `[daily_scripture_passage]` eine selbst gewählte Bibelstelle. Auf der Pluginseite **Shortcodes** findest du Beispiele mit Kopierbuttons und alle Buchkürzel.

Im Dashboard kann jeder Benutzer über **Ansicht anpassen** kompakte Abstände und eine Versgröße von 14, 16 oder 18 px wählen. Das gilt nur für diesen Benutzer auf dieser Website. Quellenüberschriften und das Standard-Datumsformat folgen den Website-Einstellungen.

<a name="daten-und-einstellungstransfer"></a>

== Daten und Einstellungstransfer ==

Die Datenquellen-Seite zeigt den Stand des aktuellen und nächsten Jahres mit direkten Wegen zur Paketwahl oder zum Upload. Downloadfehler unterscheiden Zeitüberschreitung, sichere Verbindung, HTTP-Antwort und ungeeigneten Inhalt; aufklappbare Diagnosecodes lassen sich kopieren. Die Gestaltungsvorschau bietet heute, morgen oder ein frei gewähltes Datum aus lokalen Jahresdaten – ohne Download oder Speicherung.

Du startest die Jahresdownloads selbst. Die Quellenprüfung zeigt verfügbare Pakete, installiert aber nicht automatisch das Folgejahr. Der Import prüft vollständige Jahre und Verspaare vor dem Ersetzen lokaler Daten. Installiere das nächste Jahr rechtzeitig und aktualisiere Seiten- oder CDN-Caches zum Tageswechsel.

Alle verwalteten Textdateien bleiben unter `wp-content/uploads/daily-scripture/`. JSON-Exporte enthalten die gespeicherte Gestaltung oder Website-Einstellungen, aber keine Bibeltexte, Jahrespakete, persönlichen Dashboard-Werte oder Builder-Stile. Importierte Einstellungen erscheinen zunächst zur Prüfung im Formular und gelten nach dem Speichern. Nimm die Textdateien in dein normales Website-Backup auf.

<a name="updates-und-dokumentation"></a>

== Updates und Dokumentation ==

Updates kommen direkt aus dem [DECKERWEB-Repository auf GitHub](https://github.com/deckerweb/daily-scripture/releases) und erscheinen bei aktivem Daily Scripture im **regulären WordPress-Updatesystem**. Aktualisiere wie gewohnt über Plugins oder Dashboard → Aktualisierungen; ein zusätzliches Updater-Plugin ist nicht nötig. Automatische Updates bleiben deine Entscheidung.

Die [deutsche Anleitung](https://deckerwebplugins.com/docs/de/daily-scripture/guide/), die [englische Anleitung](https://deckerwebplugins.com/docs/en/daily-scripture/guide/) und die thematischen FAQs erklären Einstellungen, Quellen und häufige Fragen. Eine [lokale Kopie](docs/Deutsch.md) liegt im Plugin. Im Admin-Footer findest du die Dokumentation und den Changelog-Dialog. Zwischengespeicherte Updateprüfungen können ein neues Angebot bis zu 30 Minuten verzögern; ein manuelles ZIP-Update ist ebenfalls möglich.

<a name="haeufige-fragen"></a>

== Dashboard-Lesungen und Farbwähler ==

Lege unter **Daily Scripture → Dashboard** die angebotenen Lesungen fest: Die Losungen, Bible 2.0 und bis zu sechs Bibelstellen aus lokal installierten Ausgaben (bis zu 50 Verse innerhalb eines Kapitels). Speichere die Website-Einstellungen und öffne im Widget **Ansicht anpassen**. Wähle eine oder mehrere Lesungen und ändere ihre Reihenfolge mit **Nach oben / Nach unten**. Ohne JavaScript stehen Positionsfelder bereit. Ohne eingerichtete Lesungen erscheint ein zurückhaltender Hinweis; fehlende Jahresdaten oder Bibelausgaben werden je Lesung angezeigt. Persönliche Auswahl und Reihenfolge ändern die öffentliche Ausgabe nicht. Vollständige JSON-Sicherungen enthalten die Lesungsdefinitionen; reine Designs und ältere Sicherungen lassen sie unverändert. Installiere benötigte Ausgaben auf der Zielwebsite, bevor du importierte Bibelstellen speicherst.

Das Network-Admin-Widget verwendet eine persönlich gewählte aktive Website des aktuellen Netzwerks und nennt diese sichtbar. Ist nur die Hauptwebsite aktiv, wird sie automatisch verwendet. Bei mehreren aktiven Websites oder Netzwerkaktivierung kannst du die Bezugswebsite wählen: Speichere nach dem Wechsel einmal, um deren Lesungen zu laden, und triff danach deine persönliche Auswahl. Ist die bisherige Website nicht mehr verfügbar, folgt ein Hinweis und eine Ersatzwebsite. Das Widget steht im Network Admin bei Aktivierung auf der Hauptwebsite oder im Netzwerk bereit; eine ausschließliche Unterwebsite-Aktivierung lädt es dort nicht. Der Website-Widget-Schalter betrifft das Dashboard dieser Website; die Netzwerk-Leseansicht ist unabhängig. Die Website-Auswahl wird in Gruppen von 50 angeboten. Es entsteht keine zusätzliche Netzwerk-Bibeltextdatenhaltung.

Farben wählst du über den modernen WordPress-Farbwähler in einem WordPress-Modal; direkte Hex-Eingabe und geerbte Textfarben bleiben möglich. Änderungen werden erst mit dem Speichern der Einstellungen wirksam.

Netzwerkaktivierung wird mit der eingebundenen Library 1.3.0 unterstützt, auch bei erstmaliger Aktivierung neben einer älteren Library-Kopie. Seiten-/CDN-Caches sollten nach Mitternacht in der Website-Zeitzone erneuert werden.

== Einstellungen im Überblick ==

![Dashboard-Quellen und eine klar gekennzeichnete Gestaltungsvorschau auf einer WordPress-Website.](assets/screenshots/settings-de.png)

Dashboard-Quellen und eine klar gekennzeichnete Gestaltungsvorschau auf einer WordPress-Website.


Netzwerkweit aktivieren unter **Network Admin → Plugins → Daily Scripture → Netzwerkweit aktivieren**. Die Daten jeder Website bleiben getrennt.


== Häufige Fragen ==

**Brauche ich Elementor oder Bricks?** Nein. Gutenberg, Shortcodes und das Dashboard-Widget funktionieren unabhängig von beiden Buildern.

**Sind Bibeltexte im Download enthalten?** Nein. Jahrespakete und Bibelausgaben installierst du separat im Plugin. Beachte die Bedingungen der jeweiligen Quelle.

**Kann ich den offiziellen Losungstext durch eine andere Übersetzung ersetzen?** Nein. Das offizielle Paar bleibt zusammen und unverändert. Für eigene Auswahltexte verwendest du die separate Bibelstellen-Ausgabe.

**Wird das nächste Jahr automatisch installiert?** Nein. Prüfe unter Datenquellen die Verfügbarkeit und starte den Import vor dem Jahreswechsel selbst.

**Verändert ein JSON-Import sofort die Website?** Nein. Prüfe ihn im Formular und speichere zum Anwenden. JSON enthält Einstellungen, keine gespeicherten Bibeltexte.

**Warum erscheinen noch die Verse von gestern?** Prüfe die WordPress-Zeitzone, die installierten Jahresdaten und Seiten-/CDN-Caches. Zwischengespeicherte Seiten müssen zum Tageswechsel aktualisiert werden.

**Wie funktionieren Updates?** Der enthaltene deckerweb-Updater liefert öffentliche GitHub-Releases über die regulären WordPress-Updates. Ein zusätzliches Updater-Plugin ist nicht nötig.

[Alle Fragen nach Themen](https://github.com/deckerweb/daily-scripture/wiki/FAQ-Deutsch)




<a name="changelog"></a>

= Tagesvers · AO Lab =

Eine eigenständige Tagesquelle wählt eine Stelle aus den 750 AO-Lab-Kandidaten und zeigt den **unveränderten Text aus Deiner gewählten lokalen Bibelausgabe**. Sie ist unabhängig vom offiziellen Losungen-Paar und Bible 2.0. Die kleine Stellenliste ist lokal enthalten; Bibeltexte bleiben separate Downloads. Für diese Quelle brauchst Du weder Konto noch API-Schlüssel, täglichen Anbieterabruf oder Jahrespaket-Import.

1. Installiere die gewünschten Ausgaben unter **Daily Scripture → Bibelbibliothek**.
2. Wähle unter **Datenquellen → Tagesvers · AO Lab** eine Standardausgabe und bei Bedarf die Zuordnungen für deutsche/englische Seiten. Du kannst die Auswahl vor der Installation vorbereiten; bei fehlenden Texten erscheint ein Hinweis.
3. Wähle im vorhandenen Daily-Scripture-Block **Tagesvers · AO Lab** als Quelle. Als Bibelausgabe sind eine feste Ausgabe, die eingestellte Standardausgabe oder **Seitensprache verwenden** möglich. Polylang-/WPML-Seiten verwenden die ausdrückliche deutsche/englische Zuordnung; ohne eines dieser Plugins gilt die Website-Sprache. Ohne passende Zuordnung wird keine andere Sprache eingesetzt.

Shortcodes: `[daily_scripture source="aolab" translation_aolab="auto"]` oder `[daily_scripture source="aolab" translation_aolab="bsb-2026"]`. Dieselbe Quellen- und Ausgabenwahl gibt es in den gemeinsamen Builder-Steuerelementen. Die Gestaltungsvorschau unterstützt heute, morgen und ein anderes Datum. Bestehende Quellenstandards ändern sich nicht automatisch; „Die Losungen + Bible 2.0“ bedeutet weiterhin Losungen plus Bible 2.0.

Die Standardüberschrift stellst du unter **Gestaltung → Quellen & Tagesauswahl** ein. Block, Shortcode (`title_aolab`) und Builder können sie überschreiben; ein leeres Feld übernimmt die Website-Einstellung.

AO Lab wählt eine Bibelstelle pro Tag aus. Die beiden optionalen Lesungen **AO-Lab-Tagesvers · Ausgabe 1/2** zeigen dieselbe Stelle in verschiedenen Bibelausgaben, auch Deutsch und Englisch zusammen. Identische Ausgaben erscheinen im Widget nur einmal. Vollständige wiederholte Bibelnachweise und der AO-Lab-Auswahlhinweis werden innerhalb dieses Widgets zusammengefasst; einzelne Blöcke behalten ihre eigenen Nachweise. Jeder Benutzer wählt Auswahl und Reihenfolge selbst. Der Network Admin nutzt die gewählte Referenz-Website und deren installierte Ausgaben. Die Lesungsdefinitionen sind im bisherigen Einstellungs-JSON enthalten; Quellen-/Standard-/Sprachzuordnungen werden auf der Zielwebsite separat eingerichtet.

Das Datum richtet sich nach der Website-Zeitzone. Die Auswahl folgt dem dokumentierten AO-Lab-Standardverfahren einschließlich der dort vorgegebenen Feiertagstermine. Die Stellenliste ist ein fester lokaler Stand, keine laufende Online-Synchronisierung; aktualisierte Stände kommen mit Plugin-Updates. Die Verszählung wird der geprüften Ausgabe zugeordnet: Menge 1939 verwendet eine separate Tabelle, etwa englisch Jesaja 9:6 → Jesaja 9:5 in dieser Ausgabe. Der Bibelwortlaut wird nicht umgeschrieben. Fehlende, leere oder nicht unterstützte Versbereiche ergeben einen Hinweis statt einer anderen Übersetzung.

Auswahldaten und Verfahren: [AO Lab](https://bible.helloao.org/docs/reference/datasets/verse-of-the-day-convention.html), **MIT**, Copyright (c) 2022 AO Lab. [Mitgelieferter Lizenztext](resources/licenses/AO-Lab-MIT.txt). Die Menge-Zuordnung verwendet die einschlägigen englischen/Original-BHS-Zähldaten aus SIL Global libpalaso, **MIT**, Copyright (c) 2007–2026 SIL Global; [mitgelieferter Lizenztext](resources/licenses/SIL-MIT.txt). Diese Freigaben gelten für die Auswahl-/Zuordnungsdaten, nicht pauschal für alle Bibelübersetzungen. Jede Bibelausgabe behält ihre eigenen Bedingungen, einschließlich der CC-BY-4.0-Quellenangaben für Schlachter 1951.


== Changelog ==

= 1.3.0 =

- Neu: Optionaler kontogebundener Assistenzzugriff auf Einstellungen über deckerweb Abilities 0.3.0, mit Vorschau, festen 30 Minuten Gültigkeit für neue vorbereitete Änderungen und gesonderter Freigabe der Löschregel bei Deinstallation.
* Neu: Optionale lokale Versvorschau und automatische Bibelstellen-Links in Beiträgen und Seiten, mit deutscher und englischer Erkennung sowie gezielten Ausschlüssen.
* Neu: Deutsche oder englische Bibelstellen direkt im Bibelstellen-Block und Shortcode eingeben.
* Neu: Wählbare Überschriftenebenen unabhängig von der optischen Schriftgröße.
* Neu: Textvorschlag für die WordPress-Datenschutzerklärung zu lokalen Lesungen, Vorschauen und Anbieter-Verbindungen.
* Verbessert: Getrennte Einstellungsbereiche für Lesungen, Gestaltung, Dashboard und Sicherungen; vorhandene Einstellungen bleiben erhalten.
* Verbessert: Plugin-Details und Newsletter-Links im Admin.

= 1.2.0 =




* **Neu:** Zwei optionale englische Bibelausgaben: Berean Standard Bible und World English Bible British Edition, zusätzlich zu den vier deutschen Ausgaben.
* **Neu:** Parallele deutsche/englische Jahrespakete, ausdrückliche Zuordnung zur Seitensprache und optionale Polylang-/WPML-Unterstützung für Blöcke und Shortcodes; weitere Dashboard-Lesungen mit fester Jahresausgabe.
* **Neu:** Lokale AO-Lab-Tagesstellenauswahl mit wählbarer Bibelausgabe, deutscher/englischer Sprachzuordnung und zwei optionalen Dashboard-Ausgaben derselben Tagesstelle.
* **Verbessert:** Begrenzter Anfragecache mit Website-Trennung; lokaler DS-Ordnerschutz, exklusive temporäre Dateien und geschützte atomare Schreibvorgänge. Downloads und manuelle Importe bleiben unabhängig von Loopback-Prüfungen.
* **Verbessert:** Jahresübersicht je Ausgabe, sicheres Ersetzen/Löschen einzelner Ausgaben, einstellbare AO-Lab-Überschriften, verständlichere Quellenwahl, kopierbare Shortcodes und Markierung ungespeicherter Änderungen. Identische Dashboard-Ausgaben und wiederholte vollständige Lizenzhinweise werden zusammengefasst.
* **Verbessert:** Englische Stellenangaben und Sprachkennzeichnung, ausgabengerechte AO-Lab-Versnummerierung einschließlich Menge 1939, überarbeitete deutsche Banner und erweiterte bebilderte Dokumentation.
* **Behoben:** Vorhandene Jahresdaten und Bibelausgaben werden ohne neue Verzeichnis-/Schutzdatei-Schreibvorgänge gelesen; schreibgeschützte DS-Elternordner verhindern das Lesen gültiger Dateien nicht mehr.
* **Behoben:** WordPress-kompatible Bibelstellen-Shortcode-/Block-Callbacks und native Blockvorschau; Netzwerk-Deaktivierung entfernt Zeitpläne nur im betroffenen Netzwerk.
* **Behoben:** Jahresdaten-Diagnosen erzeugen keine fehlenden Speicherverzeichnisse; der Supportbericht nennt auch neben älteren Updatern die eingebundene Updater-Version.
* **Sonstiges:** deckerweb Library 1.3.0 und Updater V2 2.4.0; MIT-Hinweise für AO-Lab-Auswahl und SIL-Stellenzuordnung. Mindestanforderungen WordPress 6.6 / PHP 8.1 unverändert. Kein englischer Losungen-Download.

= 1.1.2 =

* **Behoben:** Der eingebettete deckerweb Updater 2.2.1 bleibt auch dann wirksam, wenn ein anderes Plugin zuerst einen älteren Updater lädt; Update-Caches bleiben getrennt und werden bei der Deinstallation bereinigt.

= 1.1.1 =

* **Verbessert:** Gemeinsame Plugin-Verwaltung und GitHub-Updates mit deckerweb Library 1.1.0 und Updater V2 2.2.0 aktualisiert, einschließlich klarerer Hinweise bei aktivem Git Updater.
* **Sonstiges:** Komponentenübersetzungen und Dokumentation aktualisiert; WordPress 6.6 und PHP 8.1 bleiben die Mindestanforderungen.

= 1.1.0 =

* **Neu:** Jahresübersicht für aktuelle und kommende Jahresdaten, temporäre Vorschau für Heute/Morgen/ein frei gewähltes Datum sowie erweiterte Site-Health-Angaben mit kopierbarem Support-Bericht unter Hilfe.
* **Verbessert:** Differenzierte Download-Diagnose mit sicheren technischen Codes und manueller Kopieralternative; isolierte Vorschau-Assets, robustere Dialoge und Manrope-Schriftzüge in den lokalisierten Bannern.
* **Behoben:** Losungen-Downloads können bei fehlendem Ausstellerzertifikat mit geprüften offiziellen Zwischenzertifikaten erneut versucht werden; die HTTPS-Prüfung bleibt aktiv. Führende Losungen-Einleitungen erscheinen kursiv und ohne sichtbare Slashes; Wortlaut und gespeicherte Originaldaten bleiben unverändert.
* **Sonstiges:** Eingebundene deckerweb Library 1.0.0; Updater V2 2.1.0 unverändert. PHP mindestens 8.1; WordPress 6.6 bleibt die Mindestversion. Aktualisierte englische/deutsche Dokumentation und Prüfungen für Einzelinstallationen und Multisite.

= 1.0.1 =

* **Behoben:** Netzwerkaktivierung wird mit der eingebundenen Library 0.8.1 unterstützt, auch bei erstmaliger Aktivierung neben einer älteren Library-Kopie.

= 1.0.0 =

* **Neu:** Persönliche Widget-Quellenwahl, mehrere Lesungen und anpassbare Reihenfolge für WordPress-Websites, auch in Multisite; eigene Bibelstellen und wählbare Bezugswebsite im Network Admin.
* **Verbessert:** Moderner WordPress-Farbwähler im Modal, übersichtliche Dashboard-Einstellungen und besser lesbare Widget-Abstände.
* **Behoben:** Strengere Paketprüfung bei Sammelupdates und getrennte Datenbereinigung in Multisite; Einstellungen bleiben standardmäßig erhalten.
* **Sonstiges:** Englische Oberfläche sowie deutsche Du-/Sie-Fassungen; aktualisierte Dokumentation und lokale Updategrafiken.


== Autor und Projekt ==

Entwickelt von **David Decker – DECKERWEB**, damit tägliche Bibelverse auf Gemeinde-, Kunden- und persönlichen Websites gut lesbar ihren Platz finden.

Eine Idee oder einen Fehler gefunden? [Melde dich auf GitHub](https://github.com/deckerweb/daily-scripture/issues). Nenne Plugin-, WordPress- und PHP-Version sowie den betroffenen Editor und die Schritte zum Nachstellen.

Vertrauliche Sicherheitsmeldungen: [Sicherheitsmeldeweg](SECURITY-de.md). Unterstützung: [Ko-fi](https://ko-fi.com/deckerweb), [Buy Me a Coffee](https://buymeacoffee.com/daveshine), [PayPal](https://paypal.me/deckerweb).

Der Plugin-Code steht unter **GPL-2.0-or-later**. Für Bibeltexte und Jahrespakete gelten eigene Bedingungen. © 2026 David Decker – DECKERWEB · [Lizenz](LICENSE)

Gemeinsame Komponenten: deckerweb Library 1.3.0 und Updater 2.4.0, David Decker – DECKERWEB, GPL-2.0-or-later. Herkunft und Verhalten: [Komponenten](UPDATER-de.md).

Banner-Schrift: **Manrope**, Copyright 2018 The Manrope Project Authors, [SIL Open Font License 1.1](resources/licenses/Manrope-OFL.txt). Die SVG-Banner verwenden Schriftpfade und enthalten keine eingebetteten Rasterbilder oder externen Schriftressourcen.

Losungen-Einleitungen mit führenden `/…:/`-Markierungen werden kursiv und ohne sichtbare Schrägstriche dargestellt; Wortlaut und gespeicherte Originaldaten bleiben erhalten. Unter **Hilfe → Support-Diagnose** lässt sich ein lokaler technischer Bericht kopieren. Dieselben Angaben stehen unter **Werkzeuge → Website-Zustand → Bericht**: Komponentenstand, Betriebsmodus, Erweiterungen, Jahresbestände und sichere Codes noch zwischengespeicherter Quellenprüfungen. Kein neuer Abruf und kein automatischer Versand. Seit WordPress 6.9 führt die native Befehlspalette automatisch zu den zugänglichen Plugin-Menüs; zusätzliche Daily-Scripture-Befehle sind nicht registriert. In WordPress 6.6–6.8 bleiben die regulären Plugin-Menüs verfügbar.

