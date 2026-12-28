# Vollständiger Änderungsverlauf

[ Deutsch ](Deutsch.md) · [ English ](Changelog-English.md)

### 1.3.0

- **Neu:** Optionaler kontogebundener Assistenzzugriff auf Einstellungen über deckerweb Abilities 0.3.0, mit Vorschau, festen 30 Minuten Gültigkeit für neue vorbereitete Änderungen und gesonderter Freigabe der Löschregel bei Deinstallation.
- **Neu:** Optionale lokale Versvorschau und automatische Bibelstellen-Links in Beiträgen und Seiten, mit deutscher und englischer Erkennung sowie gezielten Ausschlüssen.
- **Neu:** Deutsche oder englische Bibelstellen direkt im Bibelstellen-Block und Shortcode eingeben.
- **Neu:** Wählbare Überschriftenebenen unabhängig von der optischen Schriftgröße.
- **Neu:** Textvorschlag für die WordPress-Datenschutzerklärung zu lokalen Lesungen, Vorschauen und Anbieter-Verbindungen.
- **Verbessert:** Getrennte Einstellungsbereiche für Lesungen, Gestaltung, Dashboard und Sicherungen; vorhandene Einstellungen bleiben erhalten.
- **Verbessert:** Plugin-Details und Newsletter-Links im Admin.

### 1.2.0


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

### 1.1.2

- **Behoben:** Der eingebettete deckerweb Updater 2.2.1 bleibt auch dann wirksam, wenn ein anderes Plugin zuerst einen älteren Updater lädt; Update-Caches bleiben getrennt und werden bei der Deinstallation bereinigt.

### 1.1.1

- **Verbessert:** Gemeinsame Plugin-Verwaltung und GitHub-Updates mit deckerweb Library 1.1.0 und Updater V2 2.2.0 aktualisiert, einschließlich klarerer Hinweise bei aktivem Git Updater.
- **Sonstiges:** Komponentenübersetzungen und Dokumentation aktualisiert; WordPress 6.6 und PHP 8.1 bleiben die Mindestanforderungen.

### 1.1.0

- **Neu:** Jahresübersicht für aktuelle und kommende Jahresdaten, temporäre Vorschau für Heute/Morgen/ein frei gewähltes Datum sowie erweiterte Site-Health-Angaben mit kopierbarem Support-Bericht unter Hilfe.
- **Verbessert:** Differenzierte Download-Diagnose mit sicheren technischen Codes und manueller Kopieralternative; isolierte Vorschau-Assets, robustere Dialoge und Manrope-Schriftzüge in den lokalisierten Bannern.
- **Behoben:** Losungen-Downloads können bei fehlendem Ausstellerzertifikat mit geprüften offiziellen Zwischenzertifikaten erneut versucht werden; die HTTPS-Prüfung bleibt aktiv. Führende Losungen-Einleitungen erscheinen kursiv und ohne sichtbare Slashes; Wortlaut und gespeicherte Originaldaten bleiben unverändert.
- **Sonstiges:** Eingebundene deckerweb Library 1.0.0; Updater V2 2.1.0 unverändert. PHP mindestens 8.1; WordPress 6.6 bleibt die Mindestversion. Aktualisierte englische/deutsche Dokumentation und Prüfungen für Einzelinstallationen und Multisite.

### 1.0.1

- **Behoben:** Netzwerkaktivierung wird mit der eingebundenen Library 0.8.1 unterstützt, auch bei erstmaliger Aktivierung neben einer älteren Library-Kopie.

## 1.0.0

- **Neu:** Persönliche Widget-Quellenwahl, mehrere Lesungen und anpassbare Reihenfolge für WordPress-Websites, auch in Multisite; eigene Bibelstellen und wählbare Bezugswebsite im Network Admin.
- **Verbessert:** Moderner WordPress-Farbwähler im Modal, übersichtliche Dashboard-Einstellungen und besser lesbare Widget-Abstände.
- **Behoben:** Strengere Paketprüfung bei Sammelupdates und getrennte Datenbereinigung in Multisite; Einstellungen bleiben standardmäßig erhalten.
- **Sonstiges:** Englische Oberfläche sowie deutsche Du-/Sie-Fassungen; aktualisierte Dokumentation und lokale Updategrafiken.

### 1.0.0

- **Neu:** Persönliche Widget-Quellenwahl, mehrere Lesungen und anpassbare Reihenfolge für WordPress-Websites, auch in Multisite; eigene Bibelstellen und wählbare Bezugswebsite im Network Admin.
- **Verbessert:** Moderner WordPress-Farbwähler im Modal, übersichtliche Dashboard-Einstellungen und besser lesbare Widget-Abstände.
- **Behoben:** Strengere Paketprüfung bei Sammelupdates und getrennte Datenbereinigung in Multisite; Einstellungen bleiben standardmäßig erhalten.
- **Sonstiges:** Englische Oberfläche sowie deutsche Du-/Sie-Fassungen; aktualisierte Dokumentation und lokale Updategrafiken.

