# Updates and shared components

[Deutsch](UPDATER-de.md)

This documentation applies to Daily Scripture on single-site WordPress installations and websites in Multisite.

Daily Scripture embeds [deckerweb Updater 2.4.0](https://github.com/deckerweb/deckerweb-updater/tree/v2.4.0) in `includes/deckerweb-github-release-updater-v2.php` (SHA-256 `08368ba24e77396b83683b8cd39c81dea9990f14f79204a85995456c363ba2cf`), GPL-2.0-or-later, by David Decker – DECKERWEB. It derives from the updater supplied with Brand Admin Schemes. The adapter uses the class returned by the pinned runtime, including when an older V2 class is already loaded. Other hosts and their hooks remain unchanged. The original V1 copy remains for compatibility and is not loaded by Daily Scripture.

Only stable public releases from `https://github.com/deckerweb/daily-scripture` are offered. Public hosts require no credentials. The host adapter supplies translated engine messages through `daily-scripture`, local SVG/PNG icons and German/English low/high-resolution banners. Automatic updates remain the administrator’s choice.

Metadata uses validated HTTPS, no redirects, a six-second limit and a 512 KiB response limit. Successful responses are cached for 30 minutes, failures for 10 minutes. No verses or settings are transmitted. A release ZIP is preferred; the GitHub source archive is a fallback. Package validation checks the exact main file, name, Update URI, newer version equal to the offered update and candidate WordPress/PHP requirements, including native bulk-update contexts. HTTPS and repository control provide package trust; the updater does not add a cryptographic release signature.

The shared [deckerweb Library 1.3.0](https://github.com/deckerweb/deckerweb-plugin-library/tree/v1.3.0), GPL-2.0-or-later, is embedded in `includes/deckerweb-plugin-library/`. Its manifest pins runtime files. One compatible runtime is elected across installed hosts. The online catalog is optional and off by default; enabling it contacts the configured approved Raw GitHub feed. The catalog governs discovery and first installation. Updates of installed plugins use normal WordPress update offers and remain independent of catalog versions, online/offline settings and catalog errors. No extra GitHub polling is performed while browsing the Library. This plugin retains its direct updater. Component translations use the host domain. Final-host uninstall cleans component caches and temporary files; settings and installed plugins remain by default. The Library’s separate deletion option affects only Library settings and records, never installed plugins or their content.

For confidential reports, use [the host security policy](SECURITY.md).
