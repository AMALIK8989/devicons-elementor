=== Devicons for Elementor ===
Contributors: amalik8989
Tags: icons, devicon, elementor, gutenberg, developer icons
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds 1200+ Devicon programming/framework icons to WordPress with a visual picker, shortcode, Gutenberg block, and native Elementor integration.

== Description ==

**Devicons for Elementor** brings the popular [Devicon](https://devicon.dev) icon set into WordPress.

Features:

* 1200+ icons covering programming languages, frameworks, databases, and dev tools
* Built-in visual icon picker with live search
* `[devicon]` shortcode with size, color, alignment, link, and hover-effect options
* Native Gutenberg block ("Devicon") with full inspector controls
* Native Elementor integration:
  * A "Devicons" tab appears inside Elementor's built-in Icon control, usable in Icon, Icon Box, Icon List and any other widget with an icon field
  * A dedicated "Devicon" Elementor widget with size, color, alignment, padding, and hover-animation controls
* Lightweight: uses an icon font (not hundreds of image requests)
* Admin page to browse every icon and copy ready-made shortcodes
* Loads the Devicon font site-wide by default, so raw markup works anywhere: `<i class="devicon-python-plain"></i>`, `<i class="devicon-python-plain colored"></i>`, in theme templates, other page builders, or custom HTML, with no shortcode/block required. Can be turned off in the Devicons settings page.

== Installation ==

1. Upload the plugin zip via Plugins → Add New → Upload Plugin, or extract it into `wp-content/plugins/`.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to the new "Devicons" menu item to browse icons, or start using the shortcode / block / Elementor widget right away.

== Usage ==

**Shortcode:**
`[devicon name="react" variant="original" size="64" color="#61DBFB" align="center" hover="grow"]`

Or paste the exact class straight from a raw `<i>` tag using the `icon` attribute:
`[devicon icon="devicon-adonisjs-original-wordmark" colored="yes" size="64"]`
`[devicon icon="devicon-adonisjs-original-wordmark colored" size="64"]` (also works — "colored" in the pasted class is detected automatically)

**Gutenberg:** Insert the "Devicon" block and click "Choose Icon" in the sidebar.

**Elementor:** Drag in the "Devicon" widget, or use any widget with an Icon control and pick the "Devicons" tab in the icon library popup.

**Raw HTML (any theme file, custom HTML block, other page builders):**
`<i class="devicon-adonisjs-original"></i>`
`<i class="devicon-adonisjs-original colored"></i>`
`<i class="devicon-adonisjs-original-wordmark"></i>`
`<i class="devicon-adonisjs-original-wordmark colored"></i>`

Each icon may have several style variants (`plain`, `original`, `line`, `-wordmark` versions of these, etc.) — add the `colored` class to any of them to use the icon's official brand color instead of inheriting the surrounding text color.

== Frequently Asked Questions ==

= Does this require Elementor? =
No. The shortcode and Gutenberg block work with or without Elementor. Elementor integration is loaded automatically only if Elementor is active.

= Where do the icons come from? =
The bundled icon font is from the open-source Devicon project (MIT licensed).

== Changelog ==

= 1.0.1 =
* Security hardening: whitelist-validated color values, restricted link targets, clamped icon size range, added defense-in-depth capability checks, and added a minimum PHP/WordPress version guard on activation.

= 1.0.0 =
* Initial release.
