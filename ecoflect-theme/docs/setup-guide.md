# Ecoflect Setup Guide

## 1. Install WordPress

Prepare a WordPress installation running PHP 7.4+ and MySQL 5.7+ or MariaDB 10.4+. Confirm that pretty permalinks are supported by the web server.

## 2. Install and Activate the Theme

Copy `ecoflect-theme` to `wp-content/themes/ecoflect-theme`, then activate **Ecoflect** under **Appearance → Themes**.

Activation automatically:

- creates `{prefix}_ecoflect_contacts` using the active WordPress database prefix;
- creates Home, About, Products, and Contact pages when missing;
- configures Home as the static front page;
- registers three product categories;
- creates six demo products only when no published products exist; and
- refreshes rewrite rules once.

## 3. Configure Navigation

The theme has a built-in navigation fallback. To customize it, create a menu under **Appearance → Menus**, add the four generated pages, and assign it to **Primary Navigation**.

## 4. Add Product Images

Edit each item under **Eco Products** and assign a Featured Image. Use square source files at least 1200 × 1200 px. WordPress produces a 600 × 600 hard crop for cards while preserving larger sizes for the single-product view.

Existing media may need thumbnail regeneration if the theme is added after upload.

## 5. Manage Products

Each Eco Product provides:

- title and long description through the WordPress editor;
- featured image;
- Product Category assignment;
- Price; and
- Short Description.

Use the category names and slugs created by the theme so the front-end filters continue to match: `biodegradable`, `uv-protective`, and `stain-resistant`.

## 6. Contact Messages and Newsletter

Contact form messages appear under **Ecoflect Contacts** and the latest five appear on the Dashboard. Newsletter addresses are stored in the non-autoloaded `ecoflect_newsletter_subscribers` option. Both handlers use `admin-post.php`, nonce verification, sanitization, and server-side validation.

For high-volume production use, add a privacy retention policy and export/delete tooling appropriate to local data regulations.

## 7. SEO and Performance

The theme prints contextual descriptions for the primary pages. When Yoast SEO or Rank Math is active, the fallback descriptions are disabled to avoid duplicates. Configure titles, social previews, and schema through the chosen SEO plugin.

Use compressed WebP or AVIF product photography, enable full-page caching at the host, and consider hosting the included Google fonts locally if privacy or regional compliance requires it.

## 8. Troubleshooting

- **Product links show 404:** save **Settings → Permalinks** once.
- **Pages use the wrong layout:** select the corresponding Ecoflect page template in the page editor.
- **No demo items:** demo creation intentionally stops when a published Eco Product already exists.
- **Messages are not stored:** confirm the database user can create tables and that the table uses the current WordPress prefix.
