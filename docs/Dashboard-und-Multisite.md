# Dashboard und Multisite · Daily Scripture 1.3.0

[Anleitung](Deutsch.md) · [FAQ](FAQ-Deutsch.md) · [English](Dashboard-and-Multisite.md)

![Verfügbare Dashboard-Lesungen im eigenen Einstellungsbereich](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/dashboard-settings-de.png)

![Eine Tagesstelle in zwei Bibelausgaben](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/dashboard-de.png)

Das Widget zeigt dieselbe AO-Lab-Stelle auf Deutsch und Englisch, mit zusammengefassten Quellenhinweisen.

Im Dashboard wählt jeder Benutzer unter **Ansicht anpassen** seine eigene Versgröße (14, 16 oder 18 px), Abstände und Darstellung. Diese Auswahl gilt nur für ihn auf der jeweiligen Website. Quellenüberschriften und Datumsformat folgen den Website-Einstellungen; die Farben greifen den persönlichen WordPress-Admin-Akzent auf. Die Admin-Vorschau zeigt diese Farbumgebung, nicht die persönlichen Leseeinstellungen des Widgets.

Die Standardüberschrift lautet **Die Losungen** beziehungsweise auf deutschsprachigen Websites **Das Wort für heute**. Auf englischsprachigen Websites verwendet Bible 2.0 **The Word for Today**. Eigene globale Überschriften gelten auch im Dashboard; Blöcke und Builder-Elemente können sie überschreiben. Ein leeres Datumsformat übernimmt WordPress.



Zusätzlich sind sechs Jahreslesungen mit fester Ausgabe und zwei AO-Lab-Ausgaben derselben Tagesstelle verfügbar. Identische AO-Ausgaben erscheinen einmal; unterschiedliche deutsche/englische Übersetzungen bleiben parallel erhalten.

## Persönliche Lesungen

Lege unter **Daily Scripture → Dashboard** die angebotenen Lesungen fest: Die Losungen, Bible 2.0 und bis zu sechs Bibelstellen aus lokal installierten Ausgaben (bis zu 50 Verse innerhalb eines Kapitels). Speichere die Website-Einstellungen und öffne im Widget **Ansicht anpassen**. Wähle eine oder mehrere Lesungen und ändere ihre Reihenfolge mit **Nach oben / Nach unten**. Ohne JavaScript stehen Positionsfelder bereit. Ohne eingerichtete Lesungen erscheint ein zurückhaltender Hinweis; fehlende Jahresdaten oder Bibelausgaben werden je Lesung angezeigt. Persönliche Auswahl und Reihenfolge ändern die öffentliche Ausgabe nicht. Vollständige JSON-Sicherungen enthalten die Lesungsdefinitionen; reine Designs und ältere Sicherungen lassen sie unverändert. Installiere benötigte Ausgaben auf der Zielwebsite, bevor du importierte Bibelstellen speicherst.

Das Network-Admin-Widget verwendet eine persönlich gewählte aktive Website des aktuellen Netzwerks und nennt diese sichtbar. Ist nur die Hauptwebsite aktiv, wird sie automatisch verwendet. Bei mehreren aktiven Websites oder Netzwerkaktivierung kannst du die Bezugswebsite wählen: Speichere nach dem Wechsel einmal, um deren Lesungen zu laden, und triff danach deine persönliche Auswahl. Ist die bisherige Website nicht mehr verfügbar, folgt ein Hinweis und eine Ersatzwebsite. Das Widget steht im Network Admin bei Aktivierung auf der Hauptwebsite oder im Netzwerk bereit; eine ausschließliche Unterwebsite-Aktivierung lädt es dort nicht. Der Website-Widget-Schalter betrifft das Dashboard dieser Website; die Netzwerk-Leseansicht ist unabhängig. Die Website-Auswahl wird in Gruppen von 50 angeboten. Es entsteht keine zusätzliche Netzwerk-Bibeltextdatenhaltung.

Farben wählst du über den modernen WordPress-Farbwähler in einem WordPress-Modal; direkte Hex-Eingabe und geerbte Textfarben bleiben möglich. Änderungen werden erst mit dem Speichern der Einstellungen wirksam.


Falls ein älterer Library-Katalog die Karte bei der ersten Netzwerkaktivierung noch sperrt, öffne **Network Admin → Plugins → Daily Scripture → Netzwerkweit aktivieren**. Dabei übernimmt die neue Library. Hosts mit Library 1.2.0 bieten die Aktivierung direkt im Katalog an.
