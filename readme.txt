=== Chatling AI ===
Contributors:      jeffreyhaug
Tags:              chatbot, chatling, ai, live chat, customer support
Requires at least: 5.6
Tested up to:      6.7
Requires PHP:      7.4
Stable tag:        1.1.2
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Embed your Chatling.ai AI chatbot on every page of your WordPress site with a simple settings page — no code editing required.

== Description ==

**Chatling AI** is a lightweight plugin that lets you add the [Chatling.ai](https://chatling.ai) chat widget to your WordPress site without touching a single line of theme code.

**Features:**

* Simple admin settings page under **Settings → Chatling AI**
* Enable / disable the widget with a single checkbox — no need to delete the plugin
* Paste in your Chatbot ID and the embed script is automatically added to every front-end page
* Optional teaser bubble with delay and max page loads
* Optionally use your site search box to open Chatling, and hide the floating chat icon
* Lightweight — no JavaScript bundles or database tables; small inline CSS/JS only for the optional teaser, search and shortcode features
* Fully compatible with block themes, classic themes, and page builders

**How it works:**

Chatling.ai generates a short embed snippet for each chatbot you build. This plugin stores your Chatbot ID in the WordPress options table and injects the official Chatling embed script into your site's footer — exactly as Chatling recommends.

== Installation ==

1. Upload the `chatling-ai` folder to the `/wp-content/plugins/` directory, or install the plugin through the **Plugins → Add New** screen in WordPress.
2. Activate the plugin through the **Plugins** screen.
3. Go to **Settings → Chatling AI**.
4. Enter your **Chatbot ID** (found in your Chatling.ai dashboard under your chatbot's embed settings).
5. Check **Enable Chatbot** and click **Save Settings**.

The chat widget will now appear on every page of your site.

== Frequently Asked Questions ==

= Where do I find my Chatbot ID? =

Log in to [chatling.ai](https://chatling.ai), open your chatbot, go to **Settings → Embed on website**, and copy the value of `chatbotId` from the embed snippet.

= Can I disable the widget temporarily without uninstalling the plugin? =

Yes. Uncheck **Enable Chatbot** on the settings page and save. The embed script will stop loading immediately, and no trace of Chatling will appear on the front end.

= Does this plugin work with caching plugins? =

Yes. The Chatbot ID and enabled state are stored in WordPress options. Clear your cache after changing settings so visitors see the updated state.

= Does this plugin collect any data? =

This plugin does not collect, store, or transmit any data itself. All chat interactions are handled directly by Chatling.ai. Please review the [Chatling.ai privacy policy](https://chatling.ai/privacy) for details on their data practices.

= Is this plugin affiliated with Chatling.ai? =

No. This is an independent, open-source integration plugin. Chatling.ai is a separate service with its own terms and pricing.

== Screenshots ==

1. The **Chatling AI Settings** page — enter your Chatbot ID and toggle the widget on or off.

== Changelog ==

= 1.1.2 =
* Added [chatling type="icon"] to show only a search icon that opens the chat.

= 1.1.1 =
* [chatling] search field is now typeable: press Enter to open the chat with your question copied to the clipboard.
* Improved search field styling.

= 1.1.0 =
* Added teaser bubble with delay and max page loads.
* Added option to open Chatling from the site search box and to hide the floating chat icon.
* Added [chatling] shortcode.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.1.2 =
Adds an icon-only [chatling type="icon"] option.

= 1.1.1 =
The [chatling] search field now accepts typed text.

= 1.1.0 =
Adds teaser bubble, search-as-chat, hide-icon option and [chatling] shortcode.

= 1.0.0 =
Initial release. No upgrade steps required.
