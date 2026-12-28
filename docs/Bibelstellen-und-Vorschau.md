# Bibelstellen und lokale Vorschau · Daily Scripture

[Anleitung](Deutsch.md) · [FAQ](FAQ-Deutsch.md) · [English](Bible-references-and-previews.md)

![Einstellungen für Lesungen und Bibelstellen](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/references-de.png)


![Lokale Bibelstellen-Vorschau](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/verse-preview-de.png)

## Gezielt aktivieren

Unter **Daily Scripture → Lesungen & Bibelstellen** lassen sich **lokale Bibelstellen-Vorschau** und **automatische Bibelstellen-Links** getrennt aktivieren. Beide bleiben bei neuen Installationen und beim Update zunächst ausgeschaltet. Installiere zuerst die gewählten deutschen und englischen Vorschaubibeln in der **Bibelbibliothek**. Es stehen vier deutsche und zwei englische Ausgaben (Berean Standard Bible und WEB British) zur Verfügung.

Die automatische Verlinkung gilt für den Hauptinhalt von Beiträgen und Seiten, auch übersetzten Seiten. Der Wortlaut bleibt unverändert. Vorhandene Links, Code, Überschriften, Formulare und Daily-Scripture-Ausgaben werden ausgespart. Die Vorschaubibel folgt der Inhaltssprache von Polylang/WPML, sonst der Website-Sprache. Ein Bibelstellen-Block zeigt die ausdrücklich gewählte Ausgabe. Originaltexte der Herrnhuter Losungen oder von Bible 2.0 werden durch die Vorschau niemals ersetzt.

## Vorschau öffnen

Mauszeiger oder Tastaturfokus auf eine Bibelstelle setzen. Die Pfeiltaste nach unten setzt den Fokus in die Vorschau, Escape schließt sie mit Rückkehr zum Link. Auf Touchscreens öffnet der erste Tipp die Vorschau, der zweite folgt dem normalen Bibelstellen-Link. Ein Schließen-Button und ein direkter Link zur externen Website bleiben verfügbar.

Erst beim Öffnen werden Daten von der eigenen Website angefordert. Die Vorschau zeigt höchstens sechs Verse mit vollständigen Quellen- und Lizenzhinweisen; längere Auszüge sind gekennzeichnet. Wiederholtes Öffnen verwendet einen begrenzten Zwischenspeicher im Browser. Es wird keine Bibel automatisch heruntergeladen. Ohne lokale Texte bleibt der normale externe Link nutzbar, ebenso ohne JavaScript.

## Deutsche und englische Eingabe

Beispiele: `Joh 3,16–18`, `John 3:16–18`, `1. Kor 13,4–7` oder `1 Corinthians 13:4–7`. Kapitel und Vers müssen eindeutig angegeben sein. Reine Kapitelangaben, Verslisten und Bereiche über Kapitelgrenzen werden nicht aufgelöst. Eine ausgewählte Bibelstelle kann bis zu 50 Verse innerhalb eines Kapitels enthalten. Die installierte Ausgabe prüft ihre eigene Verszählung; fehlende Verse werden nicht aus anderen Übersetzungen ergänzt.

Im Gutenberg-Block **Bibelstelle · Daily Scripture** die Referenz direkt eingeben und **Bibelstelle übernehmen** wählen. Erst nach erfolgreicher Prüfung werden Buch, Kapitel und Versbereich übernommen. Die strukturierte Auswahl bleibt erhalten.

```text
[daily_scripture_passage reference="Joh 3,16–18" translation="luther-1912" heading_level="h2"]
```

Der Parameter `reference` ersetzt die strukturierten Koordinaten. Tageslesungs- und Bibelstellen-Shortcode unterstützen `heading_level="h2"` bis `h6`. Leer übernimmt die Website-Einstellung, zunächst H3. Die semantische Ebene ist unabhängig von der optischen Schriftgröße. Auch der Tageslesungs-Block und die gemeinsamen Builder-Anzeigeoptionen bieten diese Auswahl.

## Inhalte ausschließen

Im Beitrags-/Seiteneditor unter **Daily Scripture · Bibelstellen** das Kontrollkästchen zum Ausschluss von automatischen Links aktivieren. Für einzelne Bereiche die CSS-Klasse `ds-no-references` in den erweiterten Block-Einstellungen setzen oder `data-ds-no-references` im HTML verwenden. Vorhandene Links werden nie erneut verlinkt. Die Erkennung ist auf 60 Referenzen und 256 KiB gerenderten Inhalt pro Verarbeitung begrenzt; durch HTML-Elemente getrennte Angaben werden nicht zusammengesetzt.

## Datenschutz und externe Links

Die WordPress-Hinweise zur Datenschutzerklärung enthalten einen Textvorschlag zu lokalen Texten, bewussten Anbieterdownloads, Vorschauanfragen und externen Bibelstellen-Links. Passe ihn an Hosting und aktivierte Dienste an. Externe Links behalten die eigene Bibleserver-Übersetzungseinstellung; die Vorschau benennt die tatsächlich gezeigte lokale Ausgabe. Ein Link aktiviert weder eine Newsletter-Anmeldung noch zusätzliches Tracking.
