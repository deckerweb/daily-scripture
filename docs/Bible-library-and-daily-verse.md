# Bible library and AO Lab daily verse · Daily Scripture 1.3.0

[User guide](English.md) · [FAQ](FAQ-English.md) · [Deutsch](Bibelbibliothek-und-Tagesvers.md)

![BSB and WEB British in the Bible library](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/bibles-en.png)

Install either English Bible separately; daily readings and interface language remain independent.

## Reading existing text files

Installed editions are read without creating storage directories or additional protection files. Readable text remains available in write-protected DS parents. Imports and replacement still need write access and retain local storage safeguards.

## Local folder and import security

Daily Scripture keeps its file-based storage under `wp-content/uploads/daily-scripture/`, with separate website directories in Multisite. **Downloads and manual imports do not require loopback requests, a web-access test or a confirmation to bypass such a test.**

The plugin creates Apache/IIS deny files and empty indexes in its own directory tree; existing host rules are preserved. Normal WordPress upload folders outside the Daily Scripture subtree are not changed. Persistent text files retain the PHP exit prefix and are decoded as JSON data, never included or evaluated. Imports validate source, size, format and complete records. Archives are not extracted: only the expected text entry is read. Arbitrary filenames, executable uploads, traversal paths and symbolic links cannot choose a storage destination. Temporary binary files are created exclusively and removed after processing; validated data replaces existing files atomically.

These safeguards protect the plugin's own write/read paths; they do not certify every hosting configuration. Nginx ignores `.htaccess`; an optional host-level deny rule can additionally prevent direct downloads of complete collections. For the usual content path, the host can adapt:

```nginx
location ^~ /wp-content/uploads/daily-scripture/ {
    deny all;
}
```

Keep PHP/upload handling and public backup/CDN mappings configured appropriately. Direct readability of a text file is distinct from executable-code injection. Source-specific usage rights remain applicable. No encryption, database relocation or automatic server configuration changes are introduced.

## Bible library and sources

Full Bible texts and annual packages are **not bundled in the plugin ZIP**. The library accepts the linked text editions verified by their fingerprints. Other revisions require a new source review. Each import includes 66 books, without additional Apocrypha or editorial headings.

