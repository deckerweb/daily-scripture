# Bibelbibliothek und AO-Lab-Tagesvers · Daily Scripture 1.3.0

[Anleitung](Deutsch.md) · [FAQ](FAQ-Deutsch.md) · [English](Bible-library-and-daily-verse.md)

![BSB und WEB British in der Bibelbibliothek](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/bibles-de.png)

Installiere die englischen Bibeln einzeln; Tageslesungen und Oberflächensprache bleiben davon unabhängig.

## Vorhandene Texte lesen

Installierte Ausgaben werden ohne Anlage von Speicherverzeichnissen oder zusätzlichen Schutzdateien gelesen. Lesbare Texte bleiben auch bei schreibgeschützten DS-Elternordnern verfügbar. Importe und Ersetzen benötigen weiterhin Schreibrechte und behalten ihre lokale Speicherabsicherung.

## Lokaler Ordner- und Importschutz

Die dateibasierte Speicherung bleibt unter `wp-content/uploads/daily-scripture/`, in Multisite mit getrennten Website-Verzeichnissen. **Downloads und manuelle Importe benötigen keine Loopback-Anfrage, keinen Webzugriffstest und keine Bestätigung zum Umgehen eines solchen Tests.**

Das Plugin legt Apache-/IIS-Sperrdateien und leere Indexdateien im eigenen Verzeichnisbaum an; vorhandene Serverregeln bleiben erhalten. Andere WordPress-Uploadordner außerhalb des DS-Unterordners werden nicht verändert. Dauerhafte Textdateien behalten den PHP-Abbruchschutz und werden ausschließlich als JSON-Daten gelesen, niemals eingebunden oder ausgeführt. Beim Import werden Quelle, Größe, Format und vollständige Datensätze geprüft. Archive werden nicht entpackt: Nur der erwartete Texteintrag wird gelesen. Beliebige Dateinamen, ausführbare Uploads, Pfadmanipulationen und symbolische Links dürfen kein Speicherziel bestimmen. Temporäre Binärdateien werden exklusiv angelegt und nach Verarbeitung entfernt; geprüfte Daten ersetzen bestehende Dateien atomar.

Diese Maßnahmen sichern die Schreib-/Lesepfade des Plugins ab und zertifizieren nicht jede Hosting-Konfiguration. Nginx wertet `.htaccess` nicht aus; eine optionale Hoster-Sperrregel kann zusätzlich den direkten Download ganzer Sammlungen verhindern. Für den üblichen Content-Pfad kann der Hoster dieses Beispiel anpassen:

```nginx
location ^~ /wp-content/uploads/daily-scripture/ {
    deny all;
}
```

PHP-/Upload-Auslieferung und öffentliche Backup-/CDN-Zuordnungen müssen passend konfiguriert bleiben. Die Lesbarkeit einer Textdatei ist von der Einschleusung ausführbaren Codes zu unterscheiden. Quellenbezogene Nutzungsrechte gelten weiterhin. Es gibt keine Verschlüsselung, Datenbankverlagerung oder automatische Änderung der Serverkonfiguration.

## Bibelbibliothek und Quellen

Volltexte und Jahrespakete werden **nicht im Plugin-ZIP mitgeliefert**. Die Bibliothek akzeptiert die verlinkten, anhand ihres Fingerabdrucks geprüften Textfassungen. Andere Revisionen benötigen eine neue Quellenprüfung. Importiert werden jeweils 66 Bücher ohne zusätzliche Apokryphen und redaktionelle Überschriften.

