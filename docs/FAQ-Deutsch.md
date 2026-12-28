# Fragen nach Themen

**Losungen und Bibelverse für WordPress**

[Deutsch](Deutsch.md) · [English](FAQ-English.md) · [Home](Home.md)

Daily Scripture ergänzt deine WordPress-Website um tägliche Lesungen, ausgewählte Bibelstellen und persönliche Dashboard-Widgets. Wähle deine Quellen, gestalte die Ausgabe und zeige Lesungen mit Gutenberg, Shortcodes, Elementor oder Bricks an. Die Website-Funktionen sind auch in Multisite nutzbar, ergänzt um eine Leseansicht im Network Admin.

## Neu in 1.3.0

### Wie aktiviere ich Bibelstellen-Vorschauen?

Unter **Lesungen & Bibelstellen** schaltest du lokale Vorschauen und automatische Verlinkung getrennt ein. Beide beginnen ausgeschaltet. Installiere zuerst die passende deutsche oder englische Bibelausgabe. Ohne verfügbare lokale Texte bleibt der normale externe Link nutzbar. [Bedienung und Ausschlüsse](Bibelstellen-und-Vorschau.md).

### Können Assistenten sofort Einstellungen ändern?

Nein. Die sieben Freigaben unter **Einstellungen & Sicherung** sind zunächst ausgeschaltet und gelten nur für dein Konto auf dieser Website. Lesen, Vorschau, Vorbereiten und Anwenden bleiben getrennt; die Löschregel bei Deinstallation erfordert eine zusätzliche ausdrückliche Bestätigung. Neue vorbereitete Änderungen gelten 30 Minuten ab Erstellung, ohne gleitende Verlängerung. Bestehende kürzere Fristen werden nicht nachträglich verlängert. Textimporte, Dateien, Benutzer und Netzwerkeinstellungen werden dadurch nicht freigegeben. [Einrichtung und Ablauf](KI-und-Assistenzzugriff.md).

### Braucht das gesamte Plugin nun WordPress 6.9 und PHP 8.2?

Nein. Diese Voraussetzungen gelten nur für den optionalen Assistenzzugriff. Daily Scripture bleibt ab WordPress 6.6 und PHP 8.1 nutzbar; fehlt die Zusatzvoraussetzung, erklärt der Admin die pausierte Funktion.


## Tageslesungen – kurz erklärt

- **Zwei englische Bibeln:** BSB und WEB British sind optionale lokale Vollbibeln, zusätzlich zu vier deutschen Ausgaben. Sie sind keine englischen Losungenpakete.
- **Eine Tagesstelle, zwei Ausgaben:** AO Lab wählt eine Stelle pro Tag. Die beiden Dashboard-Slots zeigen diese in verschiedenen Übersetzungen; identische Ausgaben erscheinen einmal. Wiederholte vollständige Lizenzhinweise werden innerhalb des Widgets zusammengefasst.
- **Parallele Jahrespakete:** Deutsche und englische Bible-2.0-Ausgaben desselben Jahres können nebeneinander installiert sein. Ersetzen und Löschen betreffen nur die gewählte Ausgabe.
- **Seitensprache:** Polylang/WPML sind optional. Die automatische Wahl verwendet ausdrücklich zugeordnete Ausgaben; feste Ausgaben bleiben möglich. Es gibt keine automatische Textübersetzung.
- **Herrnhuter Losungen:** Die Quelle „Die Losungen“ bezeichnet die Herrnhuter Losungen. Originalwortlaut, Verspaar und Quellenrechte bleiben erhalten. Ein englischer Losungen-Download wird nicht angeboten.

## Themen

