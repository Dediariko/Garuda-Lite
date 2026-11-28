=== Garuda Lite ===
Contributors: dediariko
Tags: blog, news, two-columns, right-sidebar, custom-logo, custom-menu, featured-images, threaded-comments, translation-ready, editor-style, wide-blocks, block-patterns, block-styles, footer-widgets, sticky-post, theme-options
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A light, fast magazine theme: pillar homepage, category rows, dark mode, and a sticky table of contents. No jQuery, no page builder.

== Description ==

Garuda Lite is a minimal, fast magazine theme for blogs and news sites. The homepage leads with one large pillar article and three companions, followed by numbered article rows for your featured categories. Single posts use a three-column desktop layout: the featured image spans the left and centre columns, a sticky table of contents sits on the left, the article body in the centre, and Popular Posts on the right. On phones and tablets the table of contents is a floating button with a slide-in panel, and wide tables stack into labelled cards instead of scrolling sideways.

Everything is built for speed and search:

* No jQuery, no page builder, no external requests. The only font is Plus Jakarta Sans, self-hosted from the theme itself, with `font-display: swap` and a preload.
* The hero image is preloaded with `fetchpriority="high"` and a matching `sizes` attribute; non-critical CSS loads asynchronously on single posts; the theme JavaScript is deferred.
* Semantic HTML (`header`, `nav`, `main`, `article`, `aside`, `footer`) and exactly one H1 per page. No SEO output of its own — titles, meta and schema are left to your SEO plugin.
* Dark mode that respects the visitor's system preference and remembers the choice.
* Translation-ready, with a `languages/garuda-lite.pot` file included.

Customizer options (Appearance > Customize > "Garuda Lite — Social & Footer"): five social profile URLs, footer text, sidebar "About" text, a toggle for the self-hosted font, the featured categories shown on the homepage, drawer, icon rail and sidebar (tick the categories by name — the order from top to bottom is the display order, default `guide,statistics,news`), and a toggle for the footer theme credit. The Simple Menu (Appearance > Customize > "Garuda Lite — Simple Menu") lets you tick the pages and categories that go into the main drawer menu, add custom links, and pick a parent for any item to make it a sub-menu (one level). Every drawer menu item shows a small inline SVG icon to the left of its label (20 built-in icons, no icon font, no extra requests); pick an icon per item in "Menu order" — "Automatic" chooses one from the item type and title (e.g. Home, About, Contact, category), or choose "No icon" to hide it. When the Simple Menu is empty, the drawer shows the WordPress Primary menu (Appearance > Menus) as usual, including any sub-menu items you arranged there, with automatic icons as well; without a menu at all, it falls back to Home plus your featured categories.

The footer shows a "Theme by Garuda Website" credit linking to https://www.garuda.website/ . You can remove it from the Customizer or with the `garuda_lite_show_footer_credit` filter.

== Installation ==

1. In your WordPress admin, go to Appearance > Themes > Add New, search for "Garuda Lite", and click Install, then Activate. Or upload the `garuda-lite.zip` file via Appearance > Themes > Add New > Upload Theme.
2. Leave Settings > Reading on "Your latest posts" for the pillar homepage, or set a static front page — a static front page shows that page's content, and your Posts page shows the blog index.
3. Create the categories you want featured (for example `guide`, `statistics`, `news`), mark one or more posts as Sticky for the pillar slot, and add a Primary menu (Appearance > Menus). Without a menu, the theme falls back to Home plus your featured categories.
4. Optional: add your social profile URLs and footer text in Appearance > Customize > "Garuda Lite — Social & Footer", and set a custom logo in Appearance > Customize > Site Identity.

== Frequently Asked Questions ==

= Does Garuda Lite load Google Fonts? =

No. Plus Jakarta Sans is bundled in the theme (`assets/fonts/plus-jakarta-sans-latin.woff2`) and served locally. No request ever leaves your site for fonts. You can switch to system fonts from the Customizer ("Use the theme’s local Plus Jakarta Sans" off).

= How do I build the main menu without the WordPress menu editor? =

Appearance > Customize > "Garuda Lite — Simple Menu". Tick the pages and categories you want in the drawer menu, add custom links (label + URL) with "Add link", and in "Menu order" pick a parent for any item to make it a sub-menu — tap the thin chevron next to a parent link in the drawer to open or close it on phones. In the same "Menu order" row, pick an icon for each item (dropdown + small preview; "Automatic" picks from the item type and title, "No icon" hides it). The order from top to bottom is the display order (new ticks go to the end). Leave the Simple Menu empty to use the WordPress Primary menu (Appearance > Menus) instead, including its sub-menus. Changes apply after Publish.

= How do I choose which categories appear on the homepage? =

Appearance > Customize > "Garuda Lite — Social & Footer" > "Featured categories". Tick the categories by name — each row shows how many posts the category has, and empty categories are greyed out. The order from top to bottom is the display order (new ticks go to the end). Untick all to hide all category rows. The same list feeds the drawer menu, the desktop icon rail, and the sidebar category list. Changes apply after Publish.