| Ausgabe | Textquelle | Kennzeichnung der verwendeten Ausgabe |
| --- | --- | --- |
| Luther 1912 | [eBible](https://ebible.org/bible/details.php?id=deu1912) | Gemeinfrei |
| Elberfelder 1905, unrevidiert | [eBible](https://ebible.org/bible/details.php?id=deuelo) | Gemeinfrei |
| Menge 1939 | [Zefania-Textpaket](https://sourceforge.net/projects/zefania-sharp/files/Bibles/GER/Menge-Bibel/) | Gemeinfrei; Nachweise in der Bibelbibliothek |
| Schlachter 1951 | [eBible](https://ebible.org/deu1951/copyright.htm) | CC BY 4.0, mit Namensnennung und Lizenzverknüpfung |
| Berean Standard Bible (BSB) | [eBible](https://ebible.org/bible/details.php?id=engbsb) | Gemeinfrei · Englisch |
| World English Bible British Edition | [eBible](https://ebible.org/engwebpb/copyright.htm) | Gemeinfrei · britisches Englisch |

Verszählungen können abweichen. Die Menge-Datei fasst Hesekiel 33,14–15 zusammen; beide Verse gemeinsam wählen. Die Schlachter-Datei enthält bei Matthäus 21,44 keinen Wortlaut und anschließend abweichende Versnummern. Daily Scripture übernimmt die Quelldatei und weist bei einer betroffenen Auswahl darauf hin.

Die offiziellen Tagesquellen bleiben unabhängig von dieser Bibliothek. Losung und Lehrtext erscheinen unverändert zusammen; Import und Ausgabe der Losungen sind auf Vorjahr, laufendes Jahr und Folgejahr begrenzt. Beachte die [Losungen-Nutzungsbedingungen](https://www.losungen.de/digital/nutzungsbedingungen/). Für Bible 2.0 gelten die [Projektbedingungen](https://bible2.net/en/copyright) sowie die Hinweise der jeweiligen Bibelausgabe. Die vollständigen importierten Lizenzinformationen bleiben über die aufklappbare Anzeige beziehungsweise das Dialogfenster zugänglich, auch ohne JavaScript.

Bibleserver dient ausschließlich als externes Linkziel. Das Plugin lädt dort keine Texte; die gewählte Zielübersetzung ändert nicht den angezeigten Verswortlaut.

### Englische Bibelausgaben

Die Bibelbibliothek bietet neben vier deutschen Ausgaben jetzt **Berean Standard Bible (BSB)** und **World English Bible – British Edition**. Beide englischen Texte sind gemeinfrei; der WEB-Name bezeichnet die unveränderte Quellausgabe. Installiere die gewünschte Ausgabe unter **Daily Scripture → Bibelbibliothek**. Bibeltexte werden nur auf Anforderung heruntergeladen und sind nicht im Plugin enthalten. Konto oder API-Schlüssel sind nicht erforderlich.

Wähle die installierte Ausgabe im Vers-Shortcode, Block, Builder-Element oder in einer Dashboard-Lesung. Die Oberfläche folgt deiner WordPress-Sprache; englische Bibeltexte bleiben Englisch und verwenden Angaben wie **John 3:16**. Bestehende deutsche Lesungen und gespeicherte Einstellungen bleiben erhalten. Offizielle Losungen und Bibel-2.0-Tageslesungen bleiben eigenständig und werden nicht übersetzt.

Beispiele: `[daily_scripture_passage translation="bsb-2026" book="JOH" chapter="3" from="16" to="17"]` und `[daily_scripture_passage translation="webbritish-2020" book="PSA" chapter="23" from="1" to="6"]`.

Einige Versnummern fehlen in den englischen Quelldateien oder haben dort keinen Text. Das Plugin erhält Nummerierung und Wortlaut. Eine Auswahl mit einer solchen Stelle zeigt einen Hinweis, statt Verse stillschweigend zu überspringen oder aus einer anderen Ausgabe zu ergänzen. Bibleserver bietet zusätzlich ESV, NIV und KJV als **reine externe Verweisziele** an; das Verweisziel ist von der lokalen Ausgabe unabhängig.

Quellen und Nutzungsbedingungen: [BSB](https://berean.bible/terms.htm), [WEB British](https://ebible.org/engwebpb/copyright.htm). Die Namensnennung gemäß CC BY 4.0 für Schlachter 1951 bleibt davon unberührt.

[Plugin-Website](https://deckerwebplugins.com/de/plugins/daily-scripture/)

### Tagesvers · AO Lab

Eine eigenständige Tagesquelle wählt eine Stelle aus den 750 AO-Lab-Kandidaten und zeigt den **unveränderten Text aus Deiner gewählten lokalen Bibelausgabe**. Sie ist unabhängig vom offiziellen Losungen-Paar und Bible 2.0. Die kleine Stellenliste ist lokal enthalten; Bibeltexte bleiben separate Downloads. Für diese Quelle brauchst Du weder Konto noch API-Schlüssel, täglichen Anbieterabruf oder Jahrespaket-Import.

1. Installiere die gewünschten Ausgaben unter **Daily Scripture → Bibelbibliothek**.
2. Wähle unter **Datenquellen → Tagesvers · AO Lab** eine Standardausgabe und bei Bedarf die Zuordnungen für deutsche/englische Seiten. Du kannst die Auswahl vor der Installation vorbereiten; bei fehlenden Texten erscheint ein Hinweis.
3. Wähle im vorhandenen Daily-Scripture-Block **Tagesvers · AO Lab** als Quelle. Als Bibelausgabe sind eine feste Ausgabe, die eingestellte Standardausgabe oder **Seitensprache verwenden** möglich. Polylang-/WPML-Seiten verwenden die ausdrückliche deutsche/englische Zuordnung; ohne eines dieser Plugins gilt die Website-Sprache. Ohne passende Zuordnung wird keine andere Sprache eingesetzt.

Shortcodes: `[daily_scripture source="aolab" translation_aolab="auto"]` oder `[daily_scripture source="aolab" translation_aolab="bsb-2026"]`. Dieselbe Quellen- und Ausgabenwahl gibt es in den gemeinsamen Builder-Steuerelementen. Die Gestaltungsvorschau unterstützt heute, morgen und ein anderes Datum. Bestehende Quellenstandards ändern sich nicht automatisch; „Die Losungen + Bible 2.0“ bedeutet weiterhin Losungen plus Bible 2.0.

Die Standardüberschrift stellst du unter **Lesungen & Bibelstellen → Quellen & Tageslesungen** ein. Block, Shortcode (`title_aolab`) und Builder können sie überschreiben; ein leeres Feld übernimmt die Website-Einstellung.

AO Lab wählt eine Bibelstelle pro Tag aus. Die beiden optionalen Lesungen **AO-Lab-Tagesvers · Ausgabe 1/2** zeigen dieselbe Stelle in verschiedenen Bibelausgaben, auch Deutsch und Englisch zusammen. Identische Ausgaben erscheinen im Widget nur einmal. Vollständige wiederholte Bibelnachweise und der AO-Lab-Auswahlhinweis werden innerhalb dieses Widgets zusammengefasst; einzelne Blöcke behalten ihre eigenen Nachweise. Jeder Benutzer wählt Auswahl und Reihenfolge selbst. Der Network Admin nutzt die gewählte Referenz-Website und deren installierte Ausgaben. Die Lesungsdefinitionen sind im bisherigen Einstellungs-JSON enthalten; Quellen-/Standard-/Sprachzuordnungen werden auf der Zielwebsite separat eingerichtet.

Das Datum richtet sich nach der Website-Zeitzone. Die Auswahl folgt dem dokumentierten AO-Lab-Standardverfahren einschließlich der dort vorgegebenen Feiertagstermine. Die Stellenliste ist ein fester lokaler Stand, keine laufende Online-Synchronisierung; aktualisierte Stände kommen mit Plugin-Updates. Die Verszählung wird der geprüften Ausgabe zugeordnet: Menge 1939 verwendet eine separate Tabelle, etwa englisch Jesaja 9:6 → Jesaja 9:5 in dieser Ausgabe. Der Bibelwortlaut wird nicht umgeschrieben. Fehlende, leere oder nicht unterstützte Versbereiche ergeben einen Hinweis statt einer anderen Übersetzung.

Auswahldaten und Verfahren: [AO Lab](https://bible.helloao.org/docs/reference/datasets/verse-of-the-day-convention.html), **MIT**, Copyright (c) 2022 AO Lab. [Mitgelieferter Lizenztext](../resources/licenses/AO-Lab-MIT.txt). Die Menge-Zuordnung verwendet die einschlägigen englischen/Original-BHS-Zähldaten aus SIL Global libpalaso, **MIT**, Copyright (c) 2007–2026 SIL Global; [mitgelieferter Lizenztext](../resources/licenses/SIL-MIT.txt). Diese Freigaben gelten für die Auswahl-/Zuordnungsdaten, nicht pauschal für alle Bibelübersetzungen. Jede Bibelausgabe behält ihre eigenen Bedingungen, einschließlich der CC-BY-4.0-Quellenangaben für Schlachter 1951.
