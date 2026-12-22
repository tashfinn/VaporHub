# Vapor Hub: WooCommerce theme for a Dubai vape shop

![WordPress](https://img.shields.io/badge/WordPress-6.4+-21759B?logo=wordpress&logoColor=white)
![WooCommerce](https://img.shields.io/badge/WooCommerce-8.0+-96588A?logo=woocommerce&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/Vanilla%20JS-F7DF1E?logo=javascript&logoColor=black)
![Client project](https://img.shields.io/badge/Client-Dubai%2C%20UAE-1F5C40)

A custom WordPress + WooCommerce theme built from scratch for **Vapor Hub**, an online vape shop in Dubai, UAE. Live at [vaporhub.ae](https://vaporhub.ae).

![Homepage](screenshots/02-homepage-desktop.jpg)

## Highlights

- Custom classic theme, no page builder, no third-party JavaScript libraries
- 18+ age popup and age confirmation at checkout
- UAE checkout: AED, emirate dropdown, delivery zones, free-delivery progress bar, Cash on Delivery
- Slide-in cart, WhatsApp ordering, header search with category filter
- Every text, colour and image editable in Appearance > Customize
- One-click demo setup that builds the whole shop in about 20 seconds

See [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md) for the full write-up.

## My role

Freelance **developer and project lead** for the client: requirements, site and plugin planning, building and reviewing the custom theme, full local testing (Docker, WP-CLI), the client setup guide, and the **SEO** and payment-gateway roadmap. I also handle the shop's ongoing SEO.

**Tech stack:** PHP · WordPress theme APIs · WooCommerce hooks · Customizer API · HTML5 · CSS3 · vanilla JavaScript · Docker · WP-CLI

## Screenshots

| Desktop | Mobile |
|---|---|
| ![Category](screenshots/03-category-page-desktop.jpg) | ![Home mobile](screenshots/11-homepage-mobile.jpg) |
| ![Product](screenshots/04-product-page-desktop.jpg) | ![Product mobile](screenshots/13-product-page-mobile.jpg) |
| ![Cart](screenshots/06-cart-desktop.jpg) | ![Cart drawer mobile](screenshots/14-cart-drawer-mobile.jpg) |
| ![Checkout](screenshots/07-checkout-desktop.jpg) | ![Checkout mobile](screenshots/15-checkout-mobile.jpg) |

More in [screenshots/](screenshots/), including the admin setup page and the Customizer.

## Try it locally

1. Install WordPress and the WooCommerce plugin.
2. Zip the `wp-content/themes/vaporhub` folder and upload it at **Appearance > Themes > Add New Theme > Upload Theme**, then activate it.
3. Go to **Appearance > Vapor Hub Setup** and click **Import the demo shop**.
4. The importer turns on WooCommerce "Coming soon" mode. Switch it to Live at **WooCommerce > Settings > Site visibility** to see the shop logged out.

## Repository layout

```
wp-content/themes/vaporhub/
  inc/                theme setup, WooCommerce hooks, Customizer, demo importer, shortcodes, SEO
  template-parts/     header search, age gate, homepage sections
  assets/             CSS, JS, self-hosted fonts, logo
  demo/               demo data (JSON), pages and placeholder images used by the importer
demo-data/            WooCommerce CSV of the demo products
screenshots/
```

## Not included

WordPress core, third-party plugins, `wp-config.php`, databases and uploads are deliberately left out. See [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md).

## Licence

The theme code is GPL-2.0-or-later, as declared in `style.css`. The Vapor Hub name and logo belong to the client.

---

Built by **Miftahul Islam Tashfin**: [GitHub](https://github.com/tashfinn)
