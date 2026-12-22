=== LW SEO ===
Contributors: lwplugins
Tags: seo, sitemap, schema, opengraph, breadcrumbs
Requires at least: 6.6
Tested up to: 7.2
Stable tag: 1.9.10
Requires PHP: 8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight SEO plugin for WordPress - minimal footprint, maximum impact.

== Description ==

LW SEO provides essential SEO features without the bloat. No upsells, no tracking, just clean and efficient SEO optimization.

= Features =

**Meta & Titles**

* Custom meta titles with template variables
* Title template and noindex setting for every public taxonomy, including WooCommerce product categories, tags and attributes
* Title template, archive title and noindex setting for every public custom post type
* Auto-generated meta descriptions
* Customizable title separator
* Canonical URLs, self-referencing on paginated archives, filterable (lw_seo_canonical_url)
* Optional removal of the category base (/category/news/ becomes /news/), with redirects from the old URLs and a check that never hides an existing page
* Per-post/page SEO settings via meta box

**Social Media**

* Open Graph tags for Facebook, LinkedIn, etc.
* Twitter Cards support
* Default social image for posts without featured image
* Custom OG title, description and image per post

**Technical SEO**

* XML Sitemap generation - built-in and custom post types included automatically, custom taxonomies opt-in
* Schema.org / JSON-LD structured data (Organization/Person), filterable (lw_seo_schema_node, lw_seo_schema_graph)
* Local business data, as a separate block or merged into the Organization as a single entity
* robots.txt optimization, with a live preview and physical-file conflict warning
* Breadcrumbs with shortcode and PHP function
* URL Redirect Manager (301, 302, 307, 410, 451), with a URL tester
* Regex redirect support
* CSV import/export, JSON import from All in One SEO, and bulk delete for redirects
* Import from Yoast SEO, Rank Math, SEOPress and All in One SEO (dry-run preview, never overwrites LW SEO data)
* Image sitemap (featured, in-content and WooCommerce gallery images) and a browser-readable sitemap view
* HTML sitemap with a shortcode and a block, cached
* 404 log (off by default) with hit counts and one-click redirect creation
* IndexNow (off by default) to notify participating search engines about changes; paused on sites that discourage search engines or are not in production
* Image alt and title templates (off by default), applied at display time
* 404 to homepage redirect option (after WordPress's own redirects for renamed slugs and guessed URLs)

**WooCommerce**

* Shop-wide default brand
* ProductGroup structured data for variable products (optional)
* Shipping details and merchant return policy in product offers
* Hidden products get noindex and leave the sitemap; out-of-stock products can be left out

**AI & LLM**

* llms.txt with a section per content type (pages, posts, custom post types), custom summary/intro, extra links and optional Markdown links; opt-in llms-full.txt
* Markdown endpoint (/md) for every post, page, term and product, with Accept-header negotiation and llms.txt v2 discovery links
* Content Signals (search / AI input / AI training) as a Content-Signal HTTP header, meta tag and robots.txt line
* AI crawler list grouped by purpose (training / search / user-triggered), with per-crawler and per-purpose blocking (GPTBot, ClaudeBot, Claude-SearchBot, Claude-User, OAI-SearchBot, ChatGPT-User, Google-Extended, Applebot-Extended, PerplexityBot, Perplexity-User, Meta, Amazon, Mistral AI, CCBot, AI2Bot, Bytespider)

**Cleanup**

* Remove shortlinks from head
* Remove RSD link
* Remove Windows Live Writer manifest

**Admin**

* Unified "LW Plugins" admin menu
* Quick search (Cmd/Ctrl+K) to jump to any section or setting
* Modern tabbed settings interface
* WordPress media library integration

= Template Variables =

Use these in your title templates:

* `%%sitename%%` - Site name
* `%%sitedesc%%` - Site tagline
* `%%title%%` - Post/page title (the archive title on a post type archive, e.g. the shop)
* `%%sep%%` - Separator character
* `%%excerpt%%` - Post excerpt
* `%%author%%` - Author name
* `%%category%%` - Primary category
* `%%term_title%%` - Taxonomy term title
* `%%searchphrase%%` - Search query
* `%%currentdate%%` - Current date

= Conflict Detection =

LW SEO automatically disables its output when detecting Yoast SEO, Rank Math, All in One SEO or SEOPress to prevent conflicts.

== Installation ==

1. Upload the `lw-seo` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu
3. Go to **LW Plugins → SEO** to configure

Or install via Composer:

`composer require lwplugins/lw-seo`

== Frequently Asked Questions ==

= Does this work with other SEO plugins? =

LW SEO detects Yoast SEO, Rank Math, All in One SEO and SEOPress and automatically disables its output to prevent conflicts.

= Can I import my data from another SEO plugin? =

Yes. LW SEO imports from Yoast SEO, Rank Math, SEOPress and All in One SEO: go to **LW Plugins → SEO → Import**, or run `wp lw-seo migrate yoast|rankmath|seopress|aioseo --dry-run`, then run it without `--dry-run`. Per-post titles, descriptions, canonical URLs, robots and social data, primary categories, title templates, social profiles and redirects are imported. Existing LW SEO data is never overwritten, the other plugin's data is left untouched, and the other plugin does not need to be active. See docs/migration.md for the full field list.

= How do I add breadcrumbs? =

Use the shortcode `[lw_breadcrumbs]` in your content or the PHP function `lw_seo_breadcrumbs()` in your theme.

= What is llms.txt? =

The llms.txt file provides information to AI crawlers about your website. See https://llmstxt.org/ for more details.

= How do I block AI crawlers like ChatGPT or Claude? =

Go to **LW Plugins → SEO → AI/LLM** tab and enable blocking for the crawlers you want to block. This adds the appropriate rules to your robots.txt.

= How do I set a default social image? =

Go to **LW Plugins → SEO → Social** tab and upload a default image. This will be used for Open Graph and Twitter Cards when a post has no featured image.

= Do I need to flush permalinks for the sitemap to work? =

No. Rewrite rules are flushed automatically on activation, whenever the sitemap is toggled, and on plugin update.

= Where can I find the sitemap? =

Your sitemap is available at `yoursite.com/sitemap.xml`. The addresses `/sitemap_index.xml` and `/wp-sitemap.xml` redirect to it, so a sitemap address submitted while another SEO plugin was active keeps working.

= How do I show an HTML sitemap? =

Add the `[lw_html_sitemap]` shortcode or the HTML sitemap block to a page. Choose the post types, taxonomies, items per section and order under **LW Plugins → SEO → Sitemap → HTML sitemap**.

= How do I find broken links? =

Turn on the 404 log under **LW Plugins → SEO → 404**. Missing URLs are listed with hit counts and a "Create redirect" action, or run `wp lw-seo not-found list`.

= Where can I find robots.txt and llms.txt? =

* robots.txt: `yoursite.com/robots.txt`
* llms.txt: `yoursite.com/llms.txt`

= Does LW SEO send data anywhere? =

Only if you turn on IndexNow. See External services below.

== External services ==

**IndexNow** (off by default). When you turn it on under Sitemap → IndexNow, LW SEO sends the address of public, indexable content to api.indexnow.org when it is published, updated or deleted, so participating search engines can recrawl it. Sent: your site's host name, the page URLs, a verification key generated on your site and the key file's URL. No personal data is sent. Nothing is sent while Settings → Reading discourages search engines or the environment type is not production. Terms: https://www.indexnow.org/terms , privacy: https://privacy.microsoft.com/privacystatement

== Screenshots ==

1. SEO meta box in post editor
2. Settings page - General tab with title templates
3. Settings page - Social tab with default image
4. Settings page - AI/LLM tab with crawler control
5. Settings page - Sitemap tab
6. Settings page - Advanced tab

== Changelog ==

= 1.9.10 =
* New: Category base removal (Advanced → Permalinks, off by default): `/category/news/` becomes `/news/`, and the old URLs redirect with a 301. A category whose short URL already belongs to a page, a WooCommerce page or another part of the site keeps its normal URL and is listed on the settings screen. The Rank Math import brings the setting over (#37, thanks to thomasgermain93).
* New: Title template, archive title and noindex setting for every public custom post type, also in the Rank Math import (#36, thanks to thomasgermain93).
* New: Single business entity (Local SEO, off by default): the LocalBusiness data is merged into the Organization node instead of a separate block (#34, thanks to thomasgermain93).
* New: Schema filters for developers: `lw_seo_schema_node`, `lw_seo_schema_graph` and `lw_seo_local_business_schema` (#34, thanks to thomasgermain93).
* Change: The Rank Math import also replaces the WooCommerce permalink switches when they are still at their default (off).
* Fix: The WebPage `@id` of the home page has the trailing slash (`https://example.com/#webpage`) (#35, thanks to thomasgermain93).
* Fix: A post type with the same name as a taxonomy no longer uses the title template and noindex setting of the taxonomy; set its own in the Content tab if it should stay out of search engines.
* Fix: Saving the settings keeps the title and noindex settings of a post type or taxonomy whose plugin is inactive at that moment.

= 1.9.9 =
* Update: Tested up to WordPress 7.2.
* Update: Development dependencies updated for open security advisories (build tooling only; the plugin code is unchanged).

= 1.9.8 =
* New: Redirect import also reads a redirects JSON export from All in One SEO (#29), in the Redirects tab and with `wp lw-seo redirect import`. Source, target, type and regex are taken over; disabled redirects are skipped; every row is checked like a CSV line, and a file that is not valid JSON imports nothing.
* Fix: Schema `inLanguage` is a standard language tag (`zh-CN`, `hu-HU`, the same as the page's `lang` attribute) instead of the WordPress locale (`zh_CN`) (#33).
* Fix: Schema `wordCount` counts words in any language (#33). Chinese, Japanese and Korean text counts each character as a word (a Chinese article showed about 3 words), and words with accented letters, such as Hungarian ones, are no longer split apart. Shortcodes are left out of the count.
* Fix: Redirect import keeps percent-encoded addresses (`/caf%C3%A9/`) in the imported file instead of cutting the encoded characters out.

= 1.9.7 =
* Fix: Admin quick search: moving the mouse over a result no longer breaks the dialog (a console error, and Enter or the arrow keys stopped working); the result under the pointer becomes the selected one.
* Fix: Regex redirects with `$1`-style references insert the matched part of the address percent-encoded, so accented captures produce a valid destination URL and a captured part only ever adds to the path.

= 1.9.6 =
* New: `/sitemap_index.xml` (used by other SEO plugins) and `/wp-sitemap.xml` (WordPress core) redirect to the LW SEO sitemap with a 301, so a sitemap address already submitted in Search Console keeps working after switching plugins.
* Fix: Redirects now work on addresses with accented or non-Latin characters, such as `/tag/café/` (#29). Browsers send these characters percent-encoded, and the redirect handler stripped the encoded part, so the address never matched its rule. The source can be entered either way (`/tag/café/` or `/tag/caf%C3%A9/`), in the admin, the redirect tester and imports alike. The same fix applies to the Markdown (`/md`) version of such pages.

= 1.9.5 =
* New: Admin quick search: a search field at the top of the sidebar (also Cmd/Ctrl+K) finds sections, cards and settings by name or help text, accent-insensitive, and opens the match: it switches to the tab, scrolls to the setting and highlights it. Recently opened results are listed first.

= 1.9.4 =
* Fix: Product offers have a `validFrom` date: the start of the sale for a sale price, otherwise the date the product was published. Search Console no longer reports "Missing field validFrom" for merchant listings. A `validFrom` already in the offer is kept.

= 1.9.3 =
* New: Every public taxonomy has a title template and a noindex setting under **Content → Taxonomies**, not only categories and tags: WooCommerce product categories, product tags and attributes and custom taxonomies too. The settings screen keeps them on save and `wp lw-seo option set title_<taxonomy> …` accepts them. The default is the category template (#26).
* New: Select several redirects in the Redirects list and delete them at once (#29).
* Fix: The Rank Math import brings over the title template and noindex setting of every public taxonomy (for example the "Brand: " prefix of product attribute pages) and the product archive title, not only the category and tag templates. A template still at the LW SEO default is replaced by the imported one; one you changed is kept (#26).
* Fix: When an empty variable leaves two separators next to each other in a title, only one is kept, so "%%term_title%% %%sep%% %%pagenumber%% %%sep%% %%sitename%%" also reads well on the first page (#26).

= 1.9.2 =
* Fix: IndexNow no longer sends anything from a site that discourages search engines (Settings → Reading) or whose environment type is not production, such as a staging or local copy of the database. Nothing is queued or sent and the key file is not served; the IndexNow screen and `wp lw-seo indexnow status` say why. The new `lw_seo_indexnow_active` filter overrides the decision (#25).
* Fix: The Rank Math import maps `%page%` to `%%pagenumber%%`, so imported titles no longer show a "1" on every first page (#22).
* Fix: `%%pagenumber%%` is empty on the first page of a paginated archive too, and a title that prints the page number itself no longer gets the page number a second time at the end (#22).
* Fix: `wp lw-seo redirect delete` takes several IDs (or the stable UUIDs, now shown by `redirect list`) and resolves them all before deleting, so deleting one no longer shifts the IDs of the others and removes the wrong redirect (#22).
* Fix: Structured data (JSON-LD) and term editor data are encoded more strictly, and the current page URL in the structured data is sanitized.

= 1.9.1 =
* New: `lw-seo/set-options` ability: AI agents (through LW Site Manager's MCP server) and REST clients can update the global LW SEO settings. Only the submitted keys change, each sanitized like a save on the settings screen; requires manage_options.

= 1.9.0 =
* New: Image sitemap: featured and in-content images (and WooCommerce gallery images) are listed in the XML sitemap; content inside shortcodes and non-media blocks is skipped. Filters: lw_seo_sitemap_images and lw_seo_sitemap_content_images.
* New: Browser-readable sitemap view (XSL stylesheet), can be turned off.
* New: HTML sitemap: [lw_html_sitemap] shortcode and an HTML sitemap block, cached, following the XML sitemap's noindex and exclusion rules.
* New: 404 log (off by default): records missing URLs with hit counts, an admin list with "Create redirect", and WP-CLI `wp lw-seo not-found`. Daily cleanup and a row cap.
* New: Redirect URL tester in the Redirects screen and `wp lw-seo redirect test <url>`.
* New: IndexNow (off by default): notifies participating search engines when public content is published, updated or deleted; the key file is served by the site; manual submit and log in the Sitemap screen; WP-CLI `wp lw-seo indexnow`.
* New: WooCommerce: shop-wide default brand.
* New: WooCommerce: ProductGroup structured data for variable products (optional).
* New: WooCommerce: shipping details and merchant return policy settings added to product offers.
* New: WooCommerce: hidden products get noindex and leave the sitemap; out-of-stock products can be left out of the sitemap.
* New: Image alt and title templates (off by default): fill missing or empty alt/title text at display time from %%image_title%%, %%image_caption%%, %%image_filename%% and the usual variables; the media library is not modified.
* New: Developer filters: lw_seo_post_noindex, lw_seo_woo_offer, lw_seo_woo_varies_by_map, lw_seo_html_sitemap_sections, lw_seo_html_sitemap_output.
* Fix: Invalid regular-expression redirects no longer emit PHP warnings; they are skipped.

= 1.8.8 =
* Fix: WooCommerce product pages carry a single Product in their structured data. When WooCommerce prints its own, LW SEO now adds its data to that one (description, images, brand, GTIN, reviews, seller) instead of printing a second Product with the same @id, so variable products keep WooCommerce's price range rather than a conflicting single price.
* Fix: The product GTIN is read from WooCommerce's GTIN, UPC, EAN or ISBN field as well as the older _gtin meta.
* New: lw_seo_woo_product_schema filter for the final Product markup, so a site can add shipping or return policy details.

= 1.8.7 =
* Fix: The migration results list shows each label and its number in separate columns again, instead of running them together.

= 1.8.6 =
* Fix: Running a Rank Math or Yoast migration no longer leaves a blank admin page when only some of the migration warnings apply.

= 1.8.5 =
* Fix: The admin Docs link now opens the plugin's page on docs.lwplugins.com, in Hungarian for Hungarian admin users.

= 1.8.4 =
* Change: the code that works with Bricks, Polylang, WooCommerce and LW Site Manager is loaded only while that theme or plugin is active.
* Change: `wp lw-seo bricks import` is available only while Bricks (or a Bricks child theme) is the active theme.
* Change: LW SEO requires PHP 8.0 (was 8.2), like the other LW plugins.
* Fix: product pages printed two og:type tags (article and product) and article publish times; with the WooCommerce SEO setting on they now print one og:type product.

= 1.8.3 =
* Fix: a page set as the front page now uses its own SEO title, meta description, canonical URL, social title, description and image, and noindex/nofollow; the homepage title template and description are the fallback. Before, a static front page always got the homepage settings, so its own description and canonical were ignored.
* Fix: with Polylang, each translation of the front page uses its own values, and its default canonical is its own URL (for example /en/) instead of the default language's home page.
* Fix: with Polylang, the XML sitemaps and llms.txt list the content of every language; translations were missing because the queries were limited to the default language.

= 1.8.2 =
* Fix: the product category sitemap on WooCommerce shops left out most categories (every category with term meta but no WooCommerce sort order), because WooCommerce's menu-order sorting clashed with LW SEO's noindex filter. Taxonomy sitemaps now list terms by ID.

= 1.8.1 =
* New: SEO settings saved in Bricks (Page settings → SEO and Social media) are kept in sync with the LW SEO fields both ways: the document title, meta description, noindex/nofollow, and the social title, description and image. Saving in Bricks copies the values you changed into LW SEO, and saving in LW SEO copies them into Bricks on pages edited with Bricks. Cleared text is never copied, so neither side loses a value because the other one is empty; the noindex/nofollow switches follow both on and off. Bricks tags with an LW SEO counterpart are converted ({post_title} ↔ %%title%%, {site_title} ↔ %%sitename%% and so on); text with other tags is left alone.
* New: `wp lw-seo bricks import [--dry-run]` copies SEO settings saved in Bricks before into the LW SEO fields that are still empty. It only runs when you run it: updating does not change existing pages.
* Fix: SEO titles and descriptions entered in Bricks' page settings were ignored since 1.7.0 (LW SEO turns Bricks' own SEO tags off to avoid duplicates), so those pages lost their title, description and noindex.
* Change: a source can have only one redirect: adding one for a source that already has a redirect (in the Redirects tab, the REST API, `wp lw-seo redirect add` or a CSV import) is rejected with a message instead of creating a second redirect that could never match.
* Fix: per-post, per-term and home descriptions that contain variables such as %%title%% (common after importing from Yoast or Rank Math) are now filled in when displayed instead of being shown literally.
* Fix: running an import again no longer duplicates redirects.
* Fix: Yoast regex redirects that start with ^ (for example ^blog/(\d+)$) now match after import; the importer adds the leading slash LW SEO's paths have.

= 1.8.0 =
* New: import SEO data from SEOPress and All in One SEO (post and term titles, descriptions, canonical URLs, robots, social data, title templates and more), from the Import tab or `wp lw-seo migrate seopress|aioseo` (`--dry-run`, `--yes`). SEOPress: post and term SEO titles and descriptions, post canonical URLs, noindex (posts and terms) and nofollow (posts), Facebook/Twitter titles, descriptions and images, primary categories (product categories for products), per-post and per-term redirects and SEOPress PRO redirects (including regex, 410 and 451), the separator, home title and description, post/page/product, category/tag, product archive, author, date, search and 404 title templates, per-type noindex, Open Graph and Twitter Card on/off, card size, default social image, social profiles (the Twitter handle becomes an X profile URL), knowledge graph type, name and logo, and sitemap settings. All in One SEO: post SEO titles and descriptions, canonical URLs, noindex/nofollow (when the post does not use the default robots settings), Open Graph and Twitter titles, descriptions and custom images, primary terms, the separator, home title and description, post/page/product, category/tag, product archive, author, date and search title templates, per-type noindex, Open Graph and Twitter on/off, Twitter card type, default social image, social profiles, knowledge graph name and logo, and sitemap settings. All in One SEO's data is read from its own tables, so it works while All in One SEO is inactive.
* New: Template variables and smart tags are converted to LW SEO variables (`%%sitetitle%%` and `#site_title` become `%%sitename%%`, `#separator_sa` becomes `%%sep%%`, and so on). In a post's or term's own SEO title, description and social text, and in the home meta description, the SEOPress and All in One SEO importers fill in the variables with that post's or term's values at import time, so the saved text is final in the editor too. Variables LW SEO has no equivalent for are removed and listed in the import warnings, together with data that has no LW SEO field (keyphrases, extra robots flags, per-post schema).
* Change: The Import tab looks for data from all four supported plugins when it opens and shows a block only for the plugins it found data for.
* Change: An active SEOPress now counts as a conflicting SEO plugin, like Yoast SEO, Rank Math and All in One SEO: LW SEO skips its head tags while SEOPress is active. The notice on the settings screen names the active plugin and points to the Import tab.
* Change: `wp lw-seo migrate` also reports skipped posts, terms and redirects.

= 1.7.5 =
* Security: the public LW SEO REST endpoints no longer return SEO data for posts of non-public post types (for example LW LMS courses and lessons), password-protected posts or terms of private taxonomies to visitors who may not read them.
* Security: the public author endpoint (`lw-seo/v1/meta/author/{id}`) now only returns data for users who have published posts in a public post type, like the WordPress users endpoint; other users require the list_users capability.

= 1.7.4 =
* Change: the LW Plugins overview page is now a searchable table showing each LW plugin's status and version, with one-click activation for installed plugins; it always uses the newest version shipped by any active LW plugin.
* Fix: LW Site Manager's MCP server now lists this plugin's abilities (they were only reachable through REST).
* Change: developer docs: `lw_seo_markdown_frontmatter` and `lw_seo_markdown_body` now document their second argument as `WP_Post|WP_Term $object` (it is a `WP_Term` on category, tag and other term archives, so a `WP_Post` type hint threw a TypeError there), and the hooks whose release is recorded in this changelog carry `@since` tags (1.6.0, 1.6.2, 1.7.3).

= 1.7.3 =
* Fix: Descriptions and other generated outputs no longer bypass content restriction plugins. The meta, Open Graph and Twitter descriptions (also in the REST API), the product schema description, the %%excerpt%% variable, the Markdown (/md) excerpt and product short description, and the llms.txt descriptions now read the excerpt the standard WordPress way, so a membership or paywall plugin that hides the excerpt hides it there too. Password-protected posts get no generated description.
* New: Developer filter `lw_seo_meta_description` ($description, $post, $context) to change or empty any post description before output, including ones typed in the editor. Contexts: meta, og, twitter, schema, markdown, llms.
* Change: The REST API post description is now the same as the head meta description (the excerpt, cut to 30 words when automatic) instead of the first 160 characters of the content.

= 1.7.2 =
* Fix: "Requires at least" raised to WordPress 6.6 - the React settings screen needs the react-jsx-runtime script core registers from 6.6; on older versions the page stayed blank.

= 1.7.1 =
* Fix: Notices from themes and other plugins (for example a theme's purchase-code or recommended-plugins notice) could show on the LW SEO screen. They are now kept off every LW Plugins screen, whatever their markup.
* Fix: The "settings screen files are missing" notice is no longer hidden by the notice isolation.

= 1.7.0 =
* New: settings screen built with WordPress components: side navigation, a top bar with Save/Discard and a Cmd/Ctrl+S shortcut, loading skeletons and a mobile layout; only changed settings are saved, so saving one tab never resets another.
* New: "LW SEO" panel in the block editor's document sidebar (SEO title and description with counters, noindex/nofollow, social fields, canonical URL, content signals, markdown override), saved with the post through a new lw_seo REST field; the classic meta box stays for the classic editor.
* New: redirect manager rebuilt as a filterable, searchable table with add/edit forms, CSV import/export and inline validation; every redirect gets a stable ID.
* New: admin REST API under lw-seo/v1/admin/ (settings, redirects, migration) for users with manage_options.
* New: Bricks compatibility: while LW SEO renders the head, the Bricks theme's own SEO meta tags are turned off, and its Open Graph tags too when LW SEO's Open Graph is enabled.
* New: Hungarian translation of the whole new interface, including the block editor panel, the term fields and the FAQ block.
* Change: the term edit screen's SEO fields are rendered by the new interface (social and AI sections collapsible) and still save with the core term form.
* Change: settings are no longer registered through the Settings API, so migrators and WP-CLI writing lw_seo_options no longer have unsent settings reset to off.
* Change: the classic settings page, its stylesheet and the redirects/migration AJAX handlers were removed.
* Fix: the per-day opening hours on the Local SEO tab were never saved; they are now stored and appear in the LocalBusiness schema and shortcodes.
* Fix: title templates containing %%date%%, %%category%% or other variables that start like a percent-encoded character were damaged on save.
* Fix: a regex redirect source starting with ^ got a slash in front of it and never matched; regex sources are now stored as written, and patterns saved by earlier versions are repaired when matched, including $1 in the destination.

= 1.6.2 =
* New: Shop title template (title_ptarchive_product, "Shop Title" on the WooCommerce tab); post type archives use a title_ptarchive_{post_type} template when one is set, and %%title%% there is the archive title.
* New: lw_seo_canonical_url filter for the canonical URL LW SEO prints (og:url follows it); returning an empty string prints no canonical tag.
* New: lw_seo_sitemap_excluded_ids filter for post IDs to leave out of the XML sitemap.
* Fix: paginated term and author archives, and a front page listing posts, pointed their canonical and og:url at page 1; /page/2/ and later now point at themselves, like post type archives (shop) and the posts page already did. Paginated posts (<!--nextpage-->) and comment pages take WordPress's own canonical for that page.
* Fix: singular pages carried two rel="canonical" tags, LW SEO's and WordPress core's (disagreeing when a custom canonical was set); core's is now removed whenever LW SEO prints one, and wp_get_canonical_url() returns the custom canonical.
* Fix: a custom SEO title on a post, page, product or the posts page kept WordPress's "- Site Name" suffix; it now replaces the whole title, the same as a custom term title.
* Fix: post type archives, including the WooCommerce shop, got no title template.
* Fix: the WooCommerce Product schema could list reviews without aggregateRating when WooCommerce's cached rating count was stale; the rating is now recounted from the approved rated reviews in that case.
* Fix: the XML sitemap listed the WooCommerce cart, checkout and my account pages, which WooCommerce marks noindex.
* Fix: with "Redirect 404 to homepage" on, a renamed post or product's old URL redirected to the homepage (302) instead of its new URL (301); the homepage redirect now runs after WordPress's own 404 redirects.
* Update: GitHub Actions use actions/checkout v7; PHPStan runs against the WooCommerce 11.1 stubs.

= 1.6.1 =
* Fix: llms-full.txt and the /md Markdown endpoint now include the content of pages built with Bricks; they came out as a URL and a title only, because Bricks keeps a page's content in its own data, not in post_content.
* Fix: every llms-full.txt entry now carries the post's SEO description (or excerpt), so no entry has less than its llms.txt line, also for pages whose text comes from a theme template or custom fields.
* New: robots.txt lists /llms-full.txt next to /llms.txt (as a comment) when it is enabled.

= 1.6.0 =
* New: Sitemap — every public custom post type is included automatically, with a per-type off switch on the Sitemap tab; custom taxonomies are opt-in; tags get their own toggle alongside categories.
* New: Sitemap — post/taxonomy providers are built lazily, so a type registered later on init (ACF, CPT UI, etc.) is still picked up; per-type sitemap URLs accept hyphens and digits (sitemap-case-study.xml, sitemap-top-10.xml).
* New: Sitemap — noindex post types/taxonomies and individually noindexed or password-protected posts are left out; the documented filters lw_seo_sitemap_post_types, lw_seo_sitemap_exclude_post and lw_seo_sitemap_urls are now actually implemented.
* New: llms.txt — rewritten to the llmstxt.org v2 structure: one section per post type (pages in menu order, others newest first), with the post type name appended to a heading when two types share a label or one is literally named "Optional".
* New: llms.txt — admin-configurable summary and free-text introduction, per-section item limit (default 100, max 500), descriptions from the SEO description or excerpt.
* New: llms.txt — optional "Extra links" textarea (Title | URL | optional description per line, always last under "Optional"), optional Markdown links (section links point at /md instead of the HTML URL), opt-in /llms-full.txt (1 MiB cap), and the new lw_seo_llms_txt_post_types filter.
* New: Markdown endpoint — Accept-header negotiation now honours q-values, subdirectory-aware request handling, the front page's Markdown is served at /md/.
* New: Markdown endpoint — llms.txt v2 discovery links (rel="alternate" type="text/markdown", rel="describedby") in <head> and as Link headers; the Markdown response itself sends a rel="canonical" Link header back.
* New: Markdown endpoint — HTML-to-Markdown converter rewritten: Gutenberg images/tables/captions, nested/ordered lists, blockquotes, hr/br, language-tagged and self-sizing code fences, lazy-loaded images; navigation/form noise stripped.
* New: AI crawlers — registry refreshed from vendor documentation, 22 tokens (GPTBot/OAI-SearchBot/ChatGPT-User, ClaudeBot/Claude-SearchBot/Claude-User, Google-Extended, Applebot-Extended, PerplexityBot/Perplexity-User, meta-externalagent/meta-webindexer/meta-externalfetcher, Amazonbot/Amzn-SearchBot/Amzn-User, MistralAI-Training/MistralAI-Index/MistralAI-User, CCBot, AI2Bot, Bytespider), grouped by purpose with "block all training / search / user-triggered" toggles on top of the per-crawler toggle; new lw_seo_ai_crawlers filter.
* New: Content Signals — three-state values (not specified / allow / disallow) and a standard Content-Signal HTTP header, alongside the existing ai-content-signals meta tag.
* New: robots.txt — Content-Signal line and the Content Signals Policy text inside the User-agent: * group whenever a signal is set; live preview and physical-file warning on the Advanced tab and via wp lw-seo robots preview.
* New: Admin UI — notice when another SEO plugin (Yoast SEO, Rank Math, All in One SEO) is active; Sitemap tab per-type/tags/taxonomy toggles; AI/LLM tab restructured into Content Signals, llms.txt and crawler-group blocks.
* New: WP-CLI — wp lw-seo llms preview|flush|info, wp lw-seo robots preview, wp lw-seo crawlers list, extended wp lw-seo sitemap info, and wp lw-seo option set validated the same way the settings form is (typed bool/int, JSON map values with a key.subkey dot-path, choice-list validation); new docs/cli.md.
* New: Internals — Content\PostTypes and Content\Eligibility shared gates (backing the new lw_seo_post_is_eligible restrict-only filter), Admin\SettingsSanitizer extracted with int/map/textarea/choice support, Upgrader for per-version option migrations and rewrite flushes (new lw_seo_version option).
* Fix: Blocking "Claude-Web" did not block Anthropic's crawler; the setting now migrates to ClaudeBot.
* Fix: llms.txt linked the draft Privacy Policy page, listed the static front page twice, included noindex and password-protected posts, and showed HTML entities.
* Fix: Markdown on the HTML URL (Accept negotiation) had no Vary: Accept, so page caches could serve Markdown to browsers; q-values are honoured.
* Fix: Markdown frontmatter was invalid YAML for titles with apostrophes.
* Fix: HTML to Markdown lost Gutenberg images and tables, duplicated nested lists, flattened blockquotes and dropped hr/br.
* Fix: <strong>Note: </strong>text no longer loses the space after the bold text in Markdown (CommonMark ignores emphasis markers with inner whitespace).
* Fix: robots.txt was generated outside the robots_txt filter, dropping other plugins' rules and hard-coding /wp-admin/.
* Fix: Noindex post types and taxonomies were still listed in the sitemap.
* Fix: llms-full.txt generation no longer leaves the global $post changed.
* Fix: robots.txt Content-Signal insertion normalizes CRLF line endings before matching the User-agent: * group.
* Fix: YAML frontmatter stays parseable when a value contains C1 control characters, the U+FFFE/U+FFFF noncharacters, or invalid UTF-8.
* Fix: llms.txt — two post types with the same label, or a type labelled "Optional", no longer lose a section; the post type name is appended to such headings.
* Fix: LW Site Manager set-meta collapsed the Markdown override onto one line; it now uses sanitize_textarea_field, like the meta box, and keeps its newlines.
* Fix: llms.txt cache invalidation is far more precise — rebuilt only for a published post of a listed type (including scheduled posts going live, unpublish, trash), for the plugin's own post meta keys, for a term edit, for a site address/title/permalink change, after a plugin update, and after settings are saved even while llms.txt is off; revisions, autosaves, drafts and unlisted post types no longer clear it.
* Fix: The Markdown endpoint no longer serves noindex content or content with AI Input set to "No"; private posts use the read_post capability and answer 404 instead of 403.
* Fix: Category/tag Markdown honours AI Input = No site-wide or per term; a term's post list only includes posts eligible under the same gate as the sitemap and llms.txt.
* Fix: javascript:, vbscript: and data: URLs are dropped from Markdown link/image/iframe destinations, including entity-encoded, angle-bracket-wrapped and backslash-obfuscated scheme variants.
* Fix: Markdown URLs percent-encode control characters, backtick and backslash; inline code fences are sized to their content, and every point that joins rendered Markdown pieces guards against fusing two backtick fences or leaving a trailing backslash — closing off ways decoded HTML could be read as live markup by a downstream CommonMark renderer.
* Fix: Text nodes, image alt text, and heading/list-item titles (post titles, WooCommerce product attribute labels/values, term names) are Markdown-escaped so post content can no longer inject a live link, emphasis, autolink or raw HTML tag.
* Fix: YAML frontmatter values are \u-escaped for < > [ ] and backtick, so a hostile title, author name, category/tag, excerpt or price can't be read as a heading, link or raw HTML by a CommonMark renderer without a frontmatter extension.
* Fix: llms.txt and llms-full.txt are built as a logged-out visitor (restored afterwards even if building throws), so the shared cached copy no longer contains what the_content, a shortcode or a membership/LMS plugin showed the user — often an admin — who triggered the rebuild.
* Fix: llms.txt escapes Markdown syntax in the site title, summary, section headings, link titles and descriptions, and filters and percent-encodes link URLs through the same scheme filter as the Markdown endpoint.
* Fix: Per-post and per-term content signal values are whitelisted to yes/no; any other value deletes the meta row instead of being stored.
* Fix: The custom Markdown override (post and term) can only be set by users with the unfiltered_html capability — it is served unescaped at /md. Other users see the field read-only and their existing value is preserved unchanged, in the meta box, the term screen, and the LW Site Manager set-meta ability alike. Admins should review overrides saved by other roles before relying on them.
* Fix: LW Site Manager set-meta now requires edit_post / edit_term on the specific target object (not just the generic edit_posts capability) and reports fields it left unchanged as "skipped" in the response.
* Fix: LW Site Manager get-meta, get-content-signals and get-markdown now require the target object to be publicly readable or the caller to have edit_post / edit_term on it — previously any caller with the generic permission could read another user's drafts, private posts, password-protected posts or terms of a non-public taxonomy.
* Change: Content Signals are three-state (not specified / allow / disallow); new installs default to "not specified". Existing settings keep their values (stored booleans migrate to yes/no).
* Change: Sites that never saved the Content Signals settings previously sent ai-train=yes, ai-input=yes, search=yes by default; they now send no signal until one is configured.
* Change: The lw_seo_content_signals filter now receives only the signals that are set; callbacks must read keys with isset() / ??.
* Change: The HTTP header is now Content-Signal; X-Content-Signals is still sent and will be removed in a later release.
* Change: Markdown endpoint — private posts answer 404 (not 403) to users without access; password-protected posts 403; posts whose password was entered via cookie are still never served at /md.
* Change: robots.txt is now built entirely through the core robots_txt filter instead of a separate rewrite rule that bypassed it.
* Change: Docs — docs/developers.md drops 13 hook sections for hooks nothing in includes/ ever fired; docs/settings-sitemap.md, settings-ai.md, settings-advanced.md, markdown-endpoint.md and site-manager-abilities.md rewritten for 1.6.0; new docs/cli.md.
* Change: Translations — lw-seo.pot regenerated (531 strings); Hungarian (hu_HU) updated to 100% (92 new strings).
* Change: cohere-ai removed from the crawler list (not documented by Cohere).

= 1.5.1 =
* Fix: the release package and Composer dist no longer ship tests, docs or development configuration

= 1.5.0 =
* New: Canonical URL on post type archives (including the WooCommerce shop page) - filter and sort parameters no longer create separate indexable URLs.
* Fix: The blog posts page now gets its own canonical, og:url and title instead of the front page ones.
* New: Paged archives point their canonical at themselves instead of page one.
* Change: Head meta and title handling moved out of the main plugin class into dedicated Meta classes.

= 1.4.2 =
* Fix: Activating the plugin now registers the sitemap, robots.txt and llms.txt rewrite rules before flushing — /sitemap.xml no longer 404s until the next permalink save.
* Fix: /sitemap.xml, /sitemap-*.xml, /llms.txt and /{post}/md are served directly instead of via a 301 to the trailing-slash variant.
* New: Rewrite rules are re-flushed (on the next request) when the sitemap, robots.txt or llms.txt feature is toggled, and dropped on deactivation.
* Update: Tested up to WordPress 7.1.

= 1.4.1 =
* Dev: Added PHPStan level 5 static analysis (`composer analyse`) with WordPress/WooCommerce/WP-CLI stubs and a CI job.
* Fix: Type-safety corrections flagged by static analysis (integer types for WordPress API calls, redundant/dead code removed) — no functional changes.

= 1.4.0 =
* New: WP-CLI commands — `wp lw-seo migrate` (rankmath|yoast), `redirect` (list/add/delete/import/export), `sitemap` (info/flush), `option` (get/set/list/reset).
* New: Yoast SEO importer — options (titles/social/knowledge graph), post & term meta, primary category, and Yoast Premium redirects. Available in the Import tab alongside RankMath, and via `wp lw-seo migrate yoast`.
* New: Shared `Migration\MigratorInterface`; the Import tab and AJAX handler are now provider-aware.
* Security: Markdown endpoint (`/md`) now sends `X-Content-Type-Options: nosniff` so the plain-text Markdown response cannot be MIME-sniffed as HTML.

= 1.3.14 =
* Fix: Fatal TypeError on every frontend singular page after a 1.3.13 RankMath migration — `Plugin::get_og_image(): string` was receiving the `rank_math_og_content_image` cache array (`['check' => md5, 'images' => [...]]`) verbatim. `rank_math_og_content_image` is removed from the migration map (it was never a URL) and all OG-image read paths now coerce array values via `MetaCoerce::as_url()`.
* Fix: One-time cleanup pass scans `_lw_seo_og_image` post/term meta written by 1.3.13 and either normalizes the array to a single URL or deletes the row when no URL can be extracted (idempotent — guarded by `lw_seo_cleanup_v1314_done`).
* Change: RankMath post/term migration now skips non-scalar values for string-typed targets so future cache-shaped meta keys cannot break the frontend.

= 1.3.13 =
* New: WooCommerce slug-only permalinks (RankMath parity) — three options on the WooCommerce tab: remove `/product-category/`, remove parent category slugs, remove `/product/`
* New: Slug collision detector — categories whose root slug would shadow a page, reserved WordPress slug, taxonomy/CPT base, or WooCommerce special page are auto-skipped and reported on the WC settings tab (RankMath has no equivalent check)
* New: RankMath migrator now auto-copies `wc_remove_category_base`, `wc_remove_category_parent_slugs`, `wc_remove_product_base` from `rank-math-options-general` into the new LW SEO options
* Change: The migration "Woo permalink" warning becomes a `warning` instead of an `error` and only fires when LW SEO hasn't yet enabled the corresponding parity flag — once the migrator copies the flag, the warning clears
* Change: Rewrite rules are soft-flushed and the slug-blocker cache invalidated on permalink option change, page CRUD, and product-category CRUD

= 1.3.12 =
* New: RankMath migrator now imports primary terms (`rank_math_primary_category`, `rank_math_primary_product_cat`, `rank_math_primary_product_brand`)
* New: RankMath redirects DB table (`{prefix}rank_math_redirections`) is migrated to the LW SEO Redirects module, including exact/regex/contains/start/end comparison modes
* New: Twitter card overrides (`rank_math_twitter_*`) and `rank_math_og_content_image` are migrated as OpenGraph fallbacks
* New: Migration UI warns about active RankMath WooCommerce permalink rewrites (`wc_remove_category_base`, parent slugs, `wc_remove_product_base`) so users can prepare redirects before disabling RankMath
* New: Migration UI reports `rank_math_schema_*` and other non-migratable keys with honest counts
* Change: Migration result splits "skipped" into "already present" and "no data" so default robots arrays (`["index","follow"]`) no longer inflate the skipped count
* Change: `MetaMigrator` refactored into `PostMetaMigrator`, `TermMetaMigrator`, `UserMetaMigrator`, `PrimaryTermMigrator`, `RedirectsMigrator`, `RobotsMigrator`, `WarningCollector` (atomic classes, easier to extend)

= 1.3.11 =
* Fix: Open Graph and Twitter title on the homepage now uses the Homepage Title setting when a static page is configured as the front page (previously the page title was used)
* Fix: Default Social Image is now used as a fallback for OG/Twitter on the homepage, taxonomy archives, and author archives

= 1.3.10 =
* Fix: Homepage Title setting (`title_home`) was ignored — now applied to the document `<title>` and Open Graph / Twitter titles on the front page and blog page

= 1.3.9 =
* Change: Added missing `'default' => []` to top-level input_schemas of `lw-seo/get-meta`, `lw-seo/get-content-signals`, and `lw-seo/get-markdown` so they can be invoked without arguments

= 1.3.8 =
* New: LW Site Manager integration - SEO abilities for AI agents
* New: lw-seo/get-meta ability - get SEO meta for posts and terms
* New: lw-seo/set-meta ability - set SEO meta for posts and terms
* New: lw-seo/get-content-signals ability - get resolved AI content signals
* New: lw-seo/get-markdown ability - get markdown representation of content
* New: lw-seo/get-options ability - get global SEO settings

= 1.3.7 =
* New: Full SEO settings for taxonomy archives (title, description, noindex, social, AI signals)
* New: Custom markdown content field for posts, pages, products, and taxonomy terms
* New: Markdown endpoint support for all custom taxonomies (product_cat, product_tag, etc.)
* New: Per-term Content Signals override (ai-train, ai-input, search)
* New: Per-term social meta (OG title, OG description, OG image)
* New: Options::get_term_meta() / set_term_meta() for term meta management
* Fix: Markdown endpoint /md URL now works for WooCommerce product categories and custom taxonomies
* Fix: Product add-to-cart URL no longer contains /md/ path in markdown output

= 1.3.6 =
* Fix: Add X-Robots-Tag: noindex to markdown endpoint responses to prevent search indexing

= 1.3.5 =
* New: /markdown/ endpoint alias for /md/

= 1.3.4 =
* Fix: Smarter autoloader fallback - supports root Composer dependency installs

= 1.3.3 =
* Fix: HTML entities in product price markdown output (e.g. &amp;nbsp; &amp;#70;)

= 1.3.2 =
* New: Add to cart link in WooCommerce product markdown output
* Fix: Markdown endpoint now uses add_rewrite_endpoint for correct slug resolution

= 1.3.0 =
* New: Content Signals - AI content usage HTTP headers and meta tags
* New: Markdown endpoint (/md) for AI agent content consumption
* New: Per-post AI content signal override (ai-train, ai-input, search)
* New: Accept: text/markdown content negotiation support
* New: WooCommerce product markdown rendering
* New: Taxonomy/category markdown rendering
* New: Hook system for extending markdown output

= 1.2.6 =
* Fix: Graceful error when autoloader is missing (admin notice instead of fatal error)

= 1.2.5 =
* Fix: WooCommerce products, product categories and product tags now included in XML sitemap

= 1.2.4 =
* Minor fix

= 1.2.3 =
* Hash-based tab navigation on settings page
* Updated ParentPage with SVG icon support from registry

= 1.2.2 =
* Fix admin notice isolation for notices relocated by WordPress core JS

= 1.2.1 =
* Isolate third-party admin notices on LW plugin pages

= 1.2.0 =
* Add fresh POT file and Hungarian (hu_HU) translation

= 1.1.9 =
* New: Central plugin registry from GitHub JSON

= 1.1.8 =
* New: FAQ Gutenberg block with FAQPage schema
* New: LW Memberships and LW LMS in plugin registry
* Fix: Include missing Blocks files in release

= 1.1.7 =
* New: RankMath SEO data migrator (Import tab)
* New: Migrate global options, post meta, term meta, user meta
* New: Dry-run preview before migration
* New: Template variable conversion (%var% → %%var%%)

= 1.1.6 =
* New: REST API for headless WordPress support
* New: `/wp-json/lw-seo/v1/meta/{id}` - Get SEO meta data by post ID
* New: `/wp-json/lw-seo/v1/meta/term/{id}` - Get SEO meta data by term ID
* New: `/wp-json/lw-seo/v1/meta/author/{id}` - Get SEO meta data by author ID
* New: `/wp-json/lw-seo/v1/schema/{id}` - Get Schema.org JSON-LD by post ID
* New: `/wp-json/lw-seo/v1/breadcrumbs/{id}` - Get breadcrumbs by post ID

= 1.1.5 =
* New: Media library picker for Social Image in post meta box
* New: Image preview in Social Image field
* New: Remove button for Social Image
* Enhancement: Priority info text (Social Image → Featured Image → Default Image)

= 1.1.3 =
* Lower minimum PHP version to 8.1

= 1.1.2 =
* Refactor: Unified LW Plugins overview page with centralized plugin registry
* Refactor: Dynamic plugin cards with active/inactive status detection

= 1.1.1 =
* New: 404 settings tab with redirect to homepage option

= 1.1.0 =
* New: Redirect Manager for creating and managing URL redirects
* New: Support for 301, 302, 307, 410, and 451 redirect types
* New: Regex support for advanced redirect patterns
* New: CSV import/export for bulk redirect management
* New: Hit counter and last accessed tracking for redirects

= 1.0.12 =
* Fix: Early translation loading in Local SEO shortcodes (WordPress 6.7+)

= 1.0.11 =
* Fix: Early translation loading warning on WordPress 6.7+

= 1.0.10 =
* Fix: Remove obsolete require_once from main plugin file

= 1.0.9 =
* Refactor: PSR-4 autoloading with PascalCase file/folder names
* Refactor: Composer autoloader now handles all class loading
* Dev: Updated phpcs.xml.dist for PSR-4 compatibility

= 1.0.8 =
* New: Local SEO with LocalBusiness Schema.org markup
* New: Business type selection (100+ Schema.org types)
* New: Address, phone, email settings for structured data
* New: Opening hours with OpeningHoursSpecification schema
* New: Geo coordinates for location data
* New: Shortcodes: [lw_address], [lw_phone], [lw_email], [lw_hours], [lw_map]

= 1.0.7 =
* New: WooCommerce SEO integration (auto-detects WooCommerce)
* New: Product-specific OpenGraph tags (price, availability, brand, condition)
* New: Product Schema.org markup with reviews and offers
* New: WooCommerce settings tab for product SEO configuration
* New: Sitemap settings for products and product taxonomies

= 1.0.6 =
* Fix: Custom title separator now applies to document title

= 1.0.5 =
* New: Default social image setting for posts without featured image
* New: Image upload field with WordPress media library
* Fix: Sitemap tab icon now displays correctly

= 1.0.4 =
* Fix: PHPCS/WPCS coding standards compliance
* Dev: Move template function to separate functions.php
* Dev: Update phpcs.xml.dist configuration

= 1.0.3 =
* New: Unified "LW Plugins" admin menu for all LW plugins
* New: Plugin overview dashboard page
* New: Tabbed settings interface with vertical navigation
* New: AI/LLM section to control AI crawler access (GPTBot, Claude-Web, etc.)
* New: Block/allow individual AI crawlers via robots.txt
* Change: Settings moved from Settings → LW SEO to LW Plugins → SEO
* Dev: Refactored settings page to atomic structure for maintainability

= 1.0.2 =
* Fix: Add rewrite rules for robots.txt to work independently of server config

= 1.0.1 =
* Fix: Remove final keyword from Post_Provider to allow Page_Provider extension

= 1.0.0 =
* Initial release
* Meta titles and descriptions
* Open Graph and Twitter Cards
* XML Sitemap
* Schema.org JSON-LD
* Breadcrumbs
* robots.txt optimization
* llms.txt generation

== Upgrade Notice ==

= 1.8.3 =
A static front page now uses its own SEO fields (description, canonical and so on) instead of only the homepage settings. Polylang translations are listed in the sitemaps.

= 1.8.1 =
SEO settings saved in Bricks are synced with LW SEO both ways from now on. Settings saved in Bricks before are not copied on update; run `wp lw-seo bricks import` to copy them into the empty LW SEO fields.

= 1.8.0 =
New SEOPress and All in One SEO importers (Import tab or WP-CLI). SEOPress is now detected as a conflicting SEO plugin: while it is active, LW SEO does not output its head tags.

= 1.7.0 =
New settings screen and a block editor "LW SEO" panel. On Bricks sites the theme's own SEO and Open Graph tags are turned off while LW SEO renders the head: move any Bricks page meta descriptions into LW SEO.

= 1.6.2 =
A custom SEO title is now the whole title (no site name appended): add your brand to custom titles where you want it. Paginated archives get a self-referencing canonical. "Redirect 404 to homepage" now lets WordPress redirect renamed slugs first.

= 1.6.0 =
Content Signals now default to "not specified"; robots.txt is filter-only (a physical robots.txt file now overrides it); "Claude-Web" blocking migrates to ClaudeBot; the Markdown override requires unfiltered_html — review overrides saved by other roles.

= 1.1.8 =
FAQ Gutenberg block with FAQPage schema, plugin registry update.

= 1.1.7 =
RankMath SEO data migrator - import options, post meta, term meta with dry-run preview.

= 1.1.6 =
REST API for headless WordPress - get SEO meta, schema, and breadcrumbs via JSON.

= 1.1.3 =
Unified LW Plugins overview page with centralized plugin registry.

= 1.1.1 =
New 404 settings tab with option to redirect all 404 errors to homepage.

= 1.1.0 =
New Redirect Manager feature with support for 301, 302, 307, 410, 451 redirects.

= 1.0.12 =
Fix for early translation loading in Local SEO shortcodes.

= 1.0.11 =
Fix for WordPress 6.7+ translation warning.

= 1.0.10 =
Hotfix for PSR-4 autoloading.

= 1.0.9 =
PSR-4 autoloading refactor for better code organization.

= 1.0.8 =
Local SEO with LocalBusiness schema, opening hours, and address shortcodes.

= 1.0.7 =
WooCommerce SEO integration with product OpenGraph and Schema.org markup.

= 1.0.6 =
Title separator setting now works correctly.

= 1.0.5 =
Set a default social image for posts without featured images.

= 1.0.4 =
Code quality improvements and WPCS compliance.

= 1.0.3 =
New tabbed settings UI, AI crawler control, and unified LW Plugins menu.

= 1.0.2 =
robots.txt now works on all server configurations.

= 1.0.1 =
Bug fix for sitemap page provider.

= 1.0.0 =
Initial release.
