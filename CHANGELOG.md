# Changelog

## [1.9.10] - 2026-12-22

### Added
- Category base removal (Advanced → Permalinks, off by default): `/category/news/` becomes `/news/`, and the old URLs redirect with a 301. A category whose short URL already belongs to a page, a WooCommerce page or another part of the site keeps its normal URL and is listed on the settings screen. The Rank Math import brings the setting over (#37, thanks to thomasgermain93).
- Title template, archive title and noindex setting for every public custom post type, also in the Rank Math import (#36, thanks to thomasgermain93).
- Single business entity (Local SEO, off by default): the LocalBusiness data is merged into the Organization node instead of a separate block (#34, thanks to thomasgermain93).
- Schema filters for developers: `lw_seo_schema_node`, `lw_seo_schema_graph` and `lw_seo_local_business_schema` (#34, thanks to thomasgermain93).

### Changed
- The Rank Math import also replaces the WooCommerce permalink switches when they are still at their default (off).

### Fixed
- The WebPage `@id` of the home page has the trailing slash (`https://example.com/#webpage`) (#35, thanks to thomasgermain93).
- A post type with the same name as a taxonomy no longer uses the title template and noindex setting of the taxonomy; set its own in the Content tab if it should stay out of search engines.
- Saving the settings keeps the title and noindex settings of a post type or taxonomy whose plugin is inactive at that moment.

## [1.9.9] - 2026-12-09

### Changed
- Tested up to WordPress 7.2.
- Development dependencies updated for open security advisories (build tooling only; the plugin code is unchanged).

## [1.9.8] - 2026-11-17

### Added
- Redirect import also reads a redirects JSON export from All in One SEO (#29), in the Redirects tab and with `wp lw-seo redirect import`. Source, target, type and regex are taken over; disabled redirects are skipped; every row is checked like a CSV line, and a file that is not valid JSON imports nothing.

### Fixed
- Schema `inLanguage` is a standard language tag (`zh-CN`, `hu-HU`, the same as the page's `lang` attribute) instead of the WordPress locale (`zh_CN`) (#33).
- Schema `wordCount` counts words in any language (#33). Chinese, Japanese and Korean text counts each character as a word (a Chinese article showed about 3 words), and words with accented letters, such as Hungarian ones, are no longer split apart. Shortcodes are left out of the count.
- Redirect import keeps percent-encoded addresses (`/caf%C3%A9/`) in the imported file instead of cutting the encoded characters out.

## [1.9.7] - 2026-11-05

### Fixed
- Admin quick search: moving the mouse over a result no longer breaks the dialog (a console error, and Enter or the arrow keys stopped working); the result under the pointer becomes the selected one.
- Regex redirects with `$1`-style references insert the matched part of the address percent-encoded, so accented captures produce a valid destination URL and a captured part only ever adds to the path.

## [1.9.6] - 2026-11-02

### Added
- `/sitemap_index.xml` (used by other SEO plugins) and `/wp-sitemap.xml` (WordPress core) redirect to the LW SEO sitemap with a 301, so a sitemap address already submitted in Search Console keeps working after switching plugins.

### Fixed
- Redirects now work on addresses with accented or non-Latin characters, such as `/tag/café/` (#29). Browsers send these characters percent-encoded, and the redirect handler stripped the encoded part, so the address never matched its rule. The source can be entered either way (`/tag/café/` or `/tag/caf%C3%A9/`), in the admin, the redirect tester and imports alike. The same fix applies to the Markdown (`/md`) version of such pages.

## [1.9.5] - 2026-11-01

### Added
- Admin quick search: a search field at the top of the sidebar (also Cmd/Ctrl+K) finds sections, cards and settings by name or help text, accent-insensitive, and opens the match: it switches to the tab, scrolls to the setting and highlights it. Recently opened results are listed first.

## [1.9.4] - 2026-10-31

### Fixed
- Product offers have a `validFrom` date: the start of the sale for a sale price, otherwise the date the product was published. Search Console no longer reports "Missing field validFrom" for merchant listings. A `validFrom` already in the offer is kept.

## [1.9.3] - 2026-10-28

### Added
- Every public taxonomy has a title template and a noindex setting under **Content → Taxonomies**, not only categories and tags: WooCommerce product categories, product tags and attributes and custom taxonomies too. The settings screen keeps them on save and `wp lw-seo option set title_<taxonomy> …` accepts them. The default is the category template (#26).
- Select several redirects in the Redirects list and delete them at once (#29).

### Fixed
- The Rank Math import brings over the title template and noindex setting of every public taxonomy (for example the "Brand: " prefix of product attribute pages) and the product archive title, not only the category and tag templates. A template still at the LW SEO default is replaced by the imported one; one you changed is kept (#26).
- When an empty variable leaves two separators next to each other in a title, only one is kept, so "%%term_title%% %%sep%% %%pagenumber%% %%sep%% %%sitename%%" also reads well on the first page (#26).

## [1.9.2] - 2026-10-25

### Fixed
- IndexNow no longer sends anything from a site that discourages search engines (Settings → Reading) or whose environment type is not production, such as a staging or local copy of the database. Nothing is queued or sent and the key file is not served; the IndexNow screen and `wp lw-seo indexnow status` say why. The new `lw_seo_indexnow_active` filter overrides the decision (#25).
- The Rank Math import maps `%page%` to `%%pagenumber%%`, so imported titles no longer show a "1" on every first page (#22).
- `%%pagenumber%%` is empty on the first page of a paginated archive too, and a title that prints the page number itself no longer gets the page number a second time at the end (#22).
- `wp lw-seo redirect delete` takes several IDs (or the stable UUIDs, now shown by `redirect list`) and resolves them all before deleting, so deleting one no longer shifts the IDs of the others and removes the wrong redirect (#22).
- Structured data (JSON-LD) and term editor data are encoded more strictly, and the current page URL in the structured data is sanitized.

## [1.9.1] - 2026-10-18

### Added
- `lw-seo/set-options` ability: AI agents (through LW Site Manager's MCP server) and REST clients can update the global LW SEO settings. Only the submitted keys change, each sanitized like a save on the settings screen; requires manage_options.

## [1.9.0] - 2026-10-17

### Added
- Image sitemap: featured and in-content images (and WooCommerce gallery images) are listed in the XML sitemap; content inside shortcodes and non-media blocks is skipped. Filters: lw_seo_sitemap_images and lw_seo_sitemap_content_images.
- Browser-readable sitemap view (XSL stylesheet), can be turned off.
- HTML sitemap: [lw_html_sitemap] shortcode and an HTML sitemap block, cached, following the XML sitemap's noindex and exclusion rules.
- 404 log (off by default): records missing URLs with hit counts, an admin list with "Create redirect", and WP-CLI `wp lw-seo not-found`. Daily cleanup and a row cap.
- Redirect URL tester in the Redirects screen and `wp lw-seo redirect test <url>`.
- IndexNow (off by default): notifies participating search engines when public content is published, updated or deleted; the key file is served by the site; manual submit and log in the Sitemap screen; WP-CLI `wp lw-seo indexnow`.
- WooCommerce: shop-wide default brand.
- WooCommerce: ProductGroup structured data for variable products (optional).
- WooCommerce: shipping details and merchant return policy settings added to product offers.
- WooCommerce: hidden products get noindex and leave the sitemap; out-of-stock products can be left out of the sitemap.
- Image alt and title templates (off by default): fill missing or empty alt/title text at display time from %%image_title%%, %%image_caption%%, %%image_filename%% and the usual variables; the media library is not modified.
- Developer filters: lw_seo_post_noindex, lw_seo_woo_offer, lw_seo_woo_varies_by_map, lw_seo_html_sitemap_sections, lw_seo_html_sitemap_output.

### Fixed
- Invalid regular-expression redirects no longer emit PHP warnings; they are skipped.

## [1.8.8] - 2026-10-17

### Fixed
- WooCommerce product pages carry a single Product in their structured data. When WooCommerce prints its own, LW SEO now adds its data to that one (description, images, brand, GTIN, reviews, seller) instead of printing a second Product with the same @id, so variable products keep WooCommerce's price range rather than a conflicting single price.
- The product GTIN is read from WooCommerce's GTIN, UPC, EAN or ISBN field as well as the older _gtin meta.

### Added
- lw_seo_woo_product_schema filter for the final Product markup, so a site can add shipping or return policy details.

## [1.8.7] - 2026-10-08

### Fixed
- The migration results list shows each label and its number in separate columns again, instead of running them together.

## [1.8.6] - 2026-10-08

### Fixed
- Running a Rank Math or Yoast migration no longer leaves a blank admin page when only some of the migration warnings apply.

## [1.8.5] - 2026-10-03

### Fixed
- The admin Docs link now opens the plugin's page on docs.lwplugins.com, in Hungarian for Hungarian admin users.

## [1.8.4] - 2026-09-30

### Changed
- The code that works with Bricks, Polylang, WooCommerce and LW Site Manager is loaded only while that theme or plugin is active.
- `wp lw-seo bricks import` is available only while Bricks (or a Bricks child theme) is the active theme.
- LW SEO requires PHP 8.0 (was 8.2), like the other LW plugins.

### Fixed
- Product pages printed two og:type tags (article and product) and article publish times; with the WooCommerce SEO setting on they now print one og:type product.

## [1.8.3] - 2026-09-30

### Fixed
- A page set as the front page now uses its own SEO title, meta description, canonical URL, social title, description and image, and noindex/nofollow; the homepage title template and description are the fallback. Before, a static front page always got the homepage settings, so its own description and canonical were ignored.
- With Polylang, each translation of the front page uses its own values, and its default canonical is its own URL (for example /en/) instead of the default language's home page.
- With Polylang, the XML sitemaps and llms.txt list the content of every language; translations were missing because the queries were limited to the default language.

## [1.8.2] - 2026-09-29

### Fixed
- The product category sitemap on WooCommerce shops left out most categories (every category with term meta but no WooCommerce sort order), because WooCommerce's menu-order sorting clashed with LW SEO's noindex filter. Taxonomy sitemaps now list terms by ID.

## [1.8.1] - 2026-09-29

### Added
- SEO settings saved in Bricks (Page settings → SEO and Social media) are kept in sync with the LW SEO fields both ways: the document title, meta description, noindex/nofollow, and the social title, description and image. Saving in Bricks copies the values you changed into LW SEO, and saving in LW SEO copies them into Bricks on pages edited with Bricks. Cleared text is never copied, so neither side loses a value because the other one is empty; the noindex/nofollow switches follow both on and off. Bricks tags with an LW SEO counterpart are converted ({post_title} ↔ %%title%%, {site_title} ↔ %%sitename%% and so on); text with other tags is left alone.
- `wp lw-seo bricks import [--dry-run]` copies SEO settings saved in Bricks before into the LW SEO fields that are still empty. It only runs when you run it: updating does not change existing pages.

### Changed
- A source can have only one redirect: adding one for a source that already has a redirect (in the Redirects tab, the REST API, `wp lw-seo redirect add` or a CSV import) is rejected with a message instead of creating a second redirect that could never match.

### Fixed
- SEO titles and descriptions entered in Bricks' page settings were ignored since 1.7.0 (LW SEO turns Bricks' own SEO tags off to avoid duplicates), so those pages lost their title, description and noindex.
- Per-post, per-term and home descriptions that contain variables such as %%title%% (common after importing from Yoast or Rank Math) are now filled in when displayed instead of being shown literally.
- Running an import again no longer duplicates redirects.
- Yoast regex redirects that start with ^ (for example ^blog/(\d+)$) now match after import; the importer adds the leading slash LW SEO's paths have.

## [1.8.0] - 2026-09-27

### Added
- Import SEO data from SEOPress and All in One SEO (post and term titles, descriptions, canonical URLs, robots, social data, title templates and more), from the Import tab or `wp lw-seo migrate seopress|aioseo` (`--dry-run`, `--yes`). SEOPress: post and term SEO titles and descriptions, post canonical URLs, noindex (posts and terms) and nofollow (posts), Facebook/Twitter titles, descriptions and images, primary categories (product categories for products), per-post and per-term redirects and SEOPress PRO redirects (including regex, 410 and 451), the separator, home title and description, post/page/product, category/tag, product archive, author, date, search and 404 title templates, per-type noindex, Open Graph and Twitter Card on/off, card size, default social image, social profiles (the Twitter handle becomes an X profile URL), knowledge graph type, name and logo, and sitemap settings. All in One SEO: post SEO titles and descriptions, canonical URLs, noindex/nofollow (when the post does not use the default robots settings), Open Graph and Twitter titles, descriptions and custom images, primary terms, the separator, home title and description, post/page/product, category/tag, product archive, author, date and search title templates, per-type noindex, Open Graph and Twitter on/off, Twitter card type, default social image, social profiles, knowledge graph name and logo, and sitemap settings. All in One SEO's data is read from its own tables, so it works while All in One SEO is inactive.
- Template variables and smart tags are converted to LW SEO variables (`%%sitetitle%%` and `#site_title` become `%%sitename%%`, `#separator_sa` becomes `%%sep%%`, and so on). In a post's or term's own SEO title, description and social text, and in the home meta description, the SEOPress and All in One SEO importers fill in the variables with that post's or term's values at import time, so the saved text is final in the editor too. Variables LW SEO has no equivalent for are removed and listed in the import warnings, together with data that has no LW SEO field (keyphrases, extra robots flags, per-post schema).

### Changed
- The Import tab looks for data from all four supported plugins when it opens and shows a block only for the plugins it found data for.
- An active SEOPress now counts as a conflicting SEO plugin, like Yoast SEO, Rank Math and All in One SEO: LW SEO skips its head tags while SEOPress is active. The notice on the settings screen names the active plugin and points to the Import tab.
- `wp lw-seo migrate` also reports skipped posts, terms and redirects.

## [1.7.5] - 2026-09-27

### Security
- The public LW SEO REST endpoints no longer return SEO data for posts of non-public post types (for example LW LMS courses and lessons), password-protected posts or terms of private taxonomies to visitors who may not read them.
- The public author endpoint (`lw-seo/v1/meta/author/{id}`) now only returns data for users who have published posts in a public post type, like the WordPress users endpoint; other users require the list_users capability.

## [1.7.4] - 2026-09-26

### Changed
- The LW Plugins overview page is now a searchable table showing each LW plugin's status and version, with one-click activation for installed plugins; it always uses the newest version shipped by any active LW plugin.
- Developer docs: `lw_seo_markdown_frontmatter` and `lw_seo_markdown_body` now document their second argument as `WP_Post|WP_Term $object` (it is a `WP_Term` on category, tag and other term archives, so a `WP_Post` type hint threw a TypeError there), and the hooks whose release is recorded in this changelog carry `@since` tags (1.6.0, 1.6.2, 1.7.3).

### Fixed
- LW Site Manager's MCP server now lists this plugin's abilities (they were only reachable through REST).

## [1.7.3] - 2026-09-26

### Fixed
- Descriptions and other generated outputs no longer bypass content restriction plugins. The meta, Open Graph and Twitter descriptions (also in the REST API), the product schema description, the `%%excerpt%%` variable, the Markdown (`/md`) excerpt and product short description, and the llms.txt descriptions now read the excerpt through `get_the_excerpt()` instead of the raw post content, so a membership or paywall plugin that hides the excerpt hides it there too. Password-protected posts get no generated description.

### Added
- Developer filter `lw_seo_meta_description` (`$description`, `$post`, `$context`) to change or empty any post description before output, including ones typed in the editor. Contexts: `meta`, `og`, `twitter`, `schema`, `markdown`, `llms`.

### Changed
- The REST API post description is now the same as the head meta description (the excerpt, cut to 30 words when automatic) instead of the first 160 characters of the content.

## [1.7.2] - 2026-09-25

### Fixed
- `Requires at least` raised to WordPress 6.6: the React settings screen needs the `react-jsx-runtime` script that core registers from 6.6, so on older versions the page stayed blank without an error (verified on 6.5 and 6.6)

## [1.7.1] - 2026-09-25

### Fixed
- Notices from themes and other plugins (for example a theme's purchase-code or recommended-plugins notice) could show on the LW SEO screen. They are now kept off every LW Plugins screen, whatever their markup.
- The "settings screen files are missing" notice is no longer hidden by the notice isolation.

## [1.7.0] - 2026-09-24

### Added
- New settings screen built with WordPress components: side navigation for every section, a top bar with Save/Discard and a Cmd/Ctrl+S shortcut, loading skeletons and a mobile layout. Only the settings you changed are saved, so saving one tab never resets another.
- "LW SEO" panel in the block editor's document sidebar (SEO title and description with character counters, noindex/nofollow, social title/description/image, canonical URL, content signals, markdown override). It saves with the post through a new `lw_seo` REST field. The classic meta box stays for the classic editor.
- Redirect manager rebuilt as a filterable, searchable table with add/edit forms, CSV import/export and inline validation. Every redirect gets a stable ID (existing redirects get one the first time the list is read).
- Admin REST API under `lw-seo/v1/admin/` (settings, redirects, migration) for users with `manage_options`.
- Bricks compatibility: while LW SEO renders the head, the Bricks theme's own meta description/robots/document title tags are turned off, and its Open Graph tags too when LW SEO's Open Graph is enabled.
- Hungarian translation of the whole new interface, including the block editor panel, the term fields and the FAQ block (JavaScript translation files shipped in `languages/`).

### Changed
- The term edit screen's SEO fields are rendered by the new interface, with the social and AI sections collapsible. They still save with the core term form.
- Settings are no longer registered through the Settings API, so migrators and WP-CLI that write `lw_seo_options` no longer have settings they did not send reset to off.

### Fixed
- The per-day opening hours on the Local SEO tab were never saved; they are now stored as `local_hours_{day}_closed|open|close` and appear in the LocalBusiness schema and shortcodes.
- Title templates containing `%%date%%`, `%%category%%` or other variables that start like a percent-encoded character were damaged on save.
- A regex redirect source starting with `^` (e.g. `^/old/(\d+)$`) got a slash in front of it and never matched. Regex sources are now stored as written, and patterns saved by earlier versions are repaired when matched, including `$1` in the destination.

### Removed
- The classic settings page, its stylesheet and the redirects/migration AJAX handlers.

## [1.6.2] - 2026-09-22

### Added
- Shop title template: `title_ptarchive_product` ("Shop Title" on the WooCommerce tab, default `%%title%% %%sep%% %%sitename%%`). Post type archives use a `title_ptarchive_{post_type}` template when one is set, and `%%title%%` there is the archive title (the shop page's title on the WooCommerce shop).
- `lw_seo_canonical_url( $url, $queried_object )` filter for the canonical URL LW SEO prints; `og:url` follows it. Returning an empty string prints no canonical tag.
- `lw_seo_sitemap_excluded_ids( $ids, $post_type )` filter for post IDs to leave out of the XML sitemap.

### Fixed
- Paginated term and author archives, and a front page listing posts, pointed their canonical and `og:url` at page 1; `/page/2/` and later now point at themselves, like post type archives (shop) and the posts page already did. Paginated posts (`<!--nextpage-->`) and comment pages take WordPress's own canonical for that page.
- Singular pages carried two `rel="canonical"` tags, LW SEO's and WordPress core's (disagreeing when a custom canonical was set). Core's is now removed whenever LW SEO prints one, and `wp_get_canonical_url()` returns the custom canonical.
- A custom SEO title on a post, page, product or the posts page kept WordPress's "- Site Name" suffix; it now replaces the whole title, the same as a custom term title.
- Post type archives, including the WooCommerce shop, got no title template.
- The WooCommerce Product schema could list reviews without `aggregateRating` when WooCommerce's cached rating count was stale; the rating is now recounted from the approved rated reviews in that case.
- The XML sitemap listed the WooCommerce cart, checkout and my account pages, which WooCommerce marks noindex.
- With "Redirect 404 to homepage" on, a renamed post or product's old URL redirected to the homepage (302) instead of its new URL (301); the homepage redirect now runs after WordPress's own 404 redirects.

### Changed
- GitHub Actions use `actions/checkout` v7; PHPStan runs against the WooCommerce 11.1 stubs (`php-stubs/woocommerce-stubs` ^11.1).

## [1.6.1] - 2026-09-22

### Fixed
- llms-full.txt and the Markdown endpoint (`/md`) now include the content of pages built with Bricks. They came out as a URL and a title only, because Bricks keeps a page's content in its own data, not in `post_content`. The content is rendered the way the Bricks theme's own Rank Math integration renders it.
- Every llms-full.txt entry now carries the post's SEO description (falling back to its excerpt) under its URL, so no entry has less than its llms.txt line, also for pages whose text comes from a theme template or custom fields.

### Added
- robots.txt lists `/llms-full.txt` next to `/llms.txt` (as a comment) when it is enabled.

## [1.6.0] - 2026-09-21

### Upgrade notes
- Content Signals now default to "not specified" (neither grants nor restricts) instead of allowing everything. If you never explicitly saved these settings, your site now sends no `Content-Signal` / `ai-content-signals` value until you set one on the AI/LLM tab.
- robots.txt is now built entirely through WordPress's core `robots_txt` filter. A physical `robots.txt` file in the site root always took priority over WordPress's virtual one and still does — the Advanced tab and `wp lw-seo robots preview` now warn when one exists.
- Blocking "Claude-Web" no longer has any effect (Anthropic retired that token); the setting auto-migrates to blocking `ClaudeBot` on upgrade.
- `cohere-ai` was removed from the crawler list; any block toggle you had for it is dropped on upgrade.
- The custom Markdown override field (post/term) can now only be set by users with the `unfiltered_html` capability. Other roles see it read-only; their previously saved values are kept as-is — review overrides saved by non-admin roles before relying on them.
- The Markdown endpoint (`/md`) now answers 404, not 403, for a private post the visitor can't read (so it no longer confirms the post exists), and never serves a password-protected post's Markdown even with a valid password cookie.
- `X-Content-Signals` is deprecated; `Content-Signal` is now sent alongside it and will become the only header in a later release. Update anything reading the old header.
- llms.txt now has one section per post type (keyed by post type, not by its label) and lists every listed post type, not just posts and pages — re-check the AI/LLM tab's per-type toggles and item limit after upgrading.

### Added

**XML sitemap**
- Every public custom post type is included automatically; each can be switched off individually on the Sitemap tab. Custom taxonomies are opt-in (off by default); tags now have their own toggle alongside categories.
- One `PostProvider` / `TaxonomyProvider` is built per enabled type, lazily, so a post type registered later on `init` (ACF, CPT UI, etc.) is still picked up.
- Per-type sitemap URLs now accept hyphens and digits in the type/taxonomy name — `sitemap-case-study.xml`, `sitemap-top-10.xml` — not just letters and underscores.
- Noindex post types/taxonomies, and individually noindexed or password-protected posts, are left out of every sitemap.
- The documented filters `lw_seo_sitemap_post_types`, `lw_seo_sitemap_exclude_post` and `lw_seo_sitemap_urls( $items, $name, $page )` are now actually implemented.

**llms.txt**
- Rewritten to the llmstxt.org v2 structure: one `##` section per post type (pages in menu order, other types newest first). Two types that share a label, or a type literally named "Optional", each keep their own section — the post type name is appended to the heading to disambiguate.
- Admin-configurable summary (rendered as the document's blockquote) and a free-text introduction.
- Per-section item limit (`llms_txt_max_items`, default 100, clamped to 1-500).
- Section descriptions come from each post's SEO description, falling back to its excerpt.
- Optional "Extra links" textarea (`llms_txt_optional_links`, one `Title | URL | optional description` per line), always rendered last under its own "Optional" heading — it can never merge with a content section.
- Optional Markdown links (`llms_txt_markdown_links`): section links point at each post's `/md` Markdown URL instead of its HTML permalink.
- Opt-in `/llms-full.txt` (`llms_full_txt_enabled`), concatenating the Markdown of every listed post, capped at 1 MiB with a truncation notice.
- Both documents are cached in a transient (see Fixed for the invalidation rules).
- New filter `lw_seo_llms_txt_post_types` to add or remove post types from the section list.

**Markdown endpoint**
- Accept-header negotiation now honours q-values: on the plain HTML URL, Markdown is served only when its q-value is above 0 and at least `text/html`'s (both default to `q=1` when omitted).
- Subdirectory-aware request-path handling.
- The static front page's Markdown is now served at `/md/` (site root + suffix), the same way any other page's is at `{page-url}/md/`.
- Discovery links per the llms.txt v2 convention: `<link rel="alternate" type="text/markdown">` and `<link rel="describedby">` in `<head>` on every AI-visible singular page, mirrored as HTTP `Link` header entries; the Markdown response itself sends `Link: <canonical-html-url>; rel="canonical"` back.
- HTML-to-Markdown converter rewritten: Gutenberg images/tables/captions render correctly, nested and ordered lists no longer duplicate, blockquotes survive, `<hr>`/`<br>` are preserved, fenced code blocks carry a language and size their backtick fence to the content, lazy-loaded images are handled, and navigation/form/script/style noise is stripped.

**AI crawlers**
- Crawler registry rebuilt from each vendor's current documentation, 22 tokens in total: `GPTBot` / `OAI-SearchBot` / `ChatGPT-User` (OpenAI), `ClaudeBot` / `Claude-SearchBot` / `Claude-User` (Anthropic), `Google-Extended` (Google), `Applebot-Extended` (Apple), `PerplexityBot` / `Perplexity-User` (Perplexity), `meta-externalagent` / `meta-webindexer` / `meta-externalfetcher` (Meta), `Amazonbot` / `Amzn-SearchBot` / `Amzn-User` (Amazon), `MistralAI-Training` / `MistralAI-Index` / `MistralAI-User` (Mistral AI), `CCBot` (Common Crawl), `AI2Bot` (Allen Institute for AI), `Bytespider` (ByteDance).
- Each crawler is tagged with a purpose — training, search, or user-triggered — and the AI/LLM tab groups them by purpose with a "block all training / search / user-triggered" toggle (`block_purpose_training`, `block_purpose_search`, `block_purpose_user`), on top of the existing per-crawler `block_<key>` toggle.
- New filter `lw_seo_ai_crawlers` to add third-party crawlers to the registry; filtered-in crawlers are governed by the purpose toggles only, with no individual setting.
- Admin note that OpenAI, Perplexity, Meta and Amazon each document that their user-triggered fetchers may disregard `robots.txt` for a specific, user-initiated request.

**Content Signals**
- Three-state values (not specified / allow / disallow) for `search`, `ai-input` and `ai-train`, matching the Cloudflare Content Signals Policy vocabulary.
- Standard `Content-Signal` HTTP header (directive syntax, e.g. `search=yes, ai-train=no`), alongside the existing `ai-content-signals` meta tag.

**robots.txt**
- `Content-Signal:` line inserted inside the `User-agent: *` group, plus the verbatim Cloudflare Content Signals Policy comment block, whenever at least one signal is set.
- Advanced tab: live preview of the robots.txt WordPress would actually serve, and a warning naming the file path when a physical `robots.txt` in the site root would take priority over it.

**Admin UI**
- Notice on the LW SEO settings pages when Yoast SEO, Rank Math or All in One SEO is also active.
- Sitemap tab: per-post-type toggles, a tags toggle, and per-taxonomy opt-in toggles.
- AI/LLM tab restructured into a Content Signals block (three selects), the llms.txt block (summary/intro/post types/limits/extra links/llms-full), and the crawler groups (purpose toggles + per-crawler checkboxes).

**WP-CLI**
- `wp lw-seo llms preview [--full]`, `wp lw-seo llms flush`, `wp lw-seo llms info`.
- `wp lw-seo robots preview` (same physical-file warning as the Advanced tab).
- `wp lw-seo crawlers list [--format=<table|json|csv|yaml>]`, listing each crawler's company, purpose(s) and block reason (`individual` / `purpose:<name>` / `-`).
- `wp lw-seo sitemap info` now also lists every currently-built per-type sitemap.
- `wp lw-seo option set` is validated through the same sanitizer the settings form uses: typed bool/int parsing (`true`/`1`/`on`/`yes` and their opposites, case-insensitive; anything else errors instead of silently storing `false`), map options accept a JSON object (or a `key.subkey` dot-path to update one entry without touching the rest), and choice options are validated against a fixed list with the allowed values in the error message.
- New `docs/cli.md` documents every `wp lw-seo` command.

**Internals**
- `Content\PostTypes`: shared helper for the public, viewable post types and taxonomies the sitemap, llms.txt and Markdown endpoint all rely on.
- `Content\Eligibility`: shared gate (`is_post_eligible()`, `is_ai_visible()`) used by the sitemap, llms.txt and the Markdown endpoint, backing the new `lw_seo_post_is_eligible` filter — restrict-only: it can drop a post that already passed the built-in checks, but can never add one that didn't.
- `Admin\SettingsSanitizer` extracted from the settings page, with `int`, `map`, `textarea` and `choice` option-type support, shared by both the settings form and `wp lw-seo option set`.
- `Upgrader`: runs per-version option migrations and schedules a rewrite-rules flush on every version change, tracked in the new `lw_seo_version` option.

**Filters**
- `lw_seo_post_is_eligible`, `lw_seo_llms_txt_post_types`, `lw_seo_ai_crawlers` are new; the previously documented `lw_seo_sitemap_post_types`, `lw_seo_sitemap_exclude_post` and `lw_seo_sitemap_urls` are implemented for the first time.

### Changed

**Content Signals**
- New installs default every signal to "not specified"; existing settings keep their saved values (stored booleans migrate to `yes`/`no` on upgrade).
- Sites that never saved these settings previously sent `ai-train=yes, ai-input=yes, search=yes` by default; they now send no signal until one is explicitly configured.
- The `lw_seo_content_signals` filter now receives only the signals that are actually set — callbacks must read keys with `isset()` / `??` rather than assuming all three keys are present.
- The header is now `Content-Signal`; `X-Content-Signals` is still sent as a deprecated alias and will be removed in a later release.

**Markdown endpoint**
- Private posts the visitor can't read now answer 404 instead of 403 (existence not revealed); password-protected posts still answer 403, and a post entered via a valid password cookie is still never served at `/md` — a password-protected post is never AI-visible, cookie or not.

**robots.txt**
- Built entirely through WordPress's core `robots_txt` filter instead of a separate `^robots\.txt$` rewrite rule that bypassed it, dropping other plugins' contributions and hard-coding `/wp-admin/` itself.

**Docs**
- `docs/developers.md`: removed 13 hook sections for hooks nothing in `includes/` ever fired (`lw_seo_title`, `lw_seo_title_separator`, `lw_seo_meta_description`, `lw_seo_description_length`, `lw_seo_og_tags`, `lw_seo_default_social_image`, `lw_seo_schema`, `lw_seo_local_schema`, `lw_seo_breadcrumb_items`, `lw_seo_breadcrumb_separator`, `lw_seo_before_meta`, `lw_seo_after_meta`, `lw_seo_settings_saved`); every remaining hook's name and arguments were re-checked against the code, and the `lw_seo_content_signals` docblock now says it runs last and receives only the set signals.
- `docs/settings-sitemap.md`, `docs/settings-ai.md`, `docs/settings-advanced.md`, `docs/markdown-endpoint.md` and `docs/site-manager-abilities.md` rewritten for the 1.6.0 behaviour; new `docs/cli.md`.

**Translations**
- `lw-seo.pot` regenerated (531 strings); the Hungarian (`hu_HU`) translation updated to 100% (92 new strings translated, 3 duplicate entries collapsed, obsolete strings dropped).

### Fixed
- Blocking "Claude-Web" did not block Anthropic's crawler; the setting now migrates to `ClaudeBot`.
- llms.txt linked the draft Privacy Policy page, listed the static front page twice, included noindex and password-protected posts, and showed HTML entities instead of decoded text.
- Markdown on the HTML URL (Accept negotiation) had no `Vary: Accept`, so page caches could serve the Markdown response to browsers; q-values are now honoured instead of a plain substring match.
- Markdown frontmatter was invalid YAML for titles containing apostrophes.
- HTML to Markdown lost Gutenberg images and tables, duplicated nested lists, flattened blockquotes, and dropped `<hr>`/`<br>`.
- `<strong>Note: </strong>text` lost the space after the bold text (rendered glued to the following word, and CommonMark would have ignored the emphasis markers entirely since whitespace sat just inside them).
- robots.txt was generated outside the `robots_txt` filter, dropping other plugins' rules and hard-coding `/wp-admin/`.
- Noindex post types and taxonomies were still listed in the sitemap.
- llms-full.txt generation no longer leaves the global `$post` changed after it runs.
- robots.txt's Content-Signal insertion now normalizes CRLF line endings before matching the `User-agent: *` group.
- YAML frontmatter stays parseable when a value contains C1 control characters, the U+FFFE/U+FFFF noncharacters, or invalid UTF-8 (previously PyYAML/libyaml rejected the block, or the value came out empty).
- llms.txt: two post types with the same plural label, or a type literally labelled "Optional", no longer lose a section to the other.
- LW Site Manager `set-meta` collapsed the Markdown override onto one line (`sanitize_text_field` folds newlines); it now uses `sanitize_textarea_field`, like the meta box, and keeps its newlines.
- llms.txt cache invalidation is far more precise: it now rebuilds only for a published post of a listed type (a scheduled post going live, an unpublish, or a trash all count), for the plugin's own post meta keys, for a term edit, for a site address/title/permalink-structure change, after a plugin version change, and after settings are saved (registered even while llms.txt is off, so re-enabling it never serves a copy cached from before). Saving a revision, autosave, draft, or a post of an unlisted type no longer clears the cache.

### Security
- The Markdown endpoint no longer serves noindex content or content with AI Input set to "No"; private posts use the `read_post` capability (so custom capability setups are respected) and answer 404 instead of 403 when access is denied.
- Category/tag Markdown honours a site-wide or per-term `ai-input=no`; a term's "## Posts" list only includes posts eligible under the same gate as the sitemap and llms.txt.
- `javascript:`, `vbscript:` and `data:` URLs are dropped from Markdown link/image/iframe destinations, including entity-encoded, `<…>`-wrapped and backslash-obfuscated variants of the scheme.
- Markdown URLs percent-encode control characters, backtick and backslash so an obfuscated destination can no longer break out of the link syntax and let the next piece of Markdown be read as a live link or raw HTML.
- Inline code fences are sized to one backtick longer than the longest backtick run in their content (with CommonMark's padding rule), and every point that concatenates rendered Markdown pieces (inline text, block/list/container children) inserts a space when it would otherwise fuse two backtick fences or leave a trailing backslash escaping the next piece — closing off ways a decoded `<img onerror>`-style payload could end up read as live HTML by a downstream CommonMark renderer.
- Text nodes, image `alt` text, and heading/list-item titles (post titles, product attribute labels/values, term names) are Markdown-escaped so post content can no longer inject a live link, emphasis, autolink or raw HTML tag into the output; WooCommerce product attribute values and labels go through the same escaping before being placed in the attribute table.
- YAML frontmatter values are `\u`-escaped for `<`, `>`, `[`, `]` and backtick, so a hostile title, author name, category/tag, excerpt or price can't be read as a heading, link or raw HTML by a CommonMark renderer without a frontmatter extension.
- llms.txt and llms-full.txt are now built as a logged-out visitor (user ID 0, restored afterwards even if the builder throws), so the shared cached copy no longer contains whatever `the_content`, a shortcode, or a membership/LMS plugin showed the user — often an admin — who happened to trigger the rebuild.
- llms.txt escapes Markdown syntax in the site title, summary, section headings, link titles and descriptions (SEO description or excerpt), and filters and percent-encodes link URLs through the same scheme filter as the Markdown endpoint, so an author-controlled title or excerpt can no longer inject a link or raw HTML.
- Per-post and per-term content signal values are whitelisted to `yes`/`no`; any other submitted value deletes the meta row instead of being stored.
- The custom Markdown override (post and term) can only be set by users with the `unfiltered_html` capability, because it is served unescaped at `/md`; other users see the field read-only and their existing value is preserved untouched (neither overwritten nor deleted). This applies to the post editor meta box, the term edit screen, and the LW Site Manager `set-meta` ability alike.
- LW Site Manager `set-meta` now requires `edit_post` / `edit_term` on the specific target object (previously only the generic `edit_posts` capability), and reports fields it silently left unchanged as `skipped` in the response (currently only `markdown_content` without `unfiltered_html`).
- LW Site Manager `get-meta`, `get-content-signals` and `get-markdown` now require the target object to be publicly readable, or the caller to have `edit_post` / `edit_term` on it — previously any caller with the generic `can_edit_posts` permission could read another user's drafts, private posts, password-protected posts, or terms of a non-public taxonomy.

### Removed
- `cohere-ai` removed from the crawler list (not documented by Cohere).

## [1.5.1] - 2026-09-06

### Fixed
- The release package and the Composer/Packagist dist no longer ship tests, docs or development configuration (`.gitattributes` export-ignore plus unified release excludes). A hosting malware scanner had flagged a unit-test fixture on a customer site

## [1.5.0] - 2026-08-24

### Added
- Canonical URL on post type archives (including the WooCommerce shop page); without it every filter/sort parameter became a separate indexable URL.
- Self-referencing canonical on paged post type archives and on the paged posts page.

### Fixed
- The blog posts page (`is_home()` with a static front page) received the front page's canonical, `og:url` and title. It now uses its own page meta.

### Changed
- Head meta output and document title filtering extracted from `Plugin` into `Meta\HeadMeta`, `Meta\SingularMeta`, `Meta\ArchiveMeta`, `Meta\TagRenderer`, `Meta\ArchiveContext` and `Meta\TitleFilter`.
- PHPStan baseline reduced 7 -> 5 entries.

## [1.4.2] - 2026-08-20

### Fixed
- Activation now registers the sitemap, robots.txt and llms.txt rewrite rules before flushing (`Activator`), so `/sitemap.xml` no longer 404s until the next permalink save. Covered by `ActivatorTest`.
- Virtual endpoints (`/sitemap.xml`, `/sitemap-*.xml`, `/llms.txt`, `/{post}/md`) were 301-redirected by `redirect_canonical` to a trailing-slash variant before the handler ran; `CanonicalGuard` now disables the canonical redirect for them. Covered by `CanonicalGuardTest`.

### Added
- `RewriteFlusher`: toggling sitemap / robots.txt / llms.txt schedules a rewrite flush for the next request (the current one cannot see the newly enabled rules). Rewrites are also flushed on deactivation. Covered by `RewriteFlusherTest`.

### Changed
- Tested up to WordPress 7.1.

## [1.4.1] - 2026-07-17

### Added
- PHPStan level 5 static analysis (`composer analyse`) with WordPress, WooCommerce, and WP-CLI stubs, plus a CI job that enforces it.

### Fixed
- Type-safety corrections flagged by static analysis: integer types for WordPress API parameters (author/user/comment/attachment ids), plus removal of redundant null-coalesce and dead code. All behaviour-preserving — no functional changes.

## [1.4.0] - 2026-07-17

### Added
- WP-CLI command surface under `wp lw-seo`:
  - `migrate rankmath|yoast` (`--dry-run`, `--yes`) — run an importer from the command line.
  - `redirect list|add|delete|import|export` — manage redirects (CSV round-trip).
  - `sitemap info|flush` — show the sitemap index URL / re-flush rewrite rules.
  - `option get|set|list|reset` — read and write LW SEO options.
- Yoast SEO migrator (`Migration\Yoast`) at parity with the RankMath importer:
  - Options from `wpseo_titles` / `wpseo_social` (titles, meta descriptions, per-type noindex, separator, social profiles, default OG image) and the knowledge-graph identity (`company_or_person` → `knowledge_type`, name, logo).
  - Post meta (`_yoast_wpseo_*`): title, description, canonical, OpenGraph/Twitter, robots (`meta-robots-noindex` `1` = noindex), primary category.
  - Term SEO read from the `wpseo_taxonomy_meta` option (`[taxonomy][term_id][field]`), including the string `wpseo_noindex` (`'noindex'`).
  - Yoast Premium redirects (`wpseo-premium-redirects-base`) when present.
  - Yoast `%%var%%` templates normalized to LW SEO variables; separator tokens (`sc-mdash`, …) mapped to characters.
- `Migration\MigratorInterface` shared by both migrators; the Import tab and AJAX handler are now provider-aware and render a Yoast block alongside RankMath.

### Security
- Markdown endpoint (`/md`, `/markdown`) now sends `X-Content-Type-Options: nosniff` on the response, preventing browsers from MIME-sniffing the plain-text Markdown body (which contains unescaped post content) as HTML.

## [1.3.14] - 2026-05-21

### Fixed
- **Fatal `TypeError` on every frontend singular page after a 1.3.13 RankMath migration.** `Plugin::get_og_image(): string` was receiving the `rank_math_og_content_image` cache array (`['check' => md5, 'images' => [...]]`) verbatim from `_lw_seo_og_image`. Root cause: 1.3.13's `Mappings::POST_META_MAP` included `'rank_math_og_content_image' => 'og_image'` based on the user-reported field count in #5, without checking that RankMath stores this key as a content-scan cache, not a user-selected URL.
- All OG-image read paths (`Plugin::get_og_image`, `Plugin::output_taxonomy_meta`, `RestApi::get_post_og`, `RestApi::get_post_twitter`, `MetaBox::render_meta_box`, `Admin\TermFields::render_social_section`) now coerce array values via `MetaCoerce::as_url()` — defensive against any already-bad row written by 1.3.13.
- One-time `CleanupV1314` pass on `init` (priority 99) scans `_lw_seo_og_image` post/term meta whose `meta_value` starts with `a:` (serialized array) and either normalizes it to a single URL or deletes the row. Guarded by `lw_seo_cleanup_v1314_done` option so it runs at most once.

### Changed
- `PostMetaMigrator` and `TermMetaMigrator` now call `MetaCoerce::is_writable_string()` before copying; for `og_image` they additionally extract a URL via `MetaCoerce::as_url()` and skip when none is found. Future RankMath cache shapes cannot land in string-typed `_lw_seo_*` slots.
- Removed `rank_math_og_content_image` from the migration map entirely.

## [1.3.13] - 2026-05-21

### Added
- WooCommerce slug-only permalinks (RankMath feature parity). Three new options on the WC settings tab:
  - `wc_remove_category_base` — strips `/product-category/`
  - `wc_remove_category_parent_slugs` — exposes leaf-only category URLs
  - `wc_remove_product_base` — strips `/product/`
- `SlugCollisionDetector` — checks each category's root slug against published root-level pages, WP reserved slugs, taxonomy / public-CPT rewrite bases, and WooCommerce special pages (shop / cart / checkout / my-account / terms). Colliding categories are silently skipped and listed in a notice on the WC tab. RankMath does not perform this check.
- `PermalinkRuleBuilder` — emits 5 rewrite rules per non-skipped category (root, embed, two feed variants, paginated), plus 2 product rules when `%product_cat%` is in the product permalink structure and `wc_remove_product_base` is on.
- `PermalinkWatcher` — orchestrates `rewrite_rules_array`, `term_link`, and `post_type_link` filters; soft-flushes on category CRUD, page CRUD (so a newly created page can reclaim its slug), and option change.
- RankMath migrator auto-copies `wc_remove_category_base`, `wc_remove_category_parent_slugs`, `wc_remove_product_base` from `rank-math-options-general` and flushes rewrites at the end of the migration run.

### Changed
- Migration "Woo permalink" warning is now severity `warning` (was `error`) and only fires when the LW SEO parity flag is OFF for a RankMath flag that is ON. Once the migrator copies the flag the warning clears.

## [1.3.12] - 2026-05-21

### Added
- RankMath migrator imports primary terms (`rank_math_primary_category`, `rank_math_primary_product_cat`, `rank_math_primary_product_brand`) into `_lw_seo_primary_{taxonomy}` post meta
- RankMath redirects DB table (`{prefix}rank_math_redirections`) is migrated into the LW SEO Redirects module; `sources` arrays are unserialized and each source becomes a separate LW SEO redirect entry, with `comparison` modes (`exact`, `regex`, `contains`, `start`, `end`) translated to LW SEO's regex flag
- RankMath Twitter overrides (`rank_math_twitter_title`/`_description`/`_image`) and `rank_math_og_content_image` are now migrated as OpenGraph fallbacks (LW SEO renders Twitter Cards from OG values)
- Migration UI warns when RankMath's WooCommerce permalink rewrites are active (`wc_remove_category_base`, `wc_remove_category_parent_slugs`, `wc_remove_product_base`) — disabling RankMath without preparing redirects 404s the affected URLs (LW SEO has no parity feature yet)
- Migration UI counts `rank_math_schema_*` post meta and other non-migratable keys (`rank_math_advanced_robots`, `rank_math_breadcrumb_title`, `rank_math_focus_keyword`, `rank_math_news_sitemap_robots`, `rank_math_pillar_content`, `rank_math_lock_modified_date`) so users see what was inspected but not moved

### Changed
- Post/term migration results split `skipped` into `skipped_already_present` (LW SEO target was filled) and `skipped_no_data` (no actionable RankMath data, e.g. default robots `["index","follow"]`); fixes the misleading "0 migrated, 730 skipped" reporting on real RankMath installs
- `MetaMigrator` split into atomic sub-migrators: `PostMetaMigrator`, `TermMetaMigrator`, `UserMetaMigrator`, `PrimaryTermMigrator`, `RedirectsMigrator`, `RobotsMigrator`, and `WarningCollector`

## [1.3.11] - 2026-05-08

### Fixed
- Open Graph and Twitter title on the homepage now uses the Homepage Title setting when a static page is configured as the front page (previously `output_meta_tags()` checked `is_singular()` before `is_front_page()`, so the singular meta path took over and rendered the page title instead)
- Default Social Image is now used as a fallback for Open Graph / Twitter on the homepage, taxonomy archives, and author archives (previously only applied to single posts)

## [1.3.10] - 2026-05-08

### Fixed
- Homepage Title setting (`title_home`) was ignored — now applied to the document `<title>` and Open Graph / Twitter titles on the front page and blog page

## [1.3.9] - 2026-04-30

### Changed
- Added missing `'default' => []` to top-level `input_schema` of `lw-seo/get-meta`, `lw-seo/get-content-signals`, and `lw-seo/get-markdown` so they can be invoked without arguments via the Abilities API

## [1.3.8] - 2026-03-22

### Added
- LW Site Manager integration - SEO abilities for AI agents
- `lw-seo/get-meta` ability - get SEO meta for posts and terms
- `lw-seo/set-meta` ability - set SEO meta for posts and terms
- `lw-seo/get-content-signals` ability - get resolved AI content signals
- `lw-seo/get-markdown` ability - get markdown representation of content
- `lw-seo/get-options` ability - get global SEO settings

## [1.3.7]

### Added
- Full SEO settings for taxonomy archives (title, description, noindex, social, AI signals)
- Custom markdown content field for posts, pages, products, and taxonomy terms
- Markdown endpoint support for all custom taxonomies (product_cat, product_tag, etc.)
- Per-term Content Signals override (ai-train, ai-input, search)
- Per-term social meta (OG title, OG description, OG image)
- `Options::get_term_meta()` / `set_term_meta()` for term meta management

### Fixed
- Markdown endpoint `/md` URL now works for WooCommerce product categories and custom taxonomies
- Product add-to-cart URL no longer contains `/md/` path in markdown output

## [1.3.6]

### Fixed
- Add `X-Robots-Tag: noindex` to markdown endpoint responses to prevent search indexing

## [1.3.5]

### Added
- `/markdown/` endpoint alias for `/md/`

## [1.3.4]

### Fixed
- Smarter autoloader fallback - supports root Composer dependency installs

## [1.3.3]

### Fixed
- HTML entities in product price markdown output (e.g. `&amp;nbsp;`)

## [1.3.2]

### Added
- Add to cart link in WooCommerce product markdown output

### Fixed
- Markdown endpoint now uses `add_rewrite_endpoint` for correct slug resolution

## [1.3.0]

### Added
- Content Signals - AI content usage HTTP headers and meta tags
- Markdown endpoint (`/md`) for AI agent content consumption
- Per-post AI content signal override (ai-train, ai-input, search)
- `Accept: text/markdown` content negotiation support
- WooCommerce product markdown rendering
- Taxonomy/category markdown rendering
- Hook system for extending markdown output

## [1.2.6]

### Fixed
- Graceful error when autoloader is missing (admin notice instead of fatal error)

## [1.2.5]

### Fixed
- WooCommerce products, product categories and product tags now included in XML sitemap

## [1.2.4]

### Fixed
- Minor fix

## [1.2.3]

### Added
- Hash-based tab navigation on settings page
- Updated ParentPage with SVG icon support from registry

## [1.2.2]

### Fixed
- Admin notice isolation for notices relocated by WordPress core JS

## [1.2.1]

### Changed
- Isolate third-party admin notices on LW plugin pages

## [1.2.0]

### Added
- Fresh POT file and Hungarian (hu_HU) translation

## [1.1.9]

### Added
- Central plugin registry from GitHub JSON

## [1.1.8]

### Added
- FAQ Gutenberg block with FAQPage schema
- LW Memberships and LW LMS in plugin registry

### Fixed
- Include missing Blocks files in release

## [1.1.7]

### Added
- RankMath SEO data migrator (Import tab)
- Migrate global options, post meta, term meta, user meta
- Dry-run preview before migration
- Template variable conversion (`%var%` to `%%var%%`)

## [1.1.6]

### Added
- REST API for headless WordPress support
- `/wp-json/lw-seo/v1/meta/{id}` - Get SEO meta data by post ID
- `/wp-json/lw-seo/v1/meta/term/{id}` - Get SEO meta data by term ID
- `/wp-json/lw-seo/v1/meta/author/{id}` - Get SEO meta data by author ID
- `/wp-json/lw-seo/v1/schema/{id}` - Get Schema.org JSON-LD by post ID
- `/wp-json/lw-seo/v1/breadcrumbs/{id}` - Get breadcrumbs by post ID

## [1.1.5]

### Added
- Media library picker for Social Image in post meta box
- Image preview in Social Image field
- Remove button for Social Image
- Priority info text (Social Image > Featured Image > Default Image)

## [1.1.3]

### Changed
- Minimum PHP version lowered to 8.1

## [1.1.2]

### Changed
- Unified LW Plugins overview page with centralized plugin registry
- Dynamic plugin cards with active/inactive status detection

## [1.1.1]

### Added
- 404 settings tab with redirect to homepage option

## [1.1.0]

### Added
- Redirect Manager for creating and managing URL redirects
- Support for 301, 302, 307, 410, and 451 redirect types
- Regex support for advanced redirect patterns
- CSV import/export for bulk redirect management
- Hit counter and last accessed tracking for redirects

## [1.0.12]

### Fixed
- Early translation loading in Local SEO shortcodes (WordPress 6.7+)

## [1.0.11]

### Fixed
- Early translation loading warning on WordPress 6.7+

## [1.0.10]

### Fixed
- Remove obsolete `require_once` from main plugin file

## [1.0.9]

### Changed
- PSR-4 autoloading with PascalCase file/folder names
- Composer autoloader now handles all class loading
- Updated `phpcs.xml.dist` for PSR-4 compatibility

## [1.0.8]

### Added
- Local SEO with LocalBusiness Schema.org markup
- Business type selection (100+ Schema.org types)
- Address, phone, email settings for structured data
- Opening hours with OpeningHoursSpecification schema
- Geo coordinates for location data
- Shortcodes: `[lw_address]`, `[lw_phone]`, `[lw_email]`, `[lw_hours]`, `[lw_map]`

## [1.0.7]

### Added
- WooCommerce SEO integration (auto-detects WooCommerce)
- Product-specific OpenGraph tags (price, availability, brand, condition)
- Product Schema.org markup with reviews and offers
- WooCommerce settings tab for product SEO configuration
- Sitemap settings for products and product taxonomies

## [1.0.6]

### Fixed
- Custom title separator now applies to document title

## [1.0.5]

### Added
- Default social image setting for posts without featured image
- Image upload field with WordPress media library

### Fixed
- Sitemap tab icon now displays correctly

## [1.0.4]

### Fixed
- PHPCS/WPCS coding standards compliance

### Changed
- Move template function to separate `functions.php`
- Update `phpcs.xml.dist` configuration

## [1.0.3]

### Added
- Unified "LW Plugins" admin menu for all LW plugins
- Plugin overview dashboard page
- Tabbed settings interface with vertical navigation
- AI/LLM section to control AI crawler access (GPTBot, Claude-Web, etc.)
- Block/allow individual AI crawlers via `robots.txt`

### Changed
- Settings moved from Settings > LW SEO to LW Plugins > SEO

## [1.0.2]

### Fixed
- Add rewrite rules for `robots.txt` to work independently of server config

## [1.0.1]

### Fixed
- Remove `final` keyword from `Post_Provider` to allow `Page_Provider` extension

## [1.0.0]

### Added
- Initial release
- Meta titles and descriptions
- Open Graph and Twitter Cards
- XML Sitemap
- Schema.org JSON-LD
- Breadcrumbs
- `robots.txt` optimization
- `llms.txt` generation
