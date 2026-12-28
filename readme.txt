=== Daily Scripture ===
Contributors: deckerweb
Tags: bible, scripture, daily, shortcode, block
Tested up to: 7.2
Requires at least: 6.6
Requires PHP: 8.1
Stable tag: 1.3.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Daily verses and selected passages. Local storage, previews, ten layouts, Gutenberg, Elementor, Bricks and a compact dashboard widget.

== Description ==

**Words to brighten your day.** Die Losungen (Herrnhuter Losungen), “The Word for Today” from Bible 2.0 and your own passage selections: Daily Scripture brings daily readings to your WordPress website. Choose a layout, adjust the type and check the preview. Texts stay local; the design fits your site.

**New in 1.3.0:** focused settings areas, optional local Bible previews and automatic German/English reference links, quick reference input, selectable heading levels and a privacy-policy text suggestion. Optional account-bound assistant access has separate permissions; new prepared changes last 30 minutes. Only this extra feature requires WordPress 6.9/PHP 8.2.

For single-site WordPress and Multisite. Four German and two English Bibles (BSB and WEB British), bilingual annual packages, AO Lab daily verse, personal dashboard readings, Gutenberg, shortcodes, Elementor and Bricks. Texts are installed separately; their respective terms remain applicable.

[User guide](https://deckerwebplugins.com/docs/en/daily-scripture/guide/) · [All features](https://github.com/deckerweb/daily-scripture/blob/main/README.md)

[Newsletter](https://deckerwebplugins.com/newsletter/?source=daily-scripture&platform=github&lang=en)

== Installation ==

1. Download the **plugin ZIP** from [GitHub Releases](https://github.com/deckerweb/daily-scripture/releases/latest).
2. Install it through **Plugins → Add Plugin → Upload Plugin** and activate it.
3. Open **Daily Scripture → Data sources**, check availability and import an official annual package. Manual upload is available too.
4. Under **Design**, choose a layout, adjust the overall size and check the preview. Save with the button at the top.
5. Add the **Daily Scripture** block, builder element or shortcode. For selected passages, install an edition under **Bible library** first.

WordPress 6.6+, PHP 8.1+ and DOM/XML are required. ZIP packages need ZipArchive. Elementor and Bricks are optional. The interface is available in English, German and formal German.

== Frequently Asked Questions ==

= Do I need Elementor or Bricks? =

No. Gutenberg, shortcodes and the dashboard widget work independently of either builder.

= Are Bible texts included in the download? =

No. Install annual packages and Bible editions separately in the plugin. Observe the terms of each source.

= Can I replace the official Losungen text with another translation? =

No. The official pair stays together and unchanged. Use the separate passage output for your own selections.

= Is next year installed automatically? =

No. Check availability under Data sources and start the import yourself before the year changes.

= Does a JSON import immediately change the website? =

No. Review it in the form and save to apply it. JSON contains settings, not stored Bible texts.

= Why are yesterday’s verses still showing? =

Check the WordPress timezone, installed annual data and page/CDN caches. Cached pages need to refresh at the daily changeover.

= How do updates work? =

The bundled deckerweb updater delivers public GitHub releases through regular WordPress updates. No additional updater plugin is required.

[More answers by topic](https://github.com/deckerweb/daily-scripture/wiki/FAQ-English)

== Changelog ==

= 1.3.0 =

- **New:** Optional account-bound assistant access to settings through deckerweb Abilities 0.3.0, with previews, a fixed 30-minute validity window for new prepared changes and separate approval for the uninstall policy.
- **New:** Optional local verse previews and automatic Bible reference links in posts and pages, with German and English recognition and editorial exclusions.
- **New:** Quick German/English reference entry in the Bible passage block and shortcode.
- **New:** Selectable heading levels independent of visual font size.
- **New:** A WordPress privacy-policy text suggestion for local readings, previews and provider connections.
- **Improved:** Separate settings areas for readings, design, dashboard and backups, preserving existing settings.
- **Improved:** Plugin details and newsletter links in the administration.

= 1.2.0 =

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

= 1.1.2 =

- **Fixed:** Pinned deckerweb Updater 2.2.1 remains effective when another plugin loads an older updater first; update caches stay separate and are cleaned during uninstall.

= 1.1.1 =

- **Improved:** Updated shared plugin management and GitHub updates with deckerweb Library 1.1.0 and Updater V2 2.2.0, including clearer guidance when Git Updater is active.
- **Misc:** Refreshed component translations and documentation; WordPress 6.6 and PHP 8.1 remain the minimum requirements.

= 1.1.0 =

- **New:** Current/next-year overview for annual sources, temporary Today/Tomorrow/custom-date previews, and an expanded Site Health report with copyable support diagnostics under Help.
- **Improved:** Categorized download diagnostics with safe technical codes and a manual-copy fallback; isolated preview assets, more robust dialogs and Manrope lettering in the localized banners.
- **Fixed:** Losungen downloads can retry a missing-issuer certificate error with verified official intermediate certificates while keeping HTTPS verification enabled. Leading Losungen introduction markers are displayed in italics without visible slashes; wording and stored originals remain unchanged.
- **Misc:** Bundled deckerweb Library 1.0.0; unchanged Updater V2 2.1.0. Requires PHP 8.1 or later; WordPress 6.6 remains the minimum. Updated English/German documentation and checks for single-site and Multisite installations.

= 1.0.1 =

- **Fixed:** Network activation is supported with the bundled Library 0.8.1, including first activation beside an older Library copy.

= 1.0.0 =

- **New:** Personal dashboard source selection, multiple readings and ordering for WordPress websites, including Multisite; configured Bible passages and a selectable Network Admin source website.
- **Improved:** Modern WordPress color modal, dedicated dashboard settings and more readable widget spacing.
- **Fixed:** Stricter bulk-update package checks and isolated Multisite data cleanup; settings are retained by default.
- **Misc:** English interface and informal/formal German; updated documentation and local update artwork.

== Other Notes ==

Built by **David Decker – DECKERWEB** to give daily Bible readings a readable place on church, client and personal websites.

Have an idea or found a problem? [Open an issue](https://github.com/deckerweb/daily-scripture/issues) with plugin, WordPress and PHP versions, the affected editor and steps to reproduce it.

Report vulnerabilities privately through [the security policy](SECURITY.md). Support: [Ko-fi](https://ko-fi.com/deckerweb), [Buy Me a Coffee](https://buymeacoffee.com/daveshine), [PayPal](https://paypal.me/deckerweb).

Plugin code is licensed under **GPL-2.0-or-later**. Bible texts and annual packages have separate terms. © 2026 David Decker – DECKERWEB · [License](LICENSE)

Shared components: deckerweb Library 1.3.0 and Updater 2.4.0, David Decker – DECKERWEB, GPL-2.0-or-later. Provenance and behavior: [Components](UPDATER.md).

Banner typeface: **Manrope**, Copyright 2018 The Manrope Project Authors, [SIL Open Font License 1.1](resources/licenses/Manrope-OFL.txt). SVG banners use outlined lettering with no embedded raster images or external font resources.

[Newsletter](https://deckerwebplugins.com/newsletter/?source=daily-scripture&platform=github&lang=en)

Includes deckerweb Abilities 0.3.0 and its official settings/Site Health integration helpers by David Decker – DECKERWEB, GPL-2.0-or-later; component runtime unchanged.