### 0.17.0

Unveröffentlichte Zwischenversion; in Version 1.0.0 enthalten.

- **Neu:** Rein lesende Website-Zustand-Prüfung für Jahresdaten und ein kompakter Diagnosebericht.

### 0.16.4

- **Neu:** Zeigt lokale Icons und sprachabhängige Banner in den WordPress-Updateangeboten und Versionsdetails.

### 0.16.2

- **Verbessert:** Zweisprachige Anleitungen, thematische FAQ und direkt erreichbare Dokumentation in allen Plugin-Adminseiten.

### 0.16.1
- **Sonstiges:** GPL-2.0-or-later für den Plugin-Code ausdrücklich dokumentiert; vollständige Lizenzdatei und Veröffentlichungspaket ergänzt. Die Nutzungsbedingungen der Bibeltexte bleiben unabhängig davon.

### 0.16.0
- **Neu:** Gemeinsame deckerweb GitHub Release Updater-Bibliothek wie in Brand Admin Schemes, mit WordPress-Updateanzeige und Release-Details.
- **Verbessert:** Begrenzte HTTPS-Metadatenabfragen, zwischengespeicherte Ergebnisse und lokalisierte Updatefehler.
- **Verbessert:** Prüfung von Paketidentität, angebotener Version und tatsächlichen WordPress-/PHP-Anforderungen vor dem Austausch der Plugin-Dateien.
- **Sonstiges:** Update-URI, Bibliotheksherkunft und Anleitung für öffentliche GitHub-Releases dokumentiert; automatische Updates bleiben eine Benutzerentscheidung.

### 0.15.0
- **Neu:** Changelog-Dialog neben der Versionsnummer auf allen Plugin-Adminseiten, mit deutscher oder englischer Versionshistorie.
- **Verbessert:** Englische Standard-Readmes und separate deutsche Fassungen; Verweise passend zur jeweiligen Sprache.

### 0.14.0
- **Neu:** Deutsche Sprachdateien für Plugin und Block-Editor.
- **Verbessert:** Kürzere Plugin-Beschreibung mit dem aktuellen Funktionsumfang; verständlichere Hilfen und einheitliche deutsche Begriffe.
- **Verbessert:** Readme als aktuelle Anleitung mit Einrichtung, Gestaltung, Shortcodes, Datenpflege und allen vier Bibelausgaben.
- **Behoben:** Veraltete Speicherpfade und unvollständige Hinweise zu Datenlöschung, JSON-Export und Dashboard-Vorschau berichtigt.
- **Sonstiges:** Vollständige Versionshistorie mit den Präfixen New, Improved, Fixed und Misc; Übersetzungsvorlage aktualisiert. Der Pluginname bleibt Daily Scripture.

### 0.13.0
- **Neu:** Persönliche Dashboard-Einstellungen für Schriftgröße, Abstände und Layout, getrennt je Benutzer und Website.
- **Verbessert:** Kompakte Widget-Ansicht mit Logo und Einstellungslink; zusätzlicher Einstellungslink in der Pluginliste.

### 0.12.0
- **Verbessert:** Einheitlicher Kopfbereich mit Logo und Navigation sowie Fußbereich mit Version und Autor auf allen Pluginseiten.
- **Verbessert:** Einheitliche Karten und responsive Tabellen für Jahresdaten.
- **Behoben:** Doppelten Speichern-Button am Seitenende entfernt.

### 0.11.0
- **Neu:** Experten-Schriftgrößen mit px, em, rem, Prozentwerten und CSS-Variablen samt Ersatzwert.
- **Verbessert:** Fixierte Speicherleiste, Größen-Schnellwahl, verständlichere Schrifthilfen und Pluginlogo.
- **Sonstiges:** Bisherige Pixelwerte und JSON-Sicherungen bleiben kompatibel.

### 0.10.0
- **Neu:** Schlachter 1951 aus der geprüften eBible-Quelle als vierte lokale Bibelausgabe.
- **Verbessert:** Urheber-, Quellen- und CC-BY-4.0-Lizenzhinweise in allen Bibelstellen-Ausgaben; kopierbares Shortcode-Beispiel.
- **Sonstiges:** Herkunft und Besonderheiten der Textfassung dokumentiert.

### 0.9.0
- **Neu:** Native Bibelstellen-Elemente für Elementor und Bricks mit responsiven Stilreglern.
- **Verbessert:** Hilfe auf Einstieg und Tipps konzentriert; eigene Shortcode-Seite mit zugänglichen Kopierbuttons.

