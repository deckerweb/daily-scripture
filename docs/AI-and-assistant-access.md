# AI and assistant access

[Deutsch](KI-und-Assistenzzugriff.md) · [Guide](English.md)

![Assistant access in settings](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/assistance-en.png)

Under **Daily Scripture → Settings & backup → AI and assistant access**, choose the permissions for your current WordPress account on this website. All start disabled. An application password or connected AI account alone does not grant these functions.

## Requirements and setup

Daily Scripture continues to work with WordPress 6.6 and PHP 8.1. The optional assistant functions require **WordPress 6.9 or later and PHP 8.2 or later**, plus the bundled deckerweb Abilities component. No connector or account is installed or connected automatically.

Use a compatible authenticated WordPress Abilities client, the separate official MCP Adapter, or WPVibe. Configure the connector independently and discover the actual Daily Scripture functions. Local availability does not verify a cloud connection. These permissions restrict Daily Scripture's abilities, not every generic tool a connector might expose.

Enable only the phases you need: reading, pure preview, proposal creation, confirmation of risky proposals, applying proposals, and checking previous results. Assistant writes additionally need **Authorize assistant writes for this account**. Save with the normal settings button. To revoke access, clear the corresponding permissions and save; rights are checked again before application. Other accounts and other websites do not inherit your grants.

## Available functions

- `daily-scripture/status`: bounded plugin version and current site identity.
- `daily-scripture/change-settings-read` and `-preview`: read or calculate the supported ordinary settings without saving a change.
- `daily-scripture/change-settings`: propose source, display, typography, color and dashboard-visibility changes. Only explicitly listed fields are accepted; omitted fields stay unchanged.
- `daily-scripture/change-cleanup-read`, `-preview` and `daily-scripture/change-cleanup`: inspect or propose the future uninstall data policy separately.
- Each change function has matching `-apply` and `-result` functions. Inspect their actual schemas instead of guessing transport methods.

Ordinary proposals contain exact changes and may be applied by the authorized assistant without another confirmation prompt. Risky uninstall-policy proposals require the assistant to show the returned before/after, effects and warning, obtain agreement in chat, and apply that exact proposal using its bound confirmation token. This is delegated trust in the assistant, not independent proof of a human click. The token must not be logged or published.

A proposal does not change settings. Applying it is a separate step, with current account/site permissions, a fresh baseline check and one stable request ID. Keep that ID for retries. A stale proposal is rejected. After an uncertain outcome, query the original result; do not automatically repeat the change or create another proposal. There is no universal Undo guarantee.

## Scope and exclusions

These are site-local configuration functions. They do not download, import, overwrite or delete Bible texts or annual packages; they do not edit posts, personal dashboard selections, dashboard reading definitions, users, access grants, network settings or other plugins. Gutenberg, shortcodes and builder output continue to use existing settings normally. A network administrator chooses the intended site explicitly through the connector; no cross-site target argument is accepted.

Changing the uninstall policy does **not** delete anything immediately. If enabled, the existing explicit data-cleanup behavior applies only when the plugin is later uninstalled. Deactivation preserves data.

## Proposals, privacy and cleanup

The component stores bounded, non-autoloaded site-local proposal metadata: approved settings, before/after view, account/site binding, expiry and outcome. No credentials or Bible text collections are stored in proposals. New prepared changes and their confirmation expire 30 minutes after creation; records become eligible for maintenance after one day. Under **Expired assistant proposals**, run bounded cleanup batches when needed. Uncertain/executing outcomes and other hosts' records are preserved; cleanup is not an automatic deletion promise. Access grants are separate from portable JSON backups. A server-owned receipt in the settings option supports reconciliation and is not exported or writable through the functions.

Site Health includes a permission-aware local deckerweb Abilities section. It reports registration and grants, not a verified external connection. No telemetry or provider connection is created by the component. A separately connected service may process the allowed data under its own terms.

Reading, confirming or retrying never extends the stored deadline. Existing proposals retain their original expiry, including older ten-minute proposals. Once an outcome is recorded, an authorized retry with the same request ID may still return that outcome after expiry; it does not apply the change again.
