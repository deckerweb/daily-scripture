# Dashboard and Multisite · Daily Scripture 1.3.0

[User guide](English.md) · [FAQ](FAQ-English.md) · [Deutsch](Dashboard-und-Multisite.md)

![Available dashboard readings in their own settings area](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/dashboard-settings-en.png)

![One daily passage in two Bible editions](https://raw.githubusercontent.com/deckerweb/daily-scripture/main/assets/screenshots/dashboard-en.png)

The widget can show the same AO Lab reference in German and English, with grouped source notices.

Each dashboard user can choose their own verse size (14, 16 or 18 px), spacing and layout under **Display options** (adjust view). These preferences apply only to that user on the current site. Source headings and date formats follow site settings; colors use the personal WordPress admin accent. The admin preview shows this color context, not the widget's personal reading preferences.

Default headings are **Die Losungen** and, on German-language sites, **Das Wort für heute**. English-language sites use **The Word for Today** for Bible 2.0. Custom global headings also apply to the dashboard; blocks and builder elements can override them. An empty date-format field follows WordPress.



Six additional annual readings with fixed editions and two AO Lab editions of the same daily passage are also available. Identical AO editions appear once; different German/English editions remain side by side.

## Personal readings

Define available readings in **Daily Scripture → Dashboard**: Die Losungen, Bible 2.0 and up to six passages from installed local Bible editions (up to 50 verses in one chapter). Save the website settings, then open **Display options** in the widget. Select one or more readings and use **Move up / Move down** to order them. Without JavaScript, numeric positions remain available. No configured readings produces a quiet notice; missing yearly data or an unavailable edition is reported per reading. Personal choices do not change website output. Full JSON settings exports include the reading definitions; design-only and older exports leave them unchanged. Install the required editions on the destination website before saving imported passage definitions.

The Network Admin widget uses a personally selected active website in the current network and visibly names it. When only the main website is active, it is used automatically. With multiple active websites or network activation, select the source website; save once after changing it to load its configured readings, then choose your personal selection. An unavailable previous website falls back with a notice. The network widget is available when the plugin is active on the main website or network-wide; activation only on a subsite does not load it in Network Admin. The website widget switch affects that website's dashboard; the network reading view is independent. Website choices are paginated in groups of 50. No separate network Bible storage is created.

Color controls use the modern WordPress color picker in a WordPress modal, with direct hex entry and optional text-color inheritance. Changes remain in the form until you save the settings.


For network activation, use **Network Admin → Plugins → Daily Scripture → Network Activate**. Website data stays separate.
