=== ilGhera Contributo RAEE for WooCommerce ===
Contributors: ghera74
Donate link: https://www.ilghera.com/
Tags: woocommerce, raee, weee, eco-fee, electronic waste, italy
Requires at least: 6.0
Tested up to: 7.2
WC tested up to: 11.4.2
Requires PHP: 8.0
Stable tag: 1.0.13
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manage the Italian RAEE (WEEE) eco-fee in WooCommerce, in line with Italian law.

== Description ==

**ilGhera Contributo RAEE for WooCommerce** lets you manage the RAEE fee (the Italian eco-fee for waste electrical and electronic equipment, known as WEEE in English) in your WooCommerce store, in line with Italian law (Legislative Decree 49/2014).

= Main features =

* **RAEE categories (R1-R5)** - Full support for all RAEE categories
* **Preloaded rates** - Erion rates already configured and ready to use
* **Automatic calculation** - The fee is calculated automatically in the cart and at checkout
* **Product metabox** - A dedicated tab in the product settings to assign the category and the rate
* **Custom rates** - Override the rate for individual products
* **1:1 take-back** - An option at checkout to request the free collection of the old appliance, saved in the order and shown in the admin area and in the order emails
* **Editable rates table** - Add, edit and delete rates by subcategory, consortium and validity dates
* **Product subcategory** - Choose the subcategory on the product to get a deterministic rate
* **Bulk actions** - Quickly assign the RAEE category to several products
* **HPOS compatible** - Full support for WooCommerce High-Performance Order Storage

= Supported RAEE categories =

* **R1** - Cold and climate (refrigerators, freezers, air conditioners)
* **R2** - Large white goods (washing machines, dishwashers, ovens)
* **R3** - TVs and monitors (televisions, monitors, screens)
* **R4** - Small appliances and consumer electronics (small appliances, PCs, phones)
* **R5** - Light sources (lamps, fluorescent tubes)

= Documentation =

Read the [full documentation](https://www.ilghera.com/documentation/ilghera-contributo-raee-for-woocommerce/) for detailed guides on how to use the plugin.

= Support =

For help, visit the [support forum](https://wordpress.org/support/plugin/ilghera-contributo-raee-for-woocommerce/) or contact us at [ilghera.com](https://www.ilghera.com/support/).

= Premium version =

Upgrade to the [Premium version](https://www.ilghera.com/product/contributo-raee-for-wc-premium/) to get:

* Reports for your consortium declarations: choose a period (or a shortcut: current month, last month, current quarter, current year, last year) and get orders, items and the total fee, split by RAEE category and by order
* Report export to CSV
* Print-ready report, to save as PDF from the browser
* Automatic updates
* Priority support

== External services ==

This plugin does not connect to any external service and does not send any data from your site by itself.

The plugin only shows links to pages on ilghera.com (the documentation, the support page and the Premium product page). They open in a new browser tab only when you click them. The Premium link includes the parameters `utm_source`, `utm_medium` and `utm_campaign`, and points to the Italian or the English page depending on the language of the logged-in user. No personal or store data is added to the link. Once you open ilghera.com, that website's own privacy policy applies.

== Installation ==

= Automatic installation =

1. In your WordPress admin, go to **Plugins > Add New**
2. Search for "ilGhera Contributo RAEE for WooCommerce"
3. Click **Install Now** and then **Activate**

= Manual installation =

1. Download the plugin ZIP file
2. Go to **Plugins > Add New > Upload Plugin**
3. Select the ZIP file and click **Install Now**
4. Activate the plugin

= Setup =

1. Go to **WooCommerce > Contributo RAEE**
2. Configure the general settings
3. Check the preloaded rates
4. Assign the RAEE categories to your products

== Frequently Asked Questions ==

= What is the RAEE fee? =

The RAEE fee is a mandatory environmental fee used to fund the collection, treatment and recycling of waste electrical and electronic equipment (RAEE, or WEEE in English). It is set by Italian law, which transposes the European directives.

= Do I have to show the fee separately? =

Yes. Under Italian law (Legislative Decree 49/2014), the RAEE fee must be visible and separate from the product price at the time of purchase.

= What is 1:1 take-back? =

1:1 take-back is a consumer right provided by Legislative Decree 49/2014. When buying a new electrical appliance, the customer can ask for the free collection of the equivalent old appliance.

= Are the rates already configured? =

Yes, the plugin includes the preloaded Erion rates.

= Can I set a different rate for a single product? =

Yes. In the RAEE tab of the product settings you can enter a custom rate that replaces the default rate of the category.

= Is the plugin compatible with HPOS? =

Yes, the plugin is fully compatible with WooCommerce High-Performance Order Storage (HPOS).

= Can I exclude a product from the fee? =

Yes. The fee is applied only to products that have a RAEE category. In the RAEE tab of the product settings, leave the category empty, or use the bulk action that removes the RAEE category in the products list, and no fee is applied to that product.

== Screenshots ==

1. General settings page
2. RAEE rates management
3. RAEE tab in the product settings
4. Fee shown at checkout
5. 1:1 take-back option at checkout
6. RAEE details in the order, in the admin area
7. RAEE column in the products list
8. Bulk action to assign the category

== Changelog ==

= 1.0.13 =
Release date: December 24, 2026

* Update: compatibility with WooCommerce 11.4.1

= 1.0.12 =
Release date: December 17, 2026

* Update: compatibility with WooCommerce 11.3.2

= 1.0.11 =
Release date: December 10, 2026

* Update: compatibility with WordPress 7.2

= 1.0.10 =
Release date: November 26, 2026

* Update: compatibility with WooCommerce 11.3.1

= 1.0.9 =
Release date: November 19, 2026

* Bug fix: link to the Premium version in the user's language, with tracking

= 1.0.8 =
Release date: November 12, 2026

* Update: compatibility with WooCommerce 11.3.0

= 1.0.7 =
Release date: November 5, 2026

* Update: compatibility with WooCommerce 11.2.2

= 1.0.6 =
Release date: October 15, 2026

* Update: compatibility with WooCommerce 11.2.1

= 1.0.5 =
Release date: October 8, 2026

* Update: compatibility with WooCommerce 11.2.0

= 1.0.4 =
Release date: September 24, 2026

* Update: compatibility with WooCommerce 11.1.2
* Bug fix: text domain aligned with the plugin slug (translations from WordPress.org)
* Enhancement: RAEE subcategory on the product for a deterministic rate
* Bug fix: readme and Premium tab list only the features that exist

= 1.0.3 =
Release date: September 10, 2026

* Update: compatibility with WooCommerce 11.1.0

= 1.0.2 =
Release date: August 20, 2026

* Update: compatibility with WordPress 7.1

= 1.0.1 =
Release date: August 13, 2026

* Update: compatibility with WordPress 7.0
* Update: compatibility with WooCommerce 11.0.1

= 1.0.0 =
* Update: first public release
* Update: support for RAEE categories R1-R5
* Update: preloaded Erion rates
* Update: automatic eco-fee calculation
* Update: product metabox with RAEE tab
* Update: 1:1 take-back management
* Update: bulk actions to assign the category
* Update: HPOS compatibility
* Update: take-back notification email

== Upgrade Notice ==

= 1.0.0 =
First version of the plugin.