| Edition | Text source | Designation of the edition used |
| --- | --- | --- |
| Luther 1912 | [eBible](https://ebible.org/bible/details.php?id=deu1912) | Public domain |
| Elberfelder 1905, unrevised | [eBible](https://ebible.org/bible/details.php?id=deuelo) | Public domain |
| Menge 1939 | [Zefania text package](https://sourceforge.net/projects/zefania-sharp/files/Bibles/GER/Menge-Bibel/) | Public domain; supporting references in the library |
| Schlachter 1951 | [eBible](https://ebible.org/deu1951/copyright.htm) | CC BY 4.0, with attribution and license link |
| Berean Standard Bible (BSB) | [eBible](https://ebible.org/bible/details.php?id=engbsb) | Public domain · English |
| World English Bible British Edition | [eBible](https://ebible.org/engwebpb/copyright.htm) | Public domain · British English |

Verse numbering can vary. The Menge file combines Ezekiel 33:14–15; select both verses together. The Schlachter file has no text at Matthew 21:44 and uses different subsequent verse numbers. Daily Scripture preserves the source file's text and numbering and provides a notice for affected selections.

Official daily sources remain independent of this library. Losung and Lehrtext are shown together, unchanged. Losungen import and display are limited to the previous, current and next year. Observe the [Losungen terms](https://www.losungen.de/digital/nutzungsbedingungen/). Bible 2.0 is subject to its [project terms](https://bible2.net/en/copyright) and the notices of the selected Bible edition. Complete imported license information remains accessible through expandable content or a dialog, including without JavaScript.

Bibleserver is used solely as an external link destination. No texts are retrieved from it, and the selected target translation does not alter the displayed verse text.

### English Bible editions

The Bible library offers **Berean Standard Bible (BSB)** and **World English Bible – British Edition** alongside the four German editions. Both English texts are public domain; the WEB name identifies the unchanged source edition. Install an edition under **Daily Scripture → Bible library**. Bible texts are downloaded only on request and are not bundled with the plugin. No account or API key is required.

Select the installed edition in a passage shortcode, block, builder element or dashboard reading. The interface follows your WordPress language; English Bible text stays English and uses references such as **John 3:16**. Existing German readings and saved choices stay unchanged. Official Losungen and Bible 2.0 daily readings remain separate and are not translated.

Examples: `[daily_scripture_passage translation="bsb-2026" book="JOH" chapter="3" from="16" to="17"]` and `[daily_scripture_passage translation="webbritish-2020" book="PSA" chapter="23" from="1" to="6"]`.

Some verse numbers are absent or empty in the original English files. The plugin preserves their numbering and wording. A passage containing such a position shows a notice instead of silently skipping or borrowing a verse. Bibleserver now also offers ESV, NIV and KJV as **external link destinations only**; the selected link destination is independent of the local edition.

Sources and terms: [BSB](https://berean.bible/terms.htm), [WEB British](https://ebible.org/engwebpb/copyright.htm). These permissions do not change the CC BY 4.0 attribution requirements of Schlachter 1951.

[Plugin website](https://deckerwebplugins.com/en/plugins/daily-scripture/)

### Verse of the Day · AO Lab

A separate daily source selects a reference from AO Lab’s 750 candidates and displays the **unchanged text from your chosen local Bible edition**. This is independent of the official Losungen pair and Bible 2.0. The small reference snapshot is bundled locally; Bible texts remain separate downloads. No account, API key, daily provider request or annual package import is required for this source.

1. Install the Bible editions you want under **Daily Scripture → Bible library**.
2. Under **Data sources → Verse of the Day · AO Lab**, choose a default edition and optional German/English page assignments. You may prepare choices before installation; unavailable texts show a notice.
3. In the existing Daily Scripture block, choose **Verse of the Day · AO Lab** as the source. Select a fixed Bible edition, the configured default, or **Use page language**. Polylang/WPML pages use the explicit German/English assignments; without either plugin, the website language applies. Missing assignments never fall back to another language.

Shortcodes: `[daily_scripture source="aolab" translation_aolab="auto"]` or `[daily_scripture source="aolab" translation_aolab="bsb-2026"]`. The same source and edition choices are available in the shared builder controls. The design studio can preview today, tomorrow or another date. Existing source defaults do not change automatically; “Die Losungen + Bible 2.0” continues to mean Losungen plus Bible 2.0.

Set its default heading under **Readings & references → Sources & daily readings**. The block, shortcode (`title_aolab`) and builder can override it; an empty value inherits the website setting.

AO Lab selects one Bible passage per day. The two optional **AO Lab daily verse · Edition 1/2** slots show that same passage in different Bible editions, including German and English together. Identical editions appear only once in the widget; complete repeated edition notices and AO Lab selection credits are grouped within that widget. Independent blocks keep their own notices. Users choose their own selection and order. Network Admin uses the selected reference website and its installed editions. These reading definitions travel in the existing settings JSON; the website’s source/default/language assignments must be configured separately on the destination website.

The date follows the website timezone. Selection follows AO Lab’s documented default convention, including its supplied holiday dates. This is a pinned local snapshot, not a live synchronization service; updated reference snapshots are delivered through plugin updates. Reference numbering is matched to the reviewed edition: Menge 1939 has a separate mapping, for example English Isaiah 9:6 becomes Isaiah 9:5 in that edition. Bible wording is not rewritten. Missing, empty or unsupported verse ranges show a notice instead of borrowing another translation.

Selection data and convention: [AO Lab](https://bible.helloao.org/docs/reference/datasets/verse-of-the-day-convention.html), **MIT**, Copyright (c) 2022 AO Lab. [Bundled notice](../resources/licenses/AO-Lab-MIT.txt). Menge coordinate mapping uses the relevant SIL Global libpalaso English-to-Original/BHS data, **MIT**, Copyright (c) 2007–2026 SIL Global; [bundled notice](../resources/licenses/SIL-MIT.txt). These permissions cover the selection/mapping resources, not every Bible translation. Each Bible edition retains its own terms, including Schlachter 1951’s CC BY 4.0 attribution.