- [Einstieg](#einstieg)
- [Jahresdaten und Downloads](#jahresdaten-und-downloads)
- [Bibelausgaben und Quellenhinweise](#bibelausgaben-und-quellenhinweise)
- [Layouts und Schrift](#layouts-und-schrift)
- [Editoren, Links und Dashboard](#editoren-links-und-dashboard)
- [Sicherung und gespeicherte Daten](#sicherung-und-gespeicherte-daten)
- [Updates und Fehlersuche](#updates-und-fehlersuche)

- [Sprachen und AO-Lab-Tagesvers](#sprachen-und-ao-lab-tagesvers)

## Einstieg

### Was brauche ich?

WordPress ab 6.6, PHP ab 8.1 und DOM/XML. ZIP-Importe benötigen ZipArchive. Das Plugin funktioniert ohne Page Builder.

### Wer darf Quellen und Einstellungen verwalten?

Die Verwaltungsseiten setzen die WordPress-Berechtigung manage_options voraus, die normalerweise Administratoren haben. Die Leseeinstellungen im Dashboard sind persönlich.

### Welche Ausgabe soll ich wählen?

Daily Scripture zeigt die offiziellen Tagesverse. Bibelstelle · Daily Scripture gibt eine selbst gewählte Stelle aus einer installierten Bibelausgabe aus.

### Sind Texte bereits installiert?

Nein. Beginne mit einem Jahrespaket unter Datenquellen oder einer Ausgabe unter Bibelbibliothek. Das Plugin-ZIP enthält Software und Dokumentation, keine Bibeltexte.

### Kann ich Multisite verwenden?

Daily Scripture enthält Library 1.3.0 mit versionsabhängiger Netzwerkfreigabe und geprüfter Übergabe bei erstmaliger Aktivierung neben einer älteren Library. Website-Daten bleiben getrennt; das Network-Admin-Widget verwendet die gewählte Bezugswebsite.

## Jahresdaten und Downloads

### Brauchen manuelle Importe einen Loopback- oder Ordnerzugriffstest?

Nein. Downloads und manuelle Importe funktionieren unabhängig von Loopback-Anfragen. Dateiprüfung, Berechtigungen/Nonces und die lokale Speicherabsicherung bleiben erhalten. [Ordner- und Importschutz](Jahrespakete.md#lokaler-ordner--und-importschutz).

### Importiert die Verfügbarkeitsprüfung schon etwas?

Nein. Sie listet verfügbare Quellenpakete. Wähle das Paket und starte Download beziehungsweise Import selbst.

### Was tun, wenn ein Download nicht verfügbar ist?

Prüfe die Quelle später erneut oder lade ihr verlinktes Originalpaket manuell hoch. Lass TLS- oder Verbindungsfehler beim Hosting prüfen, statt Zertifikatsprüfungen abzuschalten.

### Kann ich ein installiertes Jahr ersetzen?

Ja, mit ausdrücklich gewähltem Ersetzen. Das neue Jahr wird geprüft, bevor es vorhandene Daten ersetzt; bei fehlgeschlagener Prüfung bleiben die bisherigen Dateien erhalten.

### Was passiert zum Jahreswechsel?

Das aktive Jahr folgt der WordPress-Zeitzone. Installiere das nächste Paket vorher. Fehlende Daten führen zu einem Hinweis; alte Verse werden nicht stillschweigend weiterverwendet.

### Kann ich jedes Losungen-Jahr installieren?

Import und Anzeige sind auf Vorjahr, laufendes Jahr und Folgejahr begrenzt. Jahrespakete müssen das volle Jahr und vollständige Tagespaare enthalten.

## Bibelausgaben und Quellenhinweise

### Welche Ausgaben werden unterstützt?

Luther 1912, unrevidierte Elberfelder 1905, Menge 1939, Schlachter 1951, Berean Standard Bible (Englisch) und World English Bible British Edition (Englisch). Installiere sie einzeln aus den in der Bibliothek aufgeführten geprüften Quellen.

### Sind alle Bibelausgaben gemeinfrei?

Nein. Die geprüften Luther-, Elberfelder-, Menge-, BSB- und WEB-Quellen sind als gemeinfrei ausgewiesen. Die verwendete Schlachter-1951-Quelle steht unter CC BY 4.0; Namensnennung und Lizenzlink bleiben erhalten.

### Übersetzt die Wahl einer Bibelausgabe die Losungen neu?

Nein. Offizielle Tagesverse bleiben unverändert und als Paar erhalten. Die lokale Übersetzung gilt nur für unabhängig ausgewählte Bibelstellen.

### Warum kann eine Versnummer fehlen?

Die Verszählung unterscheidet sich je Ausgabe. Menge fasst Hesekiel 33,14–15 zusammen; wähle beide gemeinsam. Die Schlachter-Datei hat bei Matthäus 21,44 keinen Text und danach eine abweichende Zählung. Die Quellenzählung bleibt erhalten.

### Darf ich die Copyright-Hinweise entfernen?

Lass die Hinweise der jeweiligen Quelle zugänglich. Bible 2.0 kann ausführliche Angaben im Dialog zeigen, ohne JavaScript aufklappbar. Die Softwarelizenz ersetzt nicht die Nutzungsbedingungen der Texte.

### Wie verwende ich englische Bibelausgaben?

Die Bibelbibliothek bietet neben vier deutschen Ausgaben jetzt **Berean Standard Bible (BSB)** und **World English Bible – British Edition**. Beide englischen Texte sind gemeinfrei; der WEB-Name bezeichnet die unveränderte Quellausgabe. Installiere die gewünschte Ausgabe unter **Daily Scripture → Bibelbibliothek**. Bibeltexte werden nur auf Anforderung heruntergeladen und sind nicht im Plugin enthalten. Konto oder API-Schlüssel sind nicht erforderlich.

Wähle die installierte Ausgabe im Vers-Shortcode, Block, Builder-Element oder in einer Dashboard-Lesung. Die Oberfläche folgt deiner WordPress-Sprache; englische Bibeltexte bleiben Englisch und verwenden Angaben wie **John 3:16**. Bestehende deutsche Lesungen und gespeicherte Einstellungen bleiben erhalten. Offizielle Losungen und Bibel-2.0-Tageslesungen bleiben eigenständig und werden nicht übersetzt.

Beispiele: `[daily_scripture_passage translation="bsb-2026" book="JOH" chapter="3" from="16" to="17"]` und `[daily_scripture_passage translation="webbritish-2020" book="PSA" chapter="23" from="1" to="6"]`.

Einige Versnummern fehlen in den englischen Quelldateien oder haben dort keinen Text. Das Plugin erhält Nummerierung und Wortlaut. Eine Auswahl mit einer solchen Stelle zeigt einen Hinweis, statt Verse stillschweigend zu überspringen oder aus einer anderen Ausgabe zu ergänzen. Bibleserver bietet zusätzlich ESV, NIV und KJV als **reine externe Verweisziele** an; das Verweisziel ist von der lokalen Ausgabe unabhängig.

Quellen und Nutzungsbedingungen: [BSB](https://berean.bible/terms.htm), [WEB British](https://ebible.org/engwebpb/copyright.htm). Die Namensnennung gemäß CC BY 4.0 für Schlachter 1951 bleibt davon unberührt.

[Plugin-Website](https://deckerwebplugins.com/de/plugins/daily-scripture/)

## Layouts und Schrift

### Wie beginne ich bei den Schriftgrößen?

Wähle ein Layout und passe dann die Gesamtskala an. Bei 100 % gelten standardmäßig 28 px für Überschriften, 22 px für Verse, 18 px für Bibelstellen, 16 px für das Datum und 14 px für Zusatzhinweise.

### Welche Layouts gibt es?

Karte, Schlicht, Akzentleiste, Lesespalten, Leseblatt, Titelband, Kontur, Geteilte Verse, Journal und Ruhepol. Die Auswahlkarten zeigen ihren Aufbau; kompakte Abstände lassen sich zusätzlich wählen.

### Kann ich CSS-Variablen von Bricks oder Core Framework nutzen?

Ja, wenn sie auf der angezeigten Seite vorhanden sind und eine Schriftgröße ergeben. Nutze einen Ersatzwert wie var(--text-xxl, 28px). Die abgeschirmte Adminvorschau verwendet diesen Ersatzwert.

### Sind relative Einheiten automatisch responsiv?

em, rem und % beziehen sich auf ihren Schriftkontext, nicht automatisch auf Geräte-Breakpoints. Nutze eine responsive CSS-Variable oder die responsiven Builder-Regler für breitenabhängige Größen.

### Warum weicht die Website von der Vorschau ab?

Die Vorschau ist von Theme-CSS und externen Variablen getrennt. Prüfe Theme- und Builder-Regeln, Element-Einstellungen und Caches. Die strenge Abstands-Simulation hilft, bildet aber nicht jedes Theme nach.

## Editoren, Links und Dashboard

### Wo sind die Gutenberg-Einstellungen?

Wähle den Block und öffne die Block-Seitenleiste. Auf der Arbeitsfläche erscheint eine serverseitige Vorschau mit installierten lokalen Daten; jeder Block kann gespeicherte Vorgaben überschreiben.

### Können Elementor und Bricks eigene Stile verwenden?

Ja. Native Regler bestimmen Typografie, Farben, Rahmen und Abstände einschließlich responsiver Werte. Leere Regler übernehmen die Plugin-Vorgaben.

### Wie ändere ich Überschriften und Datum?

Lege Quellenüberschriften in den Haupteinstellungen fest; Blöcke und Builder-Elemente können sie überschreiben. Ein leeres Datumsformat folgt WordPress. Bible 2.0 verwendet auf deutschen Websites Das Wort für heute, sonst The Word for Today.

### Wie wird das Dashboard kompakter?

Wähle im Widget unter Ansicht anpassen kompakte Abstände und eine Versgröße von 14, 16 oder 18 px. Die Auswahl gilt pro Benutzer und Website und verändert das Frontend nicht.

### Liefert Bibleserver die angezeigten Texte?

Nein. Bibelstellen verlinken auf Bibleserver. Die Zielübersetzung ist unabhängig einstellbar und verändert den lokalen Text nicht.

## Sicherung und gespeicherte Daten

### Müssen die Textordner zum Lesen beschreibbar sein?

Nein. Vorhandene gültige und lesbare Dateien werden ohne zusätzliche Schreibvorgänge gelesen. Für Import, Ersetzen und Löschen werden weiterhin passende Dateisystemrechte benötigt. Schreibrechte werden nicht automatisch aufgeweitet.

### Was enthalten JSON-Exporte?

Die gespeicherte Gestaltung oder alle Plugin-Website-Einstellungen. Texte, Jahrespakete, persönliche Widget-Werte und Builder-Stile sind ausgeschlossen. Ungespeicherte Formularänderungen werden nicht exportiert.

### Wann gilt ein Einstellungsimport?

Nachdem du die importierten Werte im Formular geprüft und gespeichert hast. Der JSON-Import allein verändert die gespeicherte Gestaltung nicht.

### Wo liegen Jahresdaten und Bibeltexte?

Unter wp-content/uploads/daily-scripture/: data/herrnhuter/YYYY.json.php, data/bible2/YYYY.json.php und bibles/UEBERSETZUNG.json.php. Die Anleitung nennt die genauen Dateinamen jeder Ausgabe.

### Löscht Deaktivieren meine Texte?

Nein. Deaktivieren erhält Texte und Einstellungen. Deinstallieren bereinigt temporäre Caches und geplante Prüfungen. Einstellungen, persönliche Widget-Werte und Texte bleiben standardmäßig erhalten. Die Löschoption einer Website entfernt ihre Einstellungen, persönlichen Werte und bekannten Textdateien. Beim Entfernen des Plugins gilt die Entscheidung jeder Website einzeln; fremde Daten bleiben unberührt.

### Genügt JSON als vollständiges Backup?

Nein. Sichere auch die WordPress-Datenbank, den lokalen Textordner und gegebenenfalls Builder-Vorlagen mit deinem normalen Backupsystem. JSON erleichtert den Einstellungstransfer.

## Updates und Fehlersuche

### Wie installiere ich ein Update?

Bei aktivem Plugin erscheinen öffentliche GitHub-Releases unter Plugins oder Dashboard → Aktualisierungen. Ein zusätzliches Updater-Plugin ist nicht nötig. Das Release-ZIP lässt sich auch manuell installieren.

### Warum wird die neue Version noch nicht angeboten?

Erfolgreiche Metadatenprüfungen werden 30 Minuten, Fehler 10 Minuten zwischengespeichert. Prüfe später erneut. Entwürfe und GitHub-Vorabversionen werden ausgeschlossen; Hosting-Beschränkungen können GitHub blockieren.

### Werden automatische Updates für mich aktiviert?

Nein. Du entscheidest, ob WordPress Updates automatisch installieren soll. Der eingebaute Updater liefert Updateinformationen und das Paket.

### Warum funktioniert eine Gutenberg-Vorschau nicht?

Lade den Editor neu und leere nach Updates betroffene Browser- oder Builder-Caches. Prüfe, ob die gewählten Textdaten installiert sind. Bleibt der Fehler, melde die genaue Fehlermeldung und Schritte zum Nachstellen ohne Zugangsdaten.

### Was gehört in eine hilfreiche Fehlermeldung?

Plugin-, WordPress- und PHP-Version, Editor und Theme, betroffene Quelle/Jahr oder Bibelstelle, erwartetes und tatsächliches Ergebnis und nachvollziehbare Schritte. Screenshots helfen; Passwörter, Lizenzschlüssel und private Kundendaten gehören nicht hinein.

## Wie wähle ich Widget-Lesungen und ihre Website?

Lege unter **Daily Scripture → Dashboard** die angebotenen Lesungen fest: Die Losungen, Bible 2.0 und bis zu sechs Bibelstellen aus lokal installierten Ausgaben (bis zu 50 Verse innerhalb eines Kapitels). Speichere die Website-Einstellungen und öffne im Widget **Ansicht anpassen**. Wähle eine oder mehrere Lesungen und ändere ihre Reihenfolge mit **Nach oben / Nach unten**. Ohne JavaScript stehen Positionsfelder bereit. Ohne eingerichtete Lesungen erscheint ein zurückhaltender Hinweis; fehlende Jahresdaten oder Bibelausgaben werden je Lesung angezeigt. Persönliche Auswahl und Reihenfolge ändern die öffentliche Ausgabe nicht. Vollständige JSON-Sicherungen enthalten die Lesungsdefinitionen; reine Designs und ältere Sicherungen lassen sie unverändert. Installiere benötigte Ausgaben auf der Zielwebsite, bevor du importierte Bibelstellen speicherst.

Das Network-Admin-Widget verwendet eine persönlich gewählte aktive Website des aktuellen Netzwerks und nennt diese sichtbar. Ist nur die Hauptwebsite aktiv, wird sie automatisch verwendet. Bei mehreren aktiven Websites oder Netzwerkaktivierung kannst du die Bezugswebsite wählen: Speichere nach dem Wechsel einmal, um deren Lesungen zu laden, und triff danach deine persönliche Auswahl. Ist die bisherige Website nicht mehr verfügbar, folgt ein Hinweis und eine Ersatzwebsite. Das Widget steht im Network Admin bei Aktivierung auf der Hauptwebsite oder im Netzwerk bereit; eine ausschließliche Unterwebsite-Aktivierung lädt es dort nicht. Der Website-Widget-Schalter betrifft das Dashboard dieser Website; die Netzwerk-Leseansicht ist unabhängig. Die Website-Auswahl wird in Gruppen von 50 angeboten. Es entsteht keine zusätzliche Netzwerk-Bibeltextdatenhaltung.

Farben wählst du über den modernen WordPress-Farbwähler in einem WordPress-Modal; direkte Hex-Eingabe und geerbte Textfarben bleiben möglich. Änderungen werden erst mit dem Speichern der Einstellungen wirksam.

Netzwerkweit aktivieren unter **Network Admin → Plugins → Daily Scripture → Netzwerkweit aktivieren**. Die Daten jeder Website bleiben getrennt.

## Warum scheitert der Losungen-Abruf, obwohl der Download im Browser funktioniert?

Ein Browser kann eine unvollständige Zertifikatskette des Anbieters aus seinem Cache oder durch Nachladen ergänzen. Server-Abrufe können dieselbe Kette ablehnen. Bei einem fehlenden Aussteller wiederholt Daily Scripture den Abruf seiner freigegebenen Losungen-Endpunkte einmal mit offiziellen mitgelieferten Zwischenzertifikaten, die gegen die WordPress-Vertrauensanker geprüft werden. Die HTTPS-Prüfung bleibt aktiv; es wird kein externer Zertifikatsdienst angesprochen. Die temporäre Zertifikatsdatei wird anschließend gelöscht. Ist keine sichere Prüfung möglich, bleibt der manuelle Upload verfügbar.

## Jahresübersicht, Diagnose und Vorschau

### Was zeigen Jahresübersicht und Download-Diagnose?

Die Jahresübersicht liest lokale Daten und die letzte Quellenprüfung. Sie startet keinen Download und behandelt fehlende optionale Quellen als Information. Bei Downloadproblemen stehen unter „Technische Details“ kopierbare, bereinigte Fehlercodes bereit; rohe Servermeldungen und Zugangsdaten bleiben draußen.

### Ändert ein anderes Vorschaudatum meine Website?

Nein. Heute, morgen und frei gewählte Termine gelten nur für die Vorschau. Für morgen und andere gewählte Daten müssen die lokalen Jahresdaten vorhanden sein; andernfalls erscheint ein Hinweis. Gespeicherte Einstellungen, Jahresdateien und die öffentliche Ausgabe bleiben unverändert.

Losungen-Einleitungen mit führenden `/…:/`-Markierungen werden kursiv und ohne sichtbare Schrägstriche dargestellt; Wortlaut und gespeicherte Originaldaten bleiben erhalten. Unter **Hilfe → Support-Diagnose** lässt sich ein lokaler technischer Bericht kopieren. Dieselben Angaben stehen unter **Werkzeuge → Website-Zustand → Bericht**: Komponentenstand, Betriebsmodus, Erweiterungen, Jahresbestände und sichere Codes noch zwischengespeicherter Quellenprüfungen. Kein neuer Abruf und kein automatischer Versand. Seit WordPress 6.9 führt die native Befehlspalette automatisch zu den zugänglichen Plugin-Menüs; zusätzliche Daily-Scripture-Befehle sind nicht registriert. In WordPress 6.6–6.8 bleiben die regulären Plugin-Menüs verfügbar.

## Sprachen und AO-Lab-Tagesvers

### Können deutsche und englische Jahrespakete nebeneinander bestehen?

Ja. Bible-2.0-Ausgaben desselben Jahres werden unabhängig gespeichert. Ersetzen oder Löschen einer Ausgabe lässt die andere unverändert. Installiere unterstützte Originalpakete und ordne dann unter **Datenquellen → Jahresausgaben und Seitensprachen** ausdrücklich die deutsche und englische Ausgabe zu. Ältere Pakete ohne Sprachangabe benötigen eine ausdrückliche Zuordnung. [Jahrespakete](Jahrespakete.md).

### Wie wählen Polylang und WPML die Sprache der Lesung?

Wähle im Block **Seitensprache verwenden** oder im Shortcode `edition_bible2="auto"`. Die deutsche Seite verwendet die deutsche Zuordnung und ihre englische Übersetzung die englische. Feste Ausgaben und zwei getrennte Sprachblöcke bleiben möglich. Bei fehlender Zuordnung erscheint ein Hinweis statt eines Textes in einer anderen Sprache. Beide Plugins sind optional; Bibeltexte werden nicht automatisch übersetzt. Ohne eines der Plugins gilt für die automatische Wahl die Website-Sprache. [Einrichtung und geprüfter Umfang](Mehrsprachige-Seiten.md).

### Braucht AO Lab ein Jahrespaket oder eine tägliche Verbindung?

Nein. Die lokale Auswahl verwendet eine von 750 Stellen und liest den unveränderten Text aus einer installierten Bibelausgabe. Installiere eine Bibel und wähle unter **Datenquellen → Tagesvers · AO Lab** eine Standardausgabe sowie bei Bedarf deutsche/englische Zuordnungen. Wähle die Quelle anschließend im Block, Shortcode oder Builder. [Bibelbibliothek und AO Lab](Bibelbibliothek-und-Tagesvers.md).

### Warum zeigen die beiden AO-Lab-Dashboard-Ausgaben dieselbe Stelle?

AO Lab wählt **eine Stelle pro Tag**. Die beiden Plätze zeigen sie in unterschiedlichen Übersetzungen, zum Beispiel Luther 1912 und BSB. Identische Ausgaben erscheinen nur einmal. Vollständige wiederholte Bibelnachweise und der Auswahlhinweis werden im Widget zusammengefasst; einzelne Blöcke behalten ihre eigenen Nachweise. Die Überschrift stellst du unter **Lesungen & Bibelstellen → Quellen & Tageslesungen** ein; Blöcke und Builder können sie überschreiben.

### Kann ich ein englisches Losungenpaket hochladen?

Ein englischer Losungen-Download oder freigegebenes englisches Paket wird nicht angeboten. Die ausgabenbezogene Speicherung erteilt keine Textrechte. Verwende nur unterstützte Originalpakete, deren Bedingungen die beabsichtigte Nutzung erlauben. Die englischen Bibeln BSB und WEB British sind eigene Quellen, keine Übersetzungen der Herrnhuter Losungen. [Sprachen und Quellengrenzen](Mehrsprachige-Seiten.md).

## Bibelstellen und Vorschau

### Ändert die automatische Verlinkung meine gespeicherten Texte?

Nein. Sie verlinkt geeignete Referenzen erst bei der Ausgabe von Beiträgen und Seiten, bleibt zunächst ausgeschaltet und lässt sich pro Beitrag oder Textbereich ausschließen. Die Vorschau nutzt installierte Bibelausgaben dieser Website. Siehe [Bibelstellen und Vorschau](Bibelstellen-und-Vorschau.md).

## Assistenzzugriff

Die optionale kontogebundene Einstellungsanbindung erklärt [KI- und Assistenzzugriff](KI-und-Assistenzzugriff.md). Lesen, Vorschau und Schreiben sind getrennt freizugeben; Zugriffsfreigaben und Textdateien lassen sich darüber nicht ändern.
