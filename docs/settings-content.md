# Content SEO Settings

Navigate to **LW Plugins → SEO → Content** to configure content-related SEO options.

## Meta Descriptions

### Auto-generate Meta Descriptions

When enabled, the plugin automatically creates meta descriptions from post content when no custom description is set.

- Uses the manual excerpt, or WordPress's automatic excerpt cut to 30 words
- Reads it through `get_the_excerpt()`, so membership/paywall plugins that mask the excerpt mask the description too
- Strips HTML tags; password-protected posts get no generated description
- Every description (custom or generated) passes the `lw_seo_meta_description` filter (see [developers.md](developers.md))

### Custom Meta Descriptions

Set custom meta descriptions per post/page using the SEO meta box in the editor:

1. Edit any post or page
2. Scroll to the **LW SEO** meta box
3. Enter your custom meta description
4. Save the post

## Title Templates and noindex per Content Type

Every public custom post type has its own rows in the **Custom post types**
section, next to the ones for posts, pages and taxonomies:

| Setting | Option key |
|---------|------------|
| Title template | `title_<type>` |
| Archive title (post types that have an archive) | `title_ptarchive_<type>` |
| noindex by default | `noindex_<type>` |

- An empty template keeps the title WordPress builds.
- A post type with the same name as a public taxonomy, or as another setting
  (`author`, `date`, `search`…), uses `title_pt_<type>` and
  `noindex_pt_<type>`, so the two never share a value.
- The values stay stored while the plugin that registers the post type is
  inactive.

```bash
wp lw-seo option set title_book '%%title%% %%sep%% Books %%sep%% %%sitename%%'
wp lw-seo option set noindex_book true
```

## Canonical URLs

### Enable Canonical URLs

Adds `<link rel="canonical">` tags to prevent duplicate content issues.

- Automatically generates canonical URL for each page
- Points search engines to the preferred version of a page
- Handles pagination correctly

### Custom Canonical URLs

Override the automatic canonical URL per post/page:

1. Edit the post/page
2. In the **LW SEO** meta box, find "Canonical URL"
3. Enter the full URL you want as canonical
4. Save

## Robots Meta

### Default Robots Settings

Configure default robots meta tags for different content types.

### Per-Post Robots

Override robots settings per post/page:

1. Edit the post/page
2. In the **LW SEO** meta box, find "Robots"
3. Select desired options:
   - **noindex** - Don't show in search results
   - **nofollow** - Don't follow links on this page

## SEO Meta Box

The LW SEO meta box appears on post/page edit screens and includes:

| Field | Description |
|-------|-------------|
| SEO Title | Custom title (overrides template) |
| Meta Description | Custom meta description |
| Canonical URL | Custom canonical URL |
| Robots | noindex/nofollow settings |
| OG Title | Custom Open Graph title |
| OG Description | Custom Open Graph description |
| OG Image | Custom social sharing image |

## Tips

- Write unique meta descriptions for important pages
- Keep meta descriptions between 120-155 characters
- Include a call-to-action in descriptions
- Use noindex for thin content, thank you pages, or internal search results
