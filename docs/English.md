# User guide · Daily Scripture 1.3.0

**Words to brighten your day.** Daily readings and Bible passages for WordPress.

## Settings by task

- **Readings & references:** daily sources, headings, external link translation, optional local previews and automatic reference links.
- **Design:** layout, heading level, type, colors and the live preview.
- **Dashboard:** available widget readings. Personal order and sizes remain in the widget; the Network Admin uses its selected reference website.
- **Settings & backup:** JSON import/export, the optional uninstall cleanup and account-bound assistant permissions.
- **Data sources** and **Bible library:** annual packages, language assignments and installed Bible editions.

Saving one area preserves the others. Full JSON imports display all imported settings for review before saving.

Daily Scripture works on a single WordPress website and is Multisite compatible. Choose **Die Losungen (Herrnhuter Losungen)**, Bible 2.0, an independent AO Lab daily reference or your own passages. The Bible library offers four German and **two English editions: Berean Standard Bible (BSB) and World English Bible British Edition**. Text language is independent of the interface.

![Design and live preview](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/settings-en.png)

**The same daily passage in German and English:**

![Bilingual dashboard](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/dashboard-en.png)

## First steps

1. Install and activate the ZIP under **Plugins → Add Plugin → Upload Plugin**. Requires WordPress 6.6+, PHP 8.1+, DOM/XML and ZipArchive for ZIP imports.
2. Under **Daily Scripture → Data sources**, check and explicitly import annual Losungen/Bible 2.0 packages, or upload supported original packages manually. For AO Lab or selected passages, first install an edition in the **Bible library**.
3. Choose sources and headings under **Readings & references**, then open **Design**, select a layout and check the preview and **Save settings**. The save-button dot indicates unsaved changes.
4. Insert the **Daily Scripture** block, the Bible passage block, a shortcode or the matching Elementor/Bricks element. Dashboard users select their own enabled readings.

## Guides by topic

- [Sources and annual packages](Annual-packages.md)
- [Bible library and AO Lab daily verse](Bible-library-and-daily-verse.md)
- [Multilingual pages](Multilingual-pages.md)
- [Dashboard and Multisite](Dashboard-and-Multisite.md)
- [Design, editors and settings transfer](Design-and-editors.md)
- [Bible references and local previews](Bible-references-and-previews.md)
- [AI and assistant access](AI-and-assistant-access.md)
- [Help and security](Help-and-security.md)

## Short examples

`[daily_scripture source="aolab" translation_aolab="bsb-2026"]`

`[daily_scripture source="bible2" edition_bible2="auto"]`

`[daily_scripture_passage translation="webbritish-2020" book="JOH" chapter="3" from="16" to="17"]`

Complete copyable examples are available under **Shortcodes** in the admin. Automatic language selection requires explicit German/English assignments; it does not translate Bible texts. AO Lab provides **one daily passage**, optionally in two Bible editions, rather than two different verses. “Die Losungen + Bible 2.0” combines only those two annual sources.

Texts are installed separately from the plugin. Downloads start only on request; each source's permissions and complete attribution remain applicable. Only the official German Losungen download is currently offered.

[FAQ](FAQ-English.md) · [Complete changelog](Changelog-English.md) · [Plugin website](https://deckerwebplugins.com/en/plugins/daily-scripture/)

[Bible references and local previews](Bible-references-and-previews.md)

## Assistant access

For optional account-bound setting changes, see [AI and assistant access](AI-and-assistant-access.md). Read, preview and write permissions are separate; access grants and text files cannot be changed through these functions.
