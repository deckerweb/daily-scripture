# Complete changelog

[ English ](English.md) · [ Deutsch ](Changelog-Deutsch.md)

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

## 1.0.0

- **New:** Personal dashboard source selection, multiple readings and ordering for WordPress websites, including Multisite; configured Bible passages and a selectable Network Admin source website.
- **Improved:** Modern WordPress color modal, dedicated dashboard settings and more readable widget spacing.
- **Fixed:** Stricter bulk-update package checks and isolated Multisite data cleanup; settings are retained by default.
- **Misc:** English interface and informal/formal German; updated documentation and local update artwork.

### 1.0.0

- **New:** Personal dashboard source selection, multiple readings and ordering for WordPress websites, including Multisite; configured Bible passages and a selectable Network Admin source website.
- **Improved:** Modern WordPress color modal, dedicated dashboard settings and more readable widget spacing.
- **Fixed:** Stricter bulk-update package checks and isolated Multisite data cleanup; settings are retained by default.
- **Misc:** English interface and informal/formal German; updated documentation and local update artwork.

### 0.17.0

Unreleased intermediate version; included in version 1.0.0.

- **New:** Read-only Site Health check for annual data readiness and a compact diagnostic report.

### 0.16.4

- **New:** Shows local icons and localized banners in WordPress update offers and version details.

### 0.16.2

- **Improved:** Bilingual guides, topic FAQs and directly accessible documentation on all plugin admin pages.

### 0.16.1
- **Misc:** Explicit GPL-2.0-or-later licensing for the plugin code, with the full license and publication package. Bible text permissions remain separate.

### 0.16.0
- **New:** Shared deckerweb GitHub Release Updater library, as used by Brand Admin Schemes, with WordPress update notices and release details.
- **Improved:** Bounded HTTPS metadata requests, cached results and localized update errors.
- **Improved:** Package identity, offered version and actual WordPress/PHP requirements checked before replacing plugin files.
- **Misc:** Update URI, library provenance and public GitHub release instructions documented; automatic updates remain a user choice.

### 0.15.0
- **New:** Changelog dialog beside the version number on every plugin admin page, with German or English release history.
- **Improved:** English default readmes and separate German editions, with language-matched documentation links.

### 0.14.0
- **New:** German translation files for the plugin and block editor.
- **Improved:** Concise plugin description covering current features, clearer help and consistent German terminology.
- **Improved:** Current readme covering setup, design, shortcodes, data management and all four Bible editions.
- **Fixed:** Outdated storage paths and incomplete notes on data removal, JSON exports and dashboard previews.
- **Misc:** Complete release history using New, Improved, Fixed and Misc prefixes; refreshed translation template. The plugin name remains Daily Scripture.

### 0.13.0
- **New:** Personal dashboard size, spacing and layout preferences, stored per user and site.
- **Improved:** Compact widget with logo and settings link; additional settings link in the plugins list.

### 0.12.0
- **Improved:** Shared branded header and navigation, plus version and author footer on every plugin admin page.
- **Improved:** Consistent cards and responsive annual data tables.
- **Fixed:** Removed the duplicate save button at the bottom of the settings page.

### 0.11.0
- **New:** Expert font sizes support px, em, rem, percentages and CSS variables with fallbacks.
- **Improved:** Sticky save bar, size presets, clearer typography guidance and plugin logo.
- **Misc:** Existing pixel values and JSON backups remain compatible.

### 0.10.0
- **New:** Schlachter 1951 from the reviewed eBible source as a fourth local edition.
- **Improved:** Author, source and CC BY 4.0 notices across all passage renderers; copyable shortcode example.
- **Misc:** Documented text provenance and edition-specific details.

### 0.9.0
- **New:** Native Elementor and Bricks passage elements with responsive style controls.
- **Improved:** Focused help and tips; separate shortcode page with accessible copy buttons.

### 0.8.1
- **Fixed:** Passage preview crash in the block editor by using the correct WordPress component.
- **Fixed:** Support for different exports of the WordPress server-side preview component.

### 0.8.0
- **New:** Direct downloads of official annual packages with availability status and manual-upload fallback.
- **New:** Local Luther 1912, Elberfelder 1905 and Menge 1939 library from reviewed text sources.
- **New:** Live-preview Gutenberg block and shortcode for selected passages; Bible installation, original-package upload and deletion.
- **Improved:** Bounded HTTPS downloads, approved sources, full validation and atomic installation; explicit replacement only.

### 0.7.0
- **New:** Native typography, color, border and spacing controls for Elementor and Bricks.
- **Improved:** Responsive style values inherit plugin defaults when left empty.
- **Improved:** Typography safeguards work with the Bricks preview; license dialogs inherit element typography and colors.
- **Misc:** Tested with Bricks 2.4.2 and Elementor Free 4.3.2.

### 0.6.0
- **New:** Native Elementor widget and Bricks element using shared server-side rendering.
- **Improved:** Source, headings, layout, density and theme can follow site settings.
- **Improved:** Registration independent of load order; builders remain optional.
- **Fixed:** Disabled Elementor static widget caching for daily verses.

### 0.5.0
- **New:** Gutenberg sidebar settings and daily verse previews on the editor canvas.
- **New:** Global source headings and per-block titles; Bible 2.0 default heading follows the site language.
- **Improved:** Shared frontend styles in the block editor, including iframe previews.
- **Misc:** Existing blocks and settings exports from 0.4 remain compatible.

### 0.4.0
- **New:** Grouped design studio with isolated preview, multiple widths and strict theme-rule simulation.
- **New:** Ten schematic layout cards, proportional typography and expert size and color controls.
- **New:** Validated JSON import and export for design or all site settings; imports staged in the form.
- **Improved:** Protection against excessive theme spacing and preview contrast feedback.

### 0.3.0
- **New:** Four layouts, four heading sizes, compact density, and light, dark and custom colors.
- **Improved:** Compact presentation with shared title/date header and the WordPress date format.
- **Improved:** Per-block and shortcode display overrides; dashboard admin accent color.

### 0.2.1
- **New:** Compact Bible 2.0 license disclosure with an accessible dialog.
- **Improved:** Full imported rights notices retained, with expandable disclosure without JavaScript.

### 0.2.0
- **New:** Validated annual XML, TWD and ZIP import with atomic local storage.
- **New:** Annual inventory with explicit replacement and confirmed deletion.
- **New:** Year-readiness check and selection based on the WordPress timezone.
- **Improved:** Unchanged source texts and rights notices, permitted Losungen year window, and shared rendering.
- **Improved:** Independent Bibleserver target translation and protected admin actions.
- **Misc:** PHPDoc, translation template and WordPress Coding Standards checks.

### 0.1.0-prototype
- **New:** Initial source and WordPress integration architecture.
