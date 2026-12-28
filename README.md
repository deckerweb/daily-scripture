# Daily Scripture

![Daily Scripture – Words to brighten your day](assets-github/banner-en-1280x640.png)

## About

**Words to brighten your day.** Die Losungen (Herrnhuter Losungen), “The Word for Today” from Bible 2.0 and your own passage selections: Daily Scripture brings daily readings to your WordPress website. Choose a layout, adjust the type and check the preview. Texts stay local; the design fits your site.

Daily Scripture adds daily readings, selected Bible passages and personal dashboard widgets to your WordPress website. Choose your sources, shape the design and display readings with Gutenberg, shortcodes, Elementor or Bricks. Website features also work in Multisite, with an additional Network Admin reading view.

**Version:** 1.3.0 · **Requires:** WordPress 6.6+ / PHP 8.1+ · **License:** GPL-2.0-or-later

[Download](https://github.com/deckerweb/daily-scripture/releases/latest) · [User guide](https://deckerwebplugins.com/docs/en/daily-scripture/guide/) · [Deutsch](README-de.md)

## New in 1.3.0

Local Bible previews, optional reference links in prose and quick German/English passage input. Readings, design, dashboard and backups now have their own settings areas. [How to use references](docs/Bible-references-and-previews.md).

Daily readings in German and English:

Use German and English annual packages side by side, assign editions explicitly to the page language and optionally integrate with Polylang/WPML. The Bible library includes **four German and two English Bibles: BSB and WEB British**. The independent **AO Lab daily verse** uses a selectable local Bible edition; two dashboard editions show the same daily reference in different translations.

![Design and preview](assets/screenshots/settings-en.png)

**The same daily passage in German and English:**

![Bilingual dashboard](assets/screenshots/dashboard-en.png)

[Guides by topic](docs/English.md) · [FAQ](docs/FAQ-English.md)


## Contents

- [At a glance](#at-a-glance)
- [Installation and first verses](#installation-and-first-verses)
- [Daily readings and Bible library](#daily-readings-and-bible-library)
- [Layouts and typography](#layouts-and-typography)
- [Editors, shortcodes and dashboard](#editors-shortcodes-and-dashboard)
- [Data and settings transfer](#data-and-settings-transfer)
- [Updates and documentation](#updates-and-documentation)
- [Dashboard readings and color picker](#dashboard-readings-and-color-picker)
- [Settings at a glance](#settings-at-a-glance)
- [FAQ](#faq)
- [Changelog](#changelog)
- [Author and project](#author-and-project)

<a name="at-a-glance"></a>

## At a glance

- **A daily reading, ready to display:** official verse pairs from Die Losungen and Bible 2.0, downloaded as annual packages or uploaded manually.
- **Your own passage selections:** a separate local library with four German editions plus the English BSB and WEB British editions.
- **A design that fits:** ten layouts, light and dark appearances, compact spacing, custom colors and a live preview at several widths.
- **Balanced, readable type:** one overall scale, plus optional expert sizes in px, em, rem, %, or CSS variables.
- **At home in your editor:** Gutenberg blocks, Elementor widgets and Bricks elements for both daily readings and selected passages; two shortcodes work without a builder.
- **A small daily companion:** a dashboard widget with personal size and spacing choices, source headings and the WordPress admin accent.
- **Ready for another project:** validated JSON settings transfer, local text storage and updates in the regular WordPress update system.

<a name="installation-and-first-verses"></a>

## Installation and first verses

1. Download the **plugin ZIP** from [GitHub Releases](https://github.com/deckerweb/daily-scripture/releases/latest).
2. Install it through **Plugins → Add Plugin → Upload Plugin** and activate it.
3. Open **Daily Scripture → Data sources** (data sources), check availability and import an official annual package. Manual upload is available too.
4. Under **Design**, choose a layout, adjust the overall size and check the preview. Save with the button at the top.
5. Add the **Daily Scripture** block, builder element or shortcode. For selected passages, install an edition under **Bible library** first.

WordPress 6.6+, PHP 8.1+ and DOM/XML are required. ZIP packages need ZipArchive. Elementor and Bricks are optional. The interface is available in English, German and formal German.

<a name="daily-readings-and-bible-library"></a>

## Daily readings and Bible library

Daily readings and your own passage selections are separate. The official Losungen pair stays together and unchanged; changing the local Bible edition does not rewrite it. Bible 2.0 uses the texts and notices supplied in its annual package.

The independent Bible library lets you select a translation, book, chapter and up to 50 verses within one chapter. Full texts are installed separately. English BSB and WEB British are available alongside the German editions. Luther 1912, Elberfelder 1905 and Menge 1939 use the reviewed public-domain sources; the supplied Schlachter 1951 source is **CC BY 4.0**. Source and license notices remain accessible.

Bibleserver is used for reference links only. Its independently selected target translation changes the link destination, not the text displayed on your site.

<a name="layouts-and-typography"></a>

### English Bible editions

The Bible library offers **Berean Standard Bible (BSB)** and **World English Bible – British Edition** alongside the four German editions. Both English texts are public domain; the WEB name identifies the unchanged source edition. Install an edition under **Daily Scripture → Bible library**. Bible texts are downloaded only on request and are not bundled with the plugin. No account or API key is required.

Select the installed edition in a passage shortcode, block, builder element or dashboard reading. The interface follows your WordPress language; English Bible text stays English and uses references such as **John 3:16**. Existing German readings and saved choices stay unchanged. Official Losungen and Bible 2.0 daily readings remain separate and are not translated.

Examples: `[daily_scripture_passage translation="bsb-2026" book="JOH" chapter="3" from="16" to="17"]` and `[daily_scripture_passage translation="webbritish-2020" book="PSA" chapter="23" from="1" to="6"]`.

Some verse numbers are absent or empty in the original English files. The plugin preserves their numbering and wording. A passage containing such a position shows a notice instead of silently skipping or borrowing a verse. Bibleserver now also offers ESV, NIV and KJV as **external link destinations only**; the selected link destination is independent of the local edition.

Sources and terms: [BSB](https://berean.bible/terms.htm), [WEB British](https://ebible.org/engwebpb/copyright.htm). These permissions do not change the CC BY 4.0 attribution requirements of Schlachter 1951.

[Plugin website](https://deckerwebplugins.com/en/plugins/daily-scripture/)

## Layouts and typography

Start with a layout and the overall size slider: heading, verse, reference, date and source notices stay in proportion. Choose standard or compact spacing, then light, dark, device-based or custom colors. Expert mode adds individual sizes and colors when you need them.

Existing CSS variables such as `var(--text-xxl, 28px)` are supported. Include a fallback: the isolated admin preview cannot read your theme or builder variables. Preview wide and narrow screens, then check the published page in your actual theme. Keep the verse central, with a clear heading and quieter reference and license text.

<a name="editors-shortcodes-and-dashboard"></a>

## Editors, shortcodes and dashboard

Gutenberg keeps controls in the sidebar and shows a server-rendered preview. Blocks can inherit saved defaults or use their own titles and display options. Elementor and Bricks also offer native typography, color, border and spacing controls, including responsive settings.

Use `[daily_scripture]` for daily readings and `[daily_scripture_passage]` for a selected passage. The plugin’s **Shortcodes** page provides examples with copy buttons and all book codes.

Each dashboard user can choose compact spacing and a 14, 16 or 18 px verse size under **Display options**. These preferences affect only that user on that site. Source headings and the default date format come from the site settings.

<a name="data-and-settings-transfer"></a>

## Data and settings transfer

The data sources page summarizes the current and next year, with direct links to package selection or upload. Download failures distinguish timeouts, secure connections, HTTP responses and unsupported content; collapsed diagnostic codes can be copied. The design preview supports today, tomorrow or a custom date using local annual data, without downloading or saving anything.

Annual downloads are started by you. The source check shows available packages; it does not install the next year automatically. Import validates complete years and verse pairs before replacing local data. Install next year’s package in advance and refresh page or CDN caches at the daily changeover.

All managed text files stay under `wp-content/uploads/daily-scripture/`. JSON exports contain saved design or site settings, not Bible texts, annual packages, personal dashboard choices or builder styles. Imported settings appear in the form for review and apply only when saved. Include local text files in your normal website backup.

<a name="updates-and-documentation"></a>

## Updates and documentation

Updates come directly from the [DECKERWEB repository on GitHub](https://github.com/deckerweb/daily-scripture/releases) and appear in the **regular WordPress plugin update system** while Daily Scripture is active. Update through Plugins or Dashboard → Updates as usual; no additional updater plugin is needed. Automatic updates remain your choice.

The [English guide](https://deckerwebplugins.com/docs/en/daily-scripture/guide/), [German guide](https://deckerwebplugins.com/docs/de/daily-scripture/guide/) and themed FAQs explain settings, sources and common problems. A [local copy](docs/English.md) is included in the plugin. The admin footer links to the documentation and opens the changelog in a dialog. Cached update checks can delay a new offer by up to 30 minutes; a manual ZIP update is also available.

<a name="faq"></a>

## Dashboard readings and color picker

Define available readings in **Daily Scripture → Dashboard**: Die Losungen, Bible 2.0 and up to six passages from installed local Bible editions (up to 50 verses in one chapter). Save the website settings, then open **Display options** in the widget. Select one or more readings and use **Move up / Move down** to order them. Without JavaScript, numeric positions remain available. No configured readings produces a quiet notice; missing yearly data or an unavailable edition is reported per reading. Personal choices do not change website output. Full JSON settings exports include the reading definitions; design-only and older exports leave them unchanged. Install the required editions on the destination website before saving imported passage definitions.

The Network Admin widget uses a personally selected active website in the current network and visibly names it. When only the main website is active, it is used automatically. With multiple active websites or network activation, select the source website; save once after changing it to load its configured readings, then choose your personal selection. An unavailable previous website falls back with a notice. The network widget is available when the plugin is active on the main website or network-wide; activation only on a subsite does not load it in Network Admin. The website widget switch affects that website's dashboard; the network reading view is independent. Website choices are paginated in groups of 50. No separate network Bible storage is created.

Color controls use the modern WordPress color picker in a WordPress modal, with direct hex entry and optional text-color inheritance. Changes remain in the form until you save the settings.

### Network dashboard and page caches

The Network Admin widget reads the selected active website’s local texts and timezone. Its personal display options are separate from website dashboards. New websites initialize their own defaults and annual checks when the plugin is network active. Network activation is supported with the bundled Library 1.3.0, including first activation beside an older Library copy. Refresh full-page/CDN caches after midnight in each website’s timezone so daily readings stay current.


## Settings at a glance

![Dashboard sources and a clearly labelled design preview on a WordPress website.](assets/screenshots/settings-en.png)

Dashboard sources and a clearly labelled design preview on a WordPress website.


For network activation, use **Network Admin → Plugins → Daily Scripture → Network Activate**. Website data stays separate.


## AI and assistant access

Optional, account-bound read, preview and settings changes under **Settings & backup**. Requires WordPress 6.9/PHP 8.2 for this feature only. Initially disabled; no connector is installed automatically. [Setup and permissions](docs/AI-and-assistant-access.md).

## FAQ

**Do I need Elementor or Bricks?** No. Gutenberg, shortcodes and the dashboard widget work independently of either builder.

**Are Bible texts included in the download?** No. Install annual packages and Bible editions separately in the plugin. Observe the terms of each source.

**Can I replace the official Losungen text with another translation?** No. The official pair stays together and unchanged. Use the separate passage output for your own selections.

**Is next year installed automatically?** No. Check availability under Data sources and start the import yourself before the year changes.

**Does a JSON import immediately change the website?** No. Review it in the form and save to apply it. JSON contains settings, not stored Bible texts.

**Why are yesterday’s verses still showing?** Check the WordPress timezone, installed annual data and page/CDN caches. Cached pages need to refresh at the daily changeover.

**How do updates work?** The bundled deckerweb updater delivers public GitHub releases through regular WordPress updates. No additional updater plugin is required.

[More answers by topic](https://github.com/deckerweb/daily-scripture/wiki/FAQ-English)


<a name="changelog"></a>

### Verse of the Day · AO Lab

A separate daily source selects a reference from AO Lab’s 750 candidates and displays the **unchanged text from your chosen local Bible edition**. This is independent of the official Losungen pair and Bible 2.0. The small reference snapshot is bundled locally; Bible texts remain separate downloads. No account, API key, daily provider request or annual package import is required for this source.

1. Install the Bible editions you want under **Daily Scripture → Bible library**.
2. Under **Data sources → Verse of the Day · AO Lab**, choose a default edition and optional German/English page assignments. You may prepare choices before installation; unavailable texts show a notice.
3. In the existing Daily Scripture block, choose **Verse of the Day · AO Lab** as the source. Select a fixed Bible edition, the configured default, or **Use page language**. Polylang/WPML pages use the explicit German/English assignments; without either plugin, the website language applies. Missing assignments never fall back to another language.

Shortcodes: `[daily_scripture source="aolab" translation_aolab="auto"]` or `[daily_scripture source="aolab" translation_aolab="bsb-2026"]`. The same source and edition choices are available in the shared builder controls. The design studio can preview today, tomorrow or another date. Existing source defaults do not change automatically; “Die Losungen + Bible 2.0” continues to mean Losungen plus Bible 2.0.

Set its default heading under **Design → Sources & daily readings**. The block, shortcode (`title_aolab`) and builder can override it; an empty value inherits the website setting.

AO Lab selects one Bible passage per day. The two optional **AO Lab daily verse · Edition 1/2** slots show that same passage in different Bible editions, including German and English together. Identical editions appear only once in the widget; complete repeated edition notices and AO Lab selection credits are grouped within that widget. Independent blocks keep their own notices. Users choose their own selection and order. Network Admin uses the selected reference website and its installed editions. These reading definitions travel in the existing settings JSON; the website’s source/default/language assignments must be configured separately on the destination website.

The date follows the website timezone. Selection follows AO Lab’s documented default convention, including its supplied holiday dates. This is a pinned local snapshot, not a live synchronization service; updated reference snapshots are delivered through plugin updates. Reference numbering is matched to the reviewed edition: Menge 1939 has a separate mapping, for example English Isaiah 9:6 becomes Isaiah 9:5 in that edition. Bible wording is not rewritten. Missing, empty or unsupported verse ranges show a notice instead of borrowing another translation.

Selection data and convention: [AO Lab](https://bible.helloao.org/docs/reference/datasets/verse-of-the-day-convention.html), **MIT**, Copyright (c) 2022 AO Lab. [Bundled notice](resources/licenses/AO-Lab-MIT.txt). Menge coordinate mapping uses the relevant SIL Global libpalaso English-to-Original/BHS data, **MIT**, Copyright (c) 2007–2026 SIL Global; [bundled notice](resources/licenses/SIL-MIT.txt). These permissions cover the selection/mapping resources, not every Bible translation. Each Bible edition retains its own terms, including Schlachter 1951’s CC BY 4.0 attribution.


## Changelog

### 1.3.0

- **New:** Optional account-bound assistant access to settings through deckerweb Abilities 0.3.0, with previews, a fixed 30-minute validity window for new prepared changes and separate approval for the uninstall policy.
- **New:** Optional local verse previews and automatic Bible reference links in posts and pages, with German and English recognition and editorial exclusions.
- **New:** Quick German/English reference entry in the Bible passage block and shortcode.
- **New:** Selectable heading levels independent of visual font size.
- **New:** A WordPress privacy-policy text suggestion for local readings, previews and provider connections.
- **Improved:** Separate settings areas for readings, design, dashboard and backups, preserving existing settings.
- **Improved:** Plugin details and newsletter links in the administration.

### 1.2.0




- **New:** Two optional English Bible editions: Berean Standard Bible and World English Bible British Edition, alongside the four German editions.
- **New:** Parallel German/English annual packages, explicit page-language assignments and optional Polylang/WPML integration for blocks and shortcodes; additional dashboard readings with fixed annual editions.
- **New:** Local AO Lab daily-reference selection with a selectable Bible edition, German/English assignments and two optional dashboard editions of the same daily passage.
- **Improved:** Bounded one-edition request cache with site isolation; local DS directory protection, exclusive temporary files and guarded atomic writes. Downloads and manual imports remain independent of loopback checks.
- **Improved:** Edition-aware year overview, safe replacement/deletion per edition, configurable AO Lab headings, clearer source choices, copyable shortcode examples and an unsaved-changes marker. Duplicate dashboard editions and repeated complete license notices are grouped.
- **Improved:** English reference formatting and text-language markup, edition-aware AO Lab verse numbering including Menge 1939, refreshed German banners and expanded illustrated documentation.
- **Fixed:** Existing annual data and Bible editions are read without creating directories/protection files; write-protected DS parents no longer prevent reading valid files.
- **Fixed:** WordPress-compatible passage shortcode/block callbacks and native block previews; network deactivation clears schedules only in its own network.
- **Fixed:** Annual diagnostics do not create missing storage directories; support diagnostics report the pinned updater version beside older updater copies.
- **Misc:** deckerweb Library 1.3.0 and Updater V2 2.4.0; MIT notices for AO Lab selection and SIL reference mapping. WordPress 6.6 / PHP 8.1 minimums unchanged. No English Losungen download.

### 1.1.2

- **Fixed:** Pinned deckerweb Updater 2.2.1 remains effective when another plugin loads an older updater first; update caches stay separate and are cleaned during uninstall.

### 1.1.1

- **Improved:** Updated shared plugin management and GitHub updates with deckerweb Library 1.1.0 and Updater V2 2.2.0, including clearer guidance when Git Updater is active.
- **Misc:** Refreshed component translations and documentation; WordPress 6.6 and PHP 8.1 remain the minimum requirements.

### 1.1.0

- **New:** Current/next-year overview for annual sources, temporary Today/Tomorrow/custom-date previews, and an expanded Site Health report with copyable support diagnostics under Help.
- **Improved:** Categorized download diagnostics with safe technical codes and a manual-copy fallback; isolated preview assets, more robust dialogs and Manrope lettering in the localized banners.
- **Fixed:** Losungen downloads can retry a missing-issuer certificate error with verified official intermediate certificates while keeping HTTPS verification enabled. Leading Losungen introduction markers are displayed in italics without visible slashes; wording and stored originals remain unchanged.
- **Misc:** Bundled deckerweb Library 1.0.0; unchanged Updater V2 2.1.0. Requires PHP 8.1 or later; WordPress 6.6 remains the minimum. Updated English/German documentation and checks for single-site and Multisite installations.

### 1.0.1

- **Fixed:** Network activation is supported with the bundled Library 0.8.1, including first activation beside an older Library copy.

### 1.0.0

- **New:** Personal dashboard source selection, multiple readings and ordering for WordPress websites, including Multisite; configured Bible passages and a selectable Network Admin source website.
- **Improved:** Modern WordPress color modal, dedicated dashboard settings and more readable widget spacing.
- **Fixed:** Stricter bulk-update package checks and isolated Multisite data cleanup; settings are retained by default.
- **Misc:** English interface and informal/formal German; updated documentation and local update artwork.


## Author and project

Built by **David Decker – DECKERWEB** to give daily Bible readings a readable place on church, client and personal websites.

Have an idea or found a problem? [Open an issue](https://github.com/deckerweb/daily-scripture/issues) with plugin, WordPress and PHP versions, the affected editor and steps to reproduce it.

Report vulnerabilities privately through [the security policy](SECURITY.md). Support: [Ko-fi](https://ko-fi.com/deckerweb), [Buy Me a Coffee](https://buymeacoffee.com/daveshine), [PayPal](https://paypal.me/deckerweb).

Plugin code is licensed under **GPL-2.0-or-later**. Bible texts and annual packages have separate terms. © 2026 David Decker – DECKERWEB · [License](LICENSE)

Shared components: deckerweb Library 1.3.0 and Updater 2.4.0, David Decker – DECKERWEB, GPL-2.0-or-later. Provenance and behavior: [Components](UPDATER.md).

Banner typeface: **Manrope**, Copyright 2018 The Manrope Project Authors, [SIL Open Font License 1.1](resources/licenses/Manrope-OFL.txt). SVG banners use outlined lettering with no embedded raster images or external font resources.

Leading `/…:/` introduction markers in Die Losungen are displayed in italics without visible slashes; wording and stored originals remain unchanged. **Help → Support diagnostics** offers a copyable local technical report. The same information appears under **Tools → Site Health → Info**: component versions, installation mode, extensions, installed years and safe codes from source checks still in the temporary cache. No new connection is tested and nothing is sent automatically. Since WordPress 6.9, the native Command Palette automatically includes accessible plugin menus; no extra Daily Scripture commands are registered. WordPress 6.6–6.8 retains the regular plugin menus.


[Newsletter](https://deckerwebplugins.com/newsletter/?source=daily-scripture&platform=github&lang=en)

Includes deckerweb Abilities 0.3.0 and its official settings/Site Health integration helpers by David Decker – DECKERWEB, GPL-2.0-or-later; component runtime unchanged.
