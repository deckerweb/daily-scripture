# FAQ by topic

[English](English.md) · [Deutsch](FAQ-Deutsch.md) · [Home](Home.md)

Daily Scripture adds daily readings, selected Bible passages and personal dashboard widgets to your WordPress website. Choose your sources, shape the design and display readings with Gutenberg, shortcodes, Elementor or Bricks. Website features also work in Multisite, with an additional Network Admin reading view.

## New in 1.3.0

### How do I enable Bible reference previews?

Enable local previews and automatic linking separately under **Readings & references**. Both start disabled. Install the selected German or English Bible edition first. Without available local text, the ordinary external link remains usable. [Interaction and exclusions](Bible-references-and-previews.md).

### Can assistants immediately change settings?

No. The seven grants under **Settings & backup** start disabled and apply only to your account on this website. Reading, previewing, preparing and applying remain separate; the future uninstall policy requires additional explicit confirmation. New prepared changes last 30 minutes from creation, without sliding renewal. Existing shorter deadlines are not extended retroactively. Text imports, files, users and network settings are not granted by this feature. [Setup and workflow](AI-and-assistant-access.md).

### Does the whole plugin now require WordPress 6.9 and PHP 8.2?

No. These requirements apply only to optional assistant access. Daily Scripture still works with WordPress 6.6 and PHP 8.1; the admin explains when the optional feature is unavailable.


## Daily readings – quick answers

- **Two English Bibles:** BSB and WEB British are optional local full Bibles alongside four German editions, not English Losungen packages.
- **One daily passage, two editions:** AO Lab selects one reference per day. The two dashboard slots display it in different translations; identical editions appear once. Complete repeated notices are grouped within the widget.
- **Parallel annual packages:** German and English Bible 2.0 editions of the same year coexist. Replacement and deletion affect only the selected edition.
- **Page language:** Polylang/WPML are optional. Automatic selection uses explicit edition assignments; fixed editions remain possible. Bible texts are never automatically translated.
- **Herrnhuter Losungen:** The source “Die Losungen” refers to the Herrnhuter Losungen. Original wording, paired verses and source rights are retained. No English Losungen download is offered.

## Topics

