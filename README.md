# Mage2Expert Point Of Sale – Hyvä Compatibility

Makes [Mage2Expert Point Of Sale](https://magentoexpert.co.in/extensions/pos.html) work on stores that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features: outlets, cashiers, the terminal, payments, held sales,
returns, cash drawers, receipts, reports and admin settings.

The POS terminal is a full-screen cashier application built on RequireJS and jQuery. Without this module,
on a Hyvä store view the POS login page renders inside the Hyvä header and footer with no styling, and
cashiers cannot sign in.

This module renders the POS pages with the Hyvä theme fallback (Luma by default) – the same mechanism
Hyvä uses for its Luma checkout – so the terminal runs exactly as on a Luma store. The rest of the
store keeps using Hyvä.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Point Of Sale](https://magentoexpert.co.in/extensions/pos.html) (`mage2expert/module-pos`) 1.x
- Hyvä Theme with `hyva-themes/magento2-theme-fallback` (installed with Hyvä's Luma checkout) and
  `hyva-themes/magento2-compat-module-fallback`
- Static content of the fallback theme (`Magento/luma` by default) deployed for your locales

## Installation

```bash
composer require mage2expert/hyva-compat-pos
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode
bin/magento cache:flush
```

In production mode, make sure the fallback theme's static files are deployed, for example
`bin/magento setup:static-content:deploy -t Magento/luma <locales>`.

## What it supports on Hyvä

- POS cashier login, the terminal (product search, categories, cart, discounts, coupons, customers,
  cash/card/split payments, held sales, order history, returns, cash drawer) and receipts on Hyvä
  store views
- Uses the fallback theme set in **Stores → Configuration → Hyvä Themes → Theme Fallback**
  (theme fallback must be enabled there; it is enabled by default)
- Your own fallback URL list is kept; the POS pages are added to it

## How it works

A plugin adds the POS pages (`pos/login`, `pos/terminal`, `pos/checkout`) to Hyvä's theme fallback URL
list. When a cashier opens one of them, Hyvä switches that request to the fallback theme. Luma store views
are not affected.

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