= How do I remove the footer credit? =

Appearance > Customize > "Garuda Lite — Social & Footer" > uncheck "Show the theme credit in the footer". Developers can also use the filter: `add_filter( 'garuda_lite_show_footer_credit', '__return_false' );`

= Does the theme work with SEO plugins? =

Yes. Garuda Lite outputs no meta description, Open Graph tags or schema of its own, so plugins such as Yoast SEO or Rank Math can manage titles, descriptions and structured data without duplicates.

= Where is the table of contents on mobile? =

A round "Contents" button sticks to the right edge of the screen on phones and tablets (it appears when an article has at least two headings). Tap it to open the slide-in panel.

= Why do I see no social icons? =

Social icons only appear for profiles whose URL you filled in (Appearance > Customize > "Garuda Lite — Social & Footer"). Empty profiles show no icon at all.

== Screenshots ==

1. Homepage — pillar article, companion cards, and numbered category rows.
2. Single post — three-column desktop layout with sticky table of contents and Popular Posts.
3. Dark mode — the same article with the dark theme.
4. Mobile — homepage at phone width with the bottom navigation bar.

== Changelog ==

= 1.1.0 =
* WordPress.org readiness release (includes the 1.0.1/1.0.2 card-padding tweaks).
* Removed plugin-territory features: SEO schema JSON-LD output, share buttons, and the Customizer "create category" AJAX tool — titles, meta, schema and sharing are left to plugins.
* The theme no longer strips other plugins' table-of-contents output or assets, no longer deletes block template customizations on activation, and no longer removes core emoji/manifest hooks.
* Front page now honours Reading Settings: a static front page shows its own content, the Posts page shows the blog index, and homepage category queries are capped with a "View all" link.
* Social icons render only for profiles with a URL filled in; footer legal links render only for pages that exist.
* Accessibility and i18n: corrected heading levels, restored the comment cookies-consent field, dark mode applies before first paint, Customizer control strings are translatable, and the translation template was regenerated.

= 1.0.0 =
* Initial public release of Garuda Lite.
* Pillar homepage (1 large + 3 companion cards), numbered category rows, Popular Posts sidebar.
* Three-column single post layout with sticky table of contents and floating Contents button on mobile.
* Comments: threaded list with avatars, reply form, closed-comments and password-protected states, styled to match the theme.
* Dark mode (system preference + saved choice), drawer menu, desktop icon rail, mobile bottom bar.
* Self-hosted Plus Jakarta Sans (OFL), hero preload, deferred JS, async non-critical CSS.
* One H1 per page; SEO meta and schema are left to SEO plugins.
* Customizer: social links, footer text, About text, local-font toggle, featured categories, footer-credit toggle.
* Customizer "Simple Menu": tick pages + categories, custom links, pick a parent per item for one-level sub-menus in the drawer (tap the chevron to open/close on phones), pick an inline SVG icon per item (Automatic / a named icon / no icon); empty Simple Menu falls back to the WordPress Primary menu (depth 2, automatic icons), then to Home + featured categories.
* Translation-ready (`languages/garuda-lite.pot`).

== Resources ==

* Plus Jakarta Sans font — Copyright 2020 The Plus Jakarta Sans Project Authors (https://github.com/tokotype/PlusJakartaSans), SIL Open Font License 1.1 (https://scripts.sil.org/OFL). Bundled file: `assets/fonts/plus-jakarta-sans-latin.woff2`; full license text: `assets/fonts/OFL.txt`.
* All icons are original inline SVG drawn for this theme (no icon font, no third-party icon set, no external requests).
* Screenshot: taken from a clean Garuda Lite installation with demo content created for the screenshot.

== Privacy ==

Garuda Lite does not collect, store or transmit any personal data, and makes no external requests (the font is self-hosted). The only browser storage it uses is a `localStorage` entry (`garuda-lite-theme`) that remembers the visitor's dark-mode choice on their own device.

== Upgrade Notice ==

= 1.1.0 =
WordPress.org readiness release: plugin-territory features (schema output, share buttons, category AJAX) were removed and the front page now honours Reading Settings. If you relied on the theme's schema or share buttons, install a plugin for those instead.

= 1.0.0 =
Initial public release.

== Credits ==

* Font: Plus Jakarta Sans — Copyright 2020 The Plus Jakarta Sans Project Authors (https://github.com/tokotype/PlusJakartaSans), SIL Open Font License 1.1 (https://scripts.sil.org/OFL). File: `assets/fonts/plus-jakarta-sans-latin.woff2`; full license text: `assets/fonts/OFL.txt`.
* Garuda Lite is an original WordPress theme by Garuda Website (https://www.garuda.website/), released under the GNU General Public License v2 or later. Full license text: `LICENSE`.
