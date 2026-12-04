# Vapor Hub: Project Summary

## What the site is

Vapor Hub is an online vape shop for customers in Dubai and the rest of the UAE. Shoppers browse disposables, pod systems, e-liquids, devices and accessories, add them to a cart and order with Cash on Delivery. The shop owner manages products, orders, pages and every piece of site text from the WordPress admin, with no code needed.

## Client

A vape retailer in Dubai, UAE, trading as **Vapor Hub**. The company's legal name is not published here.

## Live domain

**vaporhub.ae** (launching soon)

## Platform

| | |
|---|---|
| CMS | WordPress 6.4+ (tested on 7.1) |
| Shop | WooCommerce 8.0+ (tested on 11.3) |
| Theme | **Vapor Hub**, a custom classic theme written from scratch for this project (not a child theme, no page builder) |
| Page builder | None. No Elementor. Layout comes from theme templates, and content is edited in the block editor and the Customizer |
| Hosting | AEserver (UAE) |
| Design | Layout style inspired by leading UAE vape stores. Colours come from the Vapor Hub logo (#338861, #1F5C40, #133D2B, accent #E8553D) |

## Plugins

| Plugin | Status | Purpose |
|---|---|---|
| WooCommerce | Required | Products, cart, checkout, orders, delivery zones |
| Rank Math SEO | Planned | SEO titles, schema, sitemaps. The theme prints a basic meta description until an SEO plugin is active, then steps aside |
| UAE card gateway: Telr, PayTabs or Network International (N-Genius) | Planned | Card payments once the client is approved by a provider that accepts vape merchants |
| WP Mail SMTP (or similar) | Optional | Reliable delivery of order and contact form emails |

No custom plugins or mu-plugins were needed. All custom code lives in the theme.

## Key features

- **18+ age check** popup on first visit, plus a required "I am 18 or older" tick box at checkout.
- **UAE checkout:** AED currency, emirate dropdown, delivery zones with a free-delivery threshold, store pickup, and Cash on Delivery. Classic cart and checkout so UAE card gateways plug in cleanly later.
- **Slide-in cart drawer** that opens after "Add to cart", with a free-delivery progress bar.
- **Homepage sections:** animated hero slider (autoplay, slow zoom, mobile-specific images), category tiles, promo banners, product carousels, brand logos, FAQ and call to action.
- **WhatsApp ordering:** floating WhatsApp button, "Quick Order" button in the header, pre-filled message.
- **Search with category filter** in the header, and shop filters by category, brand and price.
- **Everything editable without code:** 10 Customizer sections cover contact details, colours, header, slider, banners, homepage sections, footer and the age popup. Contact details are typed once and reused everywhere through shortcodes.
- **One-click demo setup** (Appearance > Vapor Hub Setup): imports 9 categories, 6 demo brands, 24 demo products with images, all info pages, menus, filters and UAE shop settings. It runs in small steps so it works on shared hosting, and a "Remove demo products" button clears the demo items later.
- **Built-in contact form** shortcode, with no extra plugin needed.
- **Fast and mobile first:** no jQuery plugins or sliders from third parties, fonts hosted locally (no Google Fonts requests), and about 230 lines of vanilla JavaScript.
- **SEO ready:** clean heading structure, meta description fallback, and compatible with Rank Math or Yoast.

## My role

**Developer and project lead.** I gathered the client requirements, planned the site and the plugin stack, directed and reviewed the build of the custom theme, tested the full install on a local WordPress and WooCommerce setup, prepared the setup guide and client checklist, and planned the SEO and payment gateway roadmap.

## Tech stack

- PHP 7.4+ (WordPress theme APIs, WooCommerce hooks and filters, Customizer API)
- HTML5, CSS3 (custom properties, grid, flexbox), vanilla JavaScript
- WordPress, WooCommerce
- Local testing: Docker (WordPress + WooCommerce, MariaDB), WP-CLI
- Fonts: Montserrat and Inter, self-hosted WOFF2

## What's in this repository

```
wp-content/themes/vaporhub/   the custom theme (all custom code)
demo-data/                    WooCommerce CSV of the 24 demo products (dummy data)
screenshots/                  desktop, mobile and admin screenshots of the tested build
THIRD_PARTY_NOTICES.md        licences for bundled fonts and what is not included
```

All products, brands, prices, phone numbers and addresses shown are demo placeholders.
