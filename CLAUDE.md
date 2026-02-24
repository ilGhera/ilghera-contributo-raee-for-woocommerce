# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

ilGhera Contributo RAEE for WooCommerce is a WordPress/WooCommerce plugin for managing RAEE (WEEE) eco-contribution fees in compliance with Italian regulations (D.Lgs. 49/2014).

**Requirements**: WordPress 6.0+, WooCommerce 8.0+, PHP 8.0+

## Plugin Structure

```
ilghera-contributo-raee-for-woocommerce/
├── ilghera-contributo-raee-for-woocommerce.php  # Main plugin file
├── uninstall.php                                 # Cleanup on uninstall
├── readme.txt                                    # WordPress.org readme
├── includes/
│   ├── class-icrfw.php              # Singleton orchestrator
│   ├── class-icrfw-admin.php        # Settings page (tabs: General, Rates, Takeback)
│   ├── class-icrfw-product.php      # Product metabox, bulk actions, columns
│   ├── class-icrfw-rates.php        # CRUD for rates table
│   ├── class-icrfw-cart.php         # Fee calculation in cart/checkout
│   ├── class-icrfw-takeback.php     # 1:1 takeback (ritiro) functionality
│   ├── class-icrfw-install.php      # DB tables, default data import
│   ├── ilghera-notice/              # License notification system (submodule)
│   └── premium/                     # Premium-only features
├── css/
│   ├── icrfw-style.css              # Frontend styles
│   └── icrfw-admin-style.css        # Admin styles
├── js/
│   └── icrfw-admin.js               # Admin scripts
├── data/
│   └── erion-rates-default.json     # Preloaded Erion rates
└── languages/                        # Translation files
```

## Database

### Custom Table: `{prefix}icrfw_rates`

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT(20) | Primary key |
| category | VARCHAR(10) | RAEE category (R1-R5) |
| subcategory | VARCHAR(100) | Optional subcategory |
| description | VARCHAR(255) | Rate description |
| rate | DECIMAL(10,4) | Fee amount in EUR |
| unit | VARCHAR(20) | Unit type (default: 'piece') |
| consortium | VARCHAR(50) | Consortium name (erion, ecodom, etc.) |
| effective_date | DATE | Rate start date |
| expiry_date | DATE | Rate end date (null = no expiry) |

### Post Meta (Products)

| Meta Key | Description |
|----------|-------------|
| `_icrfw_category` | RAEE category (R1-R5) |
| `_icrfw_rate_override` | Custom rate override |
| `_icrfw_exempt` | Exempt from eco-contribution (yes/no) |

### Order Meta (HPOS compatible)

| Meta Key | Description |
|----------|-------------|
| `_icrfw_total_fee` | Total RAEE fee |
| `_icrfw_fee_details` | Fee breakdown by product (JSON) |
| `_icrfw_takeback_requested` | 1:1 takeback requested (yes/no) |
| `_icrfw_takeback_description` | Takeback appliance description |
| `_icrfw_takeback_products` | RAEE products in order (JSON) |

## RAEE Categories

| Code | Name | Examples |
|------|------|----------|
| R1 | Freddo e clima | Refrigerators, freezers, air conditioners |
| R2 | Grandi bianchi | Washing machines, dishwashers, ovens |
| R3 | TV e monitor | TVs, monitors, displays |
| R4 | PED e elettronica | Small appliances, PCs, phones |
| R5 | Sorgenti luminose | Lamps, fluorescent tubes |

## Key Hooks

### Cart/Checkout
```php
// Fee calculation
add_action('woocommerce_cart_calculate_fees', 'add_raee_fees');

// Save order data
add_action('woocommerce_checkout_create_order', 'save_order_raee_data', 20, 2);
```

### Product
```php
// Product data tab
add_filter('woocommerce_product_data_tabs', 'add_raee_tab');
add_action('woocommerce_product_data_panels', 'raee_tab_content');
add_action('woocommerce_process_product_meta', 'save_raee_data');

// Bulk actions
add_filter('bulk_actions-edit-product', 'register_bulk_actions');
add_filter('handle_bulk_actions-edit-product', 'handle_bulk_action', 10, 3);
```

### Takeback
```php
// Checkout checkbox
add_action('woocommerce_review_order_before_submit', 'display_takeback_checkbox');

// Email notification
add_action('woocommerce_order_status_processing', 'send_takeback_notification');
```

## Options

| Option Key | Default | Description |
|------------|---------|-------------|
| `icrfw-enabled` | 1 | Enable/disable fee calculation |
| `icrfw-fee-label` | "Eco-contributo RAEE" | Fee label in cart |
| `icrfw-fee-taxable` | "no" | Whether fee is taxable |
| `icrfw-takeback-enabled` | 1 | Enable 1:1 takeback |
| `icrfw-takeback-email` | admin_email | Takeback notification recipient |
| `icrfw-takeback-text` | ... | Checkout checkbox text |
| `icrfw-premium-key` | "" | Premium license key |

## Free vs Premium Features

| Feature | Free | Premium |
|---------|:----:|:-------:|
| RAEE categories (R1-R5) | ✓ | ✓ |
| Product metabox | ✓ | ✓ |
| Preloaded Erion rates | ✓ | ✓ |
| Fee in checkout | ✓ | ✓ |
| 1:1 takeback checkbox | ✓ | ✓ |
| Basic takeback email | ✓ | ✓ |
| Bulk category assignment | ✓ | ✓ |
| Import/Export CSV rates | - | ✓ |
| Consortium reports | - | ✓ |
| PDF export | - | ✓ |
| Takeback tracking | - | ✓ |
| Statistics dashboard | - | ✓ |

## Development

### Naming Conventions
- Class prefix: `ICRFW_`
- Function prefix: `icrfw_`
- Option prefix: `icrfw-`
- Meta prefix: `_icrfw_`
- Text domain: `icrfw`

### HPOS Compatibility
The plugin declares HPOS compatibility in the main file:
```php
\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
```

### Adding Premium Features
Premium features go in `includes/premium/` directory. The main file checks for their existence before loading:
```php
if (file_exists(ICRFW_INCLUDES . 'premium/class-icrfw-import-export.php')) {
    // Load premium classes
}
```

## Testing Checklist

1. **Product configuration**
   - Assign RAEE category to product
   - Set custom rate override
   - Mark product as exempt

2. **Cart/Checkout**
   - Add RAEE product to cart
   - Verify fee appears in totals
   - Complete order, check order meta

3. **Takeback**
   - Enable takeback checkbox
   - Submit order with takeback request
   - Verify notification email sent
   - Check order admin display

4. **Bulk actions**
   - Select multiple products
   - Assign category via bulk action
   - Verify all products updated