- [Getting started](#getting-started)
- [Annual data and downloads](#annual-data-and-downloads)
- [Bible editions and rights notices](#bible-editions-and-rights-notices)
- [Layouts and typography](#layouts-and-typography)
- [Editors, links and dashboard](#editors-links-and-dashboard)
- [Backups and stored data](#backups-and-stored-data)
- [Updates and troubleshooting](#updates-and-troubleshooting)
- [Year overview, diagnostics and preview](#year-overview-diagnostics-and-preview)

- [Languages and the AO Lab daily verse](#languages-and-the-ao-lab-daily-verse)

## Getting started

### What do I need?

WordPress 6.6 or later, PHP 8.1 or later and DOM/XML. ZIP imports require ZipArchive. The plugin can run without a page builder.

### Who can manage sources and settings?

The administration pages require the WordPress manage_options capability, normally assigned to administrators. Dashboard reading preferences are personal.

### Which output should I choose?

Use Daily Scripture for the official daily readings. Use Bible passage · Daily Scripture for a passage you select from an installed Bible edition.

### Are texts already installed?

No. Start with an annual package under Data sources or an edition under Bible library. The plugin ZIP contains software and documentation, not Bible texts.

### Can I use multisite?

Daily Scripture includes Library 1.3.0 with version-aware network approval and a verified handoff during first activation beside an older Library. Website data remains separate; the Network Admin widget uses the selected reference website.

## Annual data and downloads

### Do manual imports require a loopback or folder-access test?

No. Downloads and manual imports work independently of loopback requests. File validation, permissions/nonces and local storage safeguards still apply. [Folder and import security](Annual-packages.md#local-folder-and-import-security).

### Does checking availability import anything?

No. It lists available source packages. Select the package and start the download/import yourself.

### What if a download is unavailable?

Try the source again later or upload its linked original package manually. Have the host investigate TLS or connection errors rather than disabling certificate checks.

### Can I replace an installed year?

Yes, with explicit replacement selected. The incoming year is validated before it replaces existing data; a failed validation keeps the previous files.

### What happens at New Year?

The active year follows the WordPress timezone. Install the next package in advance. Missing data produces a notice; old verses are not silently reused.

### Can I install any Losungen year?

Import and display are limited to the previous, current and next year. Annual packages must include the full year and complete daily pairs.

## Bible editions and rights notices

### Which editions are supported?

Luther 1912, unrevised Elberfelder 1905, Menge 1939, Schlachter 1951, Berean Standard Bible (English) and World English Bible British Edition (English). Install them individually from the reviewed sources listed in the library.

### Are all Bible editions public domain?

No. The reviewed Luther, Elberfelder, Menge, BSB and WEB sources are designated public domain. The used Schlachter 1951 source is CC BY 4.0 and retains attribution and its license link.

### Does selecting a Bible edition translate the Losungen?

No. Official daily texts stay unchanged and paired. Your chosen local translation is used for independent passage selections and the AO Lab daily reference, never to rewrite imported annual texts.

### Why can a verse number be missing?

Edition numbering differs. Menge combines Ezekiel 33:14–15; select both together. The Schlachter file has no text at Matthew 21:44 and differs in subsequent numbering. The source numbering is preserved.

### May I remove copyright notices?

Keep the notices supplied with each source accessible. Bible 2.0 can present the detailed information in a dialog, with an expandable fallback without JavaScript. Software licensing does not replace text permissions.

### How do I use English Bible editions?

The Bible library offers **Berean Standard Bible (BSB)** and **World English Bible – British Edition** alongside the four German editions. Both English texts are public domain; the WEB name identifies the unchanged source edition. Install an edition under **Daily Scripture → Bible library**. Bible texts are downloaded only on request and are not bundled with the plugin. No account or API key is required.

Select the installed edition in a passage shortcode, block, builder element or dashboard reading. The interface follows your WordPress language; English Bible text stays English and uses references such as **John 3:16**. Existing German readings and saved choices stay unchanged. Official Losungen and Bible 2.0 daily readings remain separate and are not translated.

Examples: `[daily_scripture_passage translation="bsb-2026" book="JOH" chapter="3" from="16" to="17"]` and `[daily_scripture_passage translation="webbritish-2020" book="PSA" chapter="23" from="1" to="6"]`.

Some verse numbers are absent or empty in the original English files. The plugin preserves their numbering and wording. A passage containing such a position shows a notice instead of silently skipping or borrowing a verse. Bibleserver now also offers ESV, NIV and KJV as **external link destinations only**; the selected link destination is independent of the local edition.

Sources and terms: [BSB](https://berean.bible/terms.htm), [WEB British](https://ebible.org/engwebpb/copyright.htm). These permissions do not change the CC BY 4.0 attribution requirements of Schlachter 1951.

[Plugin website](https://deckerwebplugins.com/en/plugins/daily-scripture/)

## Layouts and typography

### Where should I start with font sizes?

Choose a layout, then adjust the overall scale. At 100%, the defaults are heading 28 px, verse 22 px, reference 18 px, date 16 px and notices 14 px.

### Which layouts are available?

Card, Minimal, Accent, Editorial, Paper, Ribbon, Outline, Divided, Journal and Quiet. The selection cards show their structure; compact density is a separate choice.

### Can I use CSS variables from Bricks or Core Framework?

Yes, if they exist on the displayed page and resolve to a font size. Use a fallback such as var(--text-xxl, 28px). The isolated admin preview uses the fallback.

### Are relative units automatically responsive?

em, rem and % are relative to their font context, not automatic device breakpoints. Use a responsive CSS variable or the builder’s responsive controls when sizes should change by viewport.

### Why does my website differ from the preview?

The preview is isolated from theme CSS and external variables. Check actual theme and builder overrides, element settings and caches. The strict spacing simulation helps, but cannot reproduce every theme.

## Editors, links and dashboard

### Where are Gutenberg controls?

Select the block and open the block sidebar. The canvas shows a server-rendered preview using installed local data; each block can override saved defaults.

### Can Elementor and Bricks use their own styling?

Yes. Native controls set typography, colors, borders and spacing, including responsive choices. Empty controls inherit plugin defaults.

### How do I change headings and the date?

Set source headings in the main settings; blocks and builder elements can override them. An empty date format follows WordPress. Bible 2.0 defaults to Das Wort für heute on German sites and The Word for Today otherwise.

### How do I make the dashboard smaller?

Use Display options in the widget to choose compact spacing and a 14, 16 or 18 px verse size. The choice is saved per user and site and does not change the frontend.

### Does Bibleserver supply the displayed text?

No. References link to Bibleserver. The target translation is independently configurable and does not change local text.

## Backups and stored data

### Must text directories be writable to read installed texts?

No. Existing valid, readable files are read without additional writes. Imports, replacements and deletion still need appropriate filesystem permissions. Permissions are never automatically widened.

### What is included in JSON exports?

Saved design or all plugin site settings. Texts, annual packages, personal widget preferences and builder styles are excluded. Unsaved form changes are not exported.

### When does a settings import take effect?

After you review the imported values in the form and save them. Importing the JSON alone does not change the saved design.

### Where are annual packages and Bible texts stored?

Under wp-content/uploads/daily-scripture/: data/herrnhuter/YYYY.json.php, data/bible2/YYYY.json.php and bibles/TRANSLATION.json.php. The guide lists each edition’s exact filename.

### Does deactivation delete my texts?

No. Deactivation preserves texts and settings. Uninstalling clears temporary caches and scheduled checks. Settings, personal widget choices and texts remain by default. A site’s deletion option removes its settings, preferences and known text files. Physical plugin removal applies each site’s own choice; foreign data remains untouched.

### Is JSON enough for a full backup?

No. Also back up the WordPress database, local text directory and any builder templates through your normal backup system. JSON helps transfer settings.

## Updates and troubleshooting

### How do I install an update?

While the plugin is active, public GitHub releases appear in WordPress Plugins or Dashboard → Updates. No additional updater plugin is needed. Manual installation of the release ZIP also works.

### Why is the new version not offered yet?

Successful metadata checks are cached for 30 minutes and failures for 10 minutes. Check again later. Drafts and GitHub prereleases are excluded; hosting restrictions may also block GitHub.

### Are automatic updates enabled for me?

No. You decide whether WordPress should install updates automatically. The built-in updater supplies the update information and package.

### Why is a Gutenberg preview failing?

Reload the editor and clear relevant browser or builder caches after updating. Check that the selected text data is installed. If it persists, include the exact error and reproduction steps in an issue without credentials.

### What belongs in a useful bug report?

Plugin, WordPress and PHP versions, editor and theme, affected source/year or passage, expected and actual result, and repeatable steps. Screenshots help; do not include passwords, license keys or private customer data.

## How do I choose widget readings and their website?

Define available readings in **Daily Scripture → Dashboard**: Die Losungen, Bible 2.0 and up to six passages from installed local Bible editions (up to 50 verses in one chapter). Save the website settings, then open **Display options** in the widget. Select one or more readings and use **Move up / Move down** to order them. Without JavaScript, numeric positions remain available. No configured readings produces a quiet notice; missing yearly data or an unavailable edition is reported per reading. Personal choices do not change website output. Full JSON settings exports include the reading definitions; design-only and older exports leave them unchanged. Install the required editions on the destination website before saving imported passage definitions.

The Network Admin widget uses a personally selected active website in the current network and visibly names it. When only the main website is active, it is used automatically. With multiple active websites or network activation, select the source website; save once after changing it to load its configured readings, then choose your personal selection. An unavailable previous website falls back with a notice. The network widget is available when the plugin is active on the main website or network-wide; activation only on a subsite does not load it in Network Admin. The website widget switch affects that website's dashboard; the network reading view is independent. Website choices are paginated in groups of 50. No separate network Bible storage is created.

Color controls use the modern WordPress color picker in a WordPress modal, with direct hex entry and optional text-color inheritance. Changes remain in the form until you save the settings.

For network activation, use **Network Admin → Plugins → Daily Scripture → Network Activate**. Website data stays separate.

## Why does a Losungen download fail while it works in my browser?

A browser may complete an incomplete publisher certificate chain from its cache or by fetching an intermediate certificate. Server-side downloads can reject the same incomplete chain. Daily Scripture retries missing-issuer errors for its approved Losungen endpoints once using official bundled intermediates verified against the WordPress trust roots. It keeps HTTPS verification enabled, uses no external certificate service and removes its temporary certificate bundle after the request. Manual upload remains available if the chain cannot be verified.

## Year overview, diagnostics and preview

### What do the year overview and download diagnostic show?

The year overview reads local data and the last source check. It starts no download and treats missing optional sources as information. For download failures, Technical details provides copyable, sanitized error codes, without raw server messages or credentials.

### Does another preview date change my website?

No. Today, tomorrow and custom dates apply only to the preview. Tomorrow and custom dates need installed local annual data; otherwise a notice appears. Saved settings, annual files and public output remain unchanged.

Leading `/…:/` introduction markers in Die Losungen are displayed in italics without visible slashes; wording and stored originals remain unchanged. **Help → Support diagnostics** offers a copyable local technical report. The same information appears under **Tools → Site Health → Info**: component versions, installation mode, extensions, installed years and safe codes from source checks still in the temporary cache. No new connection is tested and nothing is sent automatically. Since WordPress 6.9, the native Command Palette automatically includes accessible plugin menus; no extra Daily Scripture commands are registered. WordPress 6.6–6.8 retains the regular plugin menus.

## Languages and the AO Lab daily verse

### Can German and English annual packages coexist?

Yes. Bible 2.0 editions for the same year are stored independently. Replacing or deleting one leaves the other intact. Install supported original packages, then explicitly assign the German and English editions under **Data sources → Annual editions and page languages**. Older packages without language metadata need an explicit assignment. [Annual packages](Annual-packages.md).

### How do Polylang and WPML choose the reading language?

Choose **Use page language** in the block or `edition_bible2="auto"` in a shortcode. The German page uses the German assignment and its English translation uses the English assignment. Fixed selections and two separate language blocks remain possible. Missing assignments produce a notice rather than another language's text. These plugins are optional; no Bible text is translated automatically. Without either plugin, automatic selection uses the website language. [Setup and tested scope](Multilingual-pages.md).

### Does AO Lab need an annual package or a daily connection?

No. Its local reference selection uses one of 750 candidates and reads the unchanged text from an installed Bible edition. Install a Bible, then choose a default edition and optional German/English assignments under **Data sources → Verse of the Day · AO Lab**. Select the source in your block, shortcode or builder. [Bible library and AO Lab](Bible-library-and-daily-verse.md).

### Why do the two AO Lab dashboard editions show the same passage?

AO Lab selects **one passage per day**. The two slots let you read it in different translations, for example Luther 1912 and BSB. Identical editions appear only once. Complete repeated edition notices and the selection credit are grouped within the widget; independent blocks keep their own notices. Set a heading under **Readings & references → Sources & daily readings**; blocks and builders can override it.

### Can I upload an English Losungen package?

No English Losungen download or approved English package is offered. The multi-edition storage does not grant text permissions. Only use supported original packages whose terms permit the intended use. The English BSB and WEB British Bibles are separate sources, not translations of the Herrnhuter Losungen. [Languages and source limits](Multilingual-pages.md).

## Bible references and previews

### Does automatic linking change my saved text?

No. It changes eligible references only in the rendered post/page output, remains off until enabled and can be excluded per post or text area. Preview requests use this website’s installed Bible editions. See [references and previews](Bible-references-and-previews.md).

## Assistant access

For optional account-bound setting changes, see [AI and assistant access](AI-and-assistant-access.md). Read, preview and write permissions are separate; access grants and text files cannot be changed through these functions.
