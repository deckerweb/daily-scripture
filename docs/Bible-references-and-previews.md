# Bible references and local previews · Daily Scripture

[User guide](English.md) · [FAQ](FAQ-English.md) · [Deutsch](Bibelstellen-und-Vorschau.md)

![Readings and reference settings](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/references-en.png)


![Local Bible reference preview](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/verse-preview-en.png)

## Enable only what you need

Under **Daily Scripture → Readings & references**, separately enable **local Bible reference previews** and **automatic reference links**. Both are off on new installations and after upgrading from an earlier version. Install your selected German and English preview editions under **Bible library** first. Four German editions and two English editions (Berean Standard Bible and WEB British) are available.

Automatic linking applies to the main post/page content, including translated pages. It leaves original wording unchanged and excludes existing links, code, headings, forms and Daily Scripture components. The preview edition follows the content language from Polylang/WPML, otherwise the website language. A passage block previews its explicitly selected edition. Official Losungen/Bible 2.0 texts are never replaced with the preview translation.

## Open a preview

Hover or focus a reference. Press the down arrow to move focus into the preview, and Escape to close and return focus. On touch screens, the first tap opens the preview and the second follows the ordinary reference link. A close button and a direct external-link action remain available.

Only opening a preview requests data from this website. The preview contains up to six verses and complete source/license notices; longer selections are labeled. Repeated openings use a bounded browser-memory cache. No Bible edition is downloaded automatically. Missing local data leaves the normal external link usable. Without JavaScript, ordinary links still work.

## German and English input

![Quick reference input in Gutenberg](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/passage-editor-en.png)

Use `Joh 3,16–18`, `John 3:16–18`, `1. Kor 13,4–7` or `1 Corinthians 13:4–7`. Explicit chapter and verse are required; chapter-only references, verse lists and ranges crossing chapters are not resolved. A selected passage may contain up to 50 verses within one chapter. The selected installed edition validates its verse numbering; missing verses are never borrowed from another translation.

In Gutenberg's **Bible passage · Daily Scripture** block, type the reference into **Quick reference**, then choose **Apply reference**. Edition-specific validation runs before replacing the structured book/chapter/verse controls. Those controls remain available.

```text
[daily_scripture_passage reference="John 3:16–18" translation="webbritish-2020" heading_level="h2"]
```

The `reference` parameter overrides the structured coordinates. Both reading and passage shortcodes support `heading_level="h2"` through `h6`; an empty value inherits the website setting, initially H3. This changes document structure independently of visual font size. Gutenberg's daily-reading block and the shared builder display settings also offer this choice.

## Exclude content

In the post/page editor, check **Daily Scripture references → Do not automatically link Bible references in this content**. For a smaller area, add the CSS class `ds-no-references` in the block's Advanced settings, or use `data-ds-no-references` in HTML. Already linked references are never linked again. Detection is limited to 60 references and 256 KiB of rendered content per call; text split across HTML elements is not combined.

## Privacy and external links

The WordPress Privacy Policy Guide includes a Daily Scripture text suggestion describing local texts, explicit provider downloads, preview requests and external reference links. Adapt it to your hosting and enabled services. Ordinary reference links keep the separate Bibleserver translation setting; the preview's label identifies the local edition actually shown. No newsletter subscription or additional tracking is activated by a link.
