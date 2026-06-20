# Ecoflect WordPress Theme

## Project Overview

Ecoflect is a production-minded custom WordPress theme for a sustainable fashion startup. It was built from scratch with native WordPress APIs, semantic HTML5, responsive CSS, vanilla JavaScript, PHP, and MySQL—without a page builder or frontend framework.

## Features

- Premium mobile-first design with an accessible glassmorphism navigation
- Custom Eco Products post type and Product Categories taxonomy
- Product price and short-description meta box
- Responsive, JavaScript-filtered product collection
- Secure contact form saved to a custom database table
- Admin contacts screen and recent-contacts dashboard widget
- Nonce-protected newsletter signup with duplicate prevention
- Six automatically generated demo products
- Contextual meta descriptions with Yoast SEO and Rank Math compatibility
- Custom 600 × 600 cropped product image size
- Translation-ready strings, escaped output, sanitized input, and reduced-motion support

## Folder Structure

```text
ecoflect-theme/
├── css/custom.css
├── docs/setup-guide.md
├── docs/theme-architecture.md
├── js/main.js
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page-about.php
├── page-contact.php
├── page-products.php
├── single-eco_product.php
├── screenshot.png
└── style.css
```

## Installation

1. Copy the `ecoflect-theme` folder into `wp-content/themes/`.
2. Sign in to WordPress administration.
3. Open **Appearance → Themes** and activate **Ecoflect**.
4. Open **Settings → Permalinks** and click **Save Changes** if product links return 404 errors.
5. Optionally configure a custom menu under **Appearance → Menus** and assign it to **Primary Navigation**.

See [docs/setup-guide.md](docs/setup-guide.md) for the full setup checklist.

## Theme Activation

Activation creates the contact database table, Home/About/Products/Contact pages, product categories, and demo content. Home is assigned as the static front page. Existing pages and products are not overwritten.

## Demo Product Setup

If no published Eco Products exist, activation generates six products with sample prices, descriptions, and categories. Add featured images from **Eco Products → Edit Product → Featured Image**. WordPress generates the optimized `eco-product` crop when images are uploaded.

## Screenshots

The included `screenshot.png` is used by WordPress on the Appearance → Themes screen.

## Live Demo

No public live demo is bundled with this repository. After installation, run the site locally or deploy it to any WordPress-compatible PHP/MySQL host.

## Requirements

- WordPress 6.2 or newer
- PHP 7.4 or newer
- MySQL 5.7+ or MariaDB 10.4+

## License

Released under the [MIT License](LICENSE).
