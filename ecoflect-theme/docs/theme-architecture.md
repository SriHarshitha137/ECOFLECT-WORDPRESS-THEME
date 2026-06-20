# Theme Architecture

## Rendering Layer

`header.php` and `footer.php` provide the shared shell. `front-page.php` renders the marketing homepage. Named page templates render About, Products, and Contact. WordPress resolves individual products through `single-eco_product.php`, while `index.php` is the standards-compliant fallback.

All templates escape dynamic output and use native template functions such as `get_header()`, `wp_head()`, `wp_footer()`, `body_class()`, and `the_content()`.

## Content Model

The public `eco_product` post type supports title, editor content, featured images, and custom fields. The hierarchical `product_category` taxonomy provides Biodegradable, UV-Protective, and Stain-Resistant classifications.

Product-specific values use protected post meta keys:

- `_ecoflect_price`
- `_ecoflect_short_description`

The post type key is singular because WordPress uses it to resolve `single-eco_product.php`; its admin-facing label is **Eco Products**.

## Data Flow

Contact and newsletter forms submit to WordPress `admin-post.php`. Separate authenticated and unauthenticated hooks call the same handler. Each handler verifies its nonce before sanitization and validation.

Contact messages are inserted into `{prefix}_ecoflect_contacts`. Newsletter addresses are normalized to lowercase, deduplicated, and stored in the `ecoflect_newsletter_subscribers` option with autoload disabled.

```text
Browser form
   → admin-post.php
   → nonce verification
   → sanitization + validation
   → custom table or option storage
   → safe redirect with status
```

## Administration

The **Ecoflect Contacts** menu reads stored contact rows for users with `manage_options`. A Dashboard widget performs a limited query for the latest five submissions. Product metadata is saved only after nonce, autosave, and capability checks.

## Activation Lifecycle

`after_switch_theme` registers the content model for the current request, creates or upgrades the custom table with `dbDelta()`, seeds missing taxonomy terms and pages, conditionally inserts demo products, and flushes rewrites once. Normal requests never flush rewrite rules.

## Frontend Architecture

`css/custom.css` owns the design tokens and mobile-first components. Layouts use CSS Grid and Flexbox with primary enhancements at 768 px and desktop navigation at 960 px. `js/main.js` is dependency-free and progressively enhances navigation, filtering, form validation, notices, and anchor scrolling. Core content and form processing still remain server-rendered.

## Security and SEO

Mutating requests require WordPress nonces. Inputs are unslashed, sanitized, and validated; redirects use `wp_safe_redirect`; admin output is escaped and capability-gated. WordPress owns page titles through `title-tag`. Conditional descriptions avoid output when popular SEO plugins are active, allowing their metadata to remain authoritative.
