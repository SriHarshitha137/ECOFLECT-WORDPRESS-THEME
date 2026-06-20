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
HOME PAGE
<img width="1365" height="602" alt="image" src="https://github.com/user-attachments/assets/d5dc6f4a-21a1-4d38-93d0-180b5a186d04" />


<img width="1365" height="604" alt="image" src="https://github.com/user-attachments/assets/5932fea6-3afb-4fdf-a84d-3ccb8b5fb368" />


<img width="1365" height="606" alt="image" src="https://github.com/user-attachments/assets/4cddcb3c-b3d3-4107-9d8a-4b163264a934" />


<img width="1365" height="602" alt="image" src="https://github.com/user-attachments/assets/ccd8bef2-6bc4-49fb-8887-4ded12cb2521" />


<img width="1365" height="606" alt="image" src="https://github.com/user-attachments/assets/d19df0c8-b2e6-41e3-92b5-1585fd027a60" />


<img width="1365" height="597" alt="image" src="https://github.com/user-attachments/assets/90ec2040-a410-4de1-aaff-41ce49620612" />


<img width="1365" height="605" alt="image" src="https://github.com/user-attachments/assets/4b8e1e9c-be34-42b6-bf59-eb40798b7b7b" />


<img width="1365" height="281" alt="image" src="https://github.com/user-attachments/assets/92f7e9ee-69da-41c3-a31e-b1615cede892" />


About Us

<img width="1365" height="602" alt="image" src="https://github.com/user-attachments/assets/4f9ca766-b78f-4039-a841-c39d8e8d46f0" />


<img width="1365" height="602" alt="image" src="https://github.com/user-attachments/assets/61a43d13-ac9f-454e-ade5-92889bb5414c" />


<img width="1365" height="605" alt="image" src="https://github.com/user-attachments/assets/eedead99-a2a7-4ad0-9f49-906cd2a3c5ca" />


<img width="1365" height="605" alt="image" src="https://github.com/user-attachments/assets/092e5bb4-a015-415e-814d-257224d5b32c" />


<img width="1365" height="599" alt="image" src="https://github.com/user-attachments/assets/514d85cd-414d-4d43-8b30-35186cdbdeca" />


<img width="1365" height="597" alt="image" src="https://github.com/user-attachments/assets/954525d2-00a5-422e-bc9f-b0012b59383e" />


PRODUCTS

<img width="1365" height="603" alt="image" src="https://github.com/user-attachments/assets/4c0b2b57-0f5f-4234-b2e5-f7a59a9c39f2" />


<img width="1365" height="602" alt="image" src="https://github.com/user-attachments/assets/f812702c-2b26-491e-8c7a-9a218f0b6ebe" />


<img width="1365" height="593" alt="image" src="https://github.com/user-attachments/assets/7c03d173-f6e0-4aa3-b8a0-c6b0969a65aa" />


<img width="1365" height="598" alt="image" src="https://github.com/user-attachments/assets/0e49525d-0d1a-4c38-b0ed-5fa1e7e1ec1f" />


<img width="1365" height="598" alt="image" src="https://github.com/user-attachments/assets/7be20ff6-ceb9-4efb-a164-bc55c15b80e5" />


We can also have filters in it

<img width="1365" height="597" alt="image" src="https://github.com/user-attachments/assets/88301e54-2cd3-4219-a10f-1ee64f84aa20" />

ABOUT A SINGLE PRODUCT (TO KNOW MORE ABOUT IT)

<img width="1365" height="604" alt="image" src="https://github.com/user-attachments/assets/93ea4964-ed83-467f-8623-fb84eb3af796" />


<img width="1365" height="597" alt="image" src="https://github.com/user-attachments/assets/d45e96d6-1a9b-49d0-9540-ba7d6c4e9223" />


<img width="1365" height="599" alt="image" src="https://github.com/user-attachments/assets/80a1a3ec-c357-4ca9-ae82-f48f24467d47" />


IF WE CLICK ON "ENQUIRE ABOUT THIS PRODUCT" and CONTACT


<img width="1365" height="599" alt="image" src="https://github.com/user-attachments/assets/a9e3a062-6b1b-4beb-938e-ae826cf87b47" />


<img width="1365" height="600" alt="image" src="https://github.com/user-attachments/assets/4556eb31-a632-4b88-a718-f90eda71eea7" />


<img width="1365" height="606" alt="image" src="https://github.com/user-attachments/assets/0e25a0d8-3249-4541-883b-924aa44f2bee" />


<img width="1365" height="602" alt="image" src="https://github.com/user-attachments/assets/ab93ff11-1e35-4f69-bd14-9011263f404f" />



VALIDATION

<img width="1355" height="532" alt="image" src="https://github.com/user-attachments/assets/3e357d6e-1889-44c1-80f1-5bd7cd9ad86d" />


IF ALL  REQUIRED FIELDS ARE FILLED THEN THE MESSAGE WILL BE SUCCESSFULLY SENT

<img width="560" height="518" alt="image" src="https://github.com/user-attachments/assets/02643065-271e-475c-a3b4-67d41201507f" />


<img width="557" height="521" alt="image" src="https://github.com/user-attachments/assets/c3d787ce-cfa5-4d42-a382-bbaef91754b5" />

If we click on SHOP ECO(button)

<img width="1364" height="608" alt="image" src="https://github.com/user-attachments/assets/0324292e-4ec0-4f6c-99d3-c891047053f7" />


<img width="1365" height="600" alt="image" src="https://github.com/user-attachments/assets/62cd8c20-1865-4ac4-ba37-8b4a3d748d94" />


<img width="1361" height="592" alt="image" src="https://github.com/user-attachments/assets/1ed49a0a-9dfe-481e-aa5c-706b9900df44" />


##ADMIN PANEL

THE USERS WHO SUBMITTED THEIR DATA CAN BE VIEWED HERE


<img width="1365" height="608" alt="image" src="https://github.com/user-attachments/assets/e6a76fd6-31a9-42b4-998c-bfeab7f18687" />




## Live Demo

No public live demo is bundled with this repository. After installation, run the site locally or deploy it to any WordPress-compatible PHP/MySQL host.

## Requirements

- WordPress 6.2 or newer
- PHP 7.4 or newer
- MySQL 5.7+ or MariaDB 10.4+

## License

Released under the [MIT License](LICENSE).