### 0.8.1
- **Behoben:** Absturz der Bibelstellen-Vorschau im Block-Editor durch Verwendung der richtigen WordPress-Komponente behoben.
- **Behoben:** Unterschiedliche Exporte der WordPress-Komponente für serverseitige Vorschauen unterstützt.

### 0.8.0
- **Neu:** Direkter Download offizieller Jahrespakete mit Verfügbarkeitsanzeige und manuellem Upload als Alternative.
- **Neu:** Lokale Bibelbibliothek mit Luther 1912, Elberfelder 1905 und Menge 1939 aus geprüften Textquellen.
- **Neu:** Gutenberg-Block mit Vorschau und Shortcode für eigene Bibelstellen; Installation, Originaldatei-Upload und Löschen von Bibelausgaben.
- **Verbessert:** Begrenzte HTTPS-Downloads, zugelassene Quellen, vollständige Prüfung und atomare Installation; Ersetzen nur nach ausdrücklicher Auswahl.

### 0.7.0
- **Neu:** Native Typografie-, Farb-, Rahmen- und Abstandsregler für Elementor und Bricks.
- **Verbessert:** Responsive Stilwerte mit Übernahme der Plugin-Vorgaben bei leeren Feldern.
- **Verbessert:** Schriftregeln mit Bricks-Vorschau kompatibel; Lizenzdialog übernimmt elementeigene Schrift und Farben.
- **Sonstiges:** Mit Bricks 2.4.2 und Elementor Free 4.3.2 geprüft.

### 0.6.0
- **Neu:** Natives Elementor-Widget und Bricks-Element mit gemeinsamer serverseitiger Ausgabe.
- **Verbessert:** Quelle, Überschriften, Layout, Kompaktheit und Farbschema folgen wahlweise den Website-Einstellungen.
- **Verbessert:** Registrierung unabhängig von der Ladereihenfolge; Builder bleiben optional.
- **Behoben:** Statische Elementor-Widget-Zwischenspeicherung für Tagesverse deaktiviert.

### 0.5.0
- **Neu:** Gutenberg-Einstellungen in der Seitenleiste und Vorschau der Tagesverse direkt im Block.
- **Neu:** Globale Quellenüberschriften und eigene Blocktitel; Standard für Bible 2.0 je nach Website-Sprache.
- **Verbessert:** Gemeinsame Website-Stile auch im Block-Editor und dessen Vorschau-Rahmen.
- **Sonstiges:** Bestehende Blöcke und Einstellungsexporte aus 0.4 bleiben kompatibel.

### 0.4.0
- **Neu:** Gruppierter Gestaltungsbereich mit isolierter Vorschau, verschiedenen Breiten und Simulation strenger Theme-Regeln.
- **Neu:** Zehn Layouts mit schematischen Auswahlkarten, proportionale Schriftgrößen und Expertenregler für Größen und Farben.
- **Neu:** Geprüfter JSON-Import und -Export für Gestaltung oder sämtliche Website-Einstellungen; Import zunächst ins Formular.
- **Verbessert:** Schutz vor übermäßigen Theme-Abständen und Kontrasthinweise in der Vorschau.

### 0.3.0
- **Neu:** Vier Layouts, vier Überschriftengrößen, kompakte Ansicht sowie helle, dunkle und eigene Farben.
- **Verbessert:** Kompaktere Darstellung mit gemeinsamer Zeile für Titel und Datum; Datumsformat aus WordPress.
- **Verbessert:** Darstellung je Block oder Shortcode überschreibbar; Admin-Akzentfarbe im Dashboard.

### 0.2.1
- **Neu:** Kompakte Bible-2.0-Lizenzanzeige mit zugänglichem Dialogfenster.
- **Verbessert:** Vollständige importierte Rechtehinweise bleiben erhalten; aufklappbare Anzeige auch ohne JavaScript.

### 0.2.0
- **Neu:** Geprüfter Jahresimport aus XML, TWD und ZIP mit atomarer lokaler Speicherung.
- **Neu:** Jahresübersicht mit ausdrücklichem Ersetzen und bestätigtem Löschen.
- **Neu:** Prüfung der Datenbereitschaft zum Jahreswechsel; Auswahl nach WordPress-Zeitzone.
- **Verbessert:** Unveränderte Quelltexte und Rechtehinweise, zulässiger Jahresbereich für Losungen sowie gemeinsamer Renderer.
- **Verbessert:** Bibleserver-Zielübersetzung unabhängig wählbar; geschützte Adminaktionen.
- **Sonstiges:** PHPDoc, Übersetzungsvorlage und Prüfung der WordPress Coding Standards.

### 0.1.0-prototype
- **Neu:** Grundstruktur für Quellen und WordPress-Integrationen.
