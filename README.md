# GedebukPress

A complete, clean, and beginner-friendly **WordPress plugin boilerplate**. Build any plugin faster with a solid, secure, and well-organized foundation — no business logic included, only infrastructure.

## Features

- **Hook Loader** — centralized system that registers all actions & filters in one place
- **Modular Architecture** — separate classes for admin, public, AJAX, database, i18n, activator & deactivator
- **Admin Panel** — ready-made menu, page templates (`admin/partials/`), and Settings API integration
- **AJAX Framework** — secure endpoints with nonce verification and capability checks built-in
- **Database Helper** — custom table creation via `dbDelta()` and table name helpers
- **i18n Ready** — translation system pre-configured with text domain `gedebukpress`
- **Clean Uninstall** — `uninstall.php` removes all plugin data automatically
- **No Composer required** — plain PHP classes, easy to understand and extend

## Installation

1. Upload the `gedebukpress` folder to `wp-content/plugins/` on your WordPress site
2. Go to **Plugins → Installed Plugins** in wp-admin
3. Find **GedebukPress** and click **Activate**

Or compress the folder into a `.zip` and use **Plugins → Add New → Upload Plugin**.

## Project Structure

```text
gedebukpress/
├── gedebukpress.php                        ← Plugin entry point
├── uninstall.php                           ← Cleanup on plugin deletion
├── readme.txt                              ← WordPress.org listing
├── includes/
│   ├── class-gedebukpress.php              ← Main coordinator
│   ├── class-gedebukpress-loader.php       ← Hook system
│   ├── class-gedebukpress-admin.php        ← Admin panel logic
│   ├── class-gedebukpress-public.php       ← Frontend logic
│   ├── class-gedebukpress-ajax.php         ← AJAX handlers
│   ├── class-gedebukpress-database.php     ← DB tables & queries
│   ├── class-gedebukpress-i18n.php         ← Translations
│   ├── class-gedebukpress-activator.php    ← Activation tasks
│   └── class-gedebukpress-deactivator.php
├── admin/
│   ├── assets/
│   │   ├── css/
│   │   │   └── gedebukpress-admin.css
│   │   ├── js/
│   │   │   └── gedebukpress-admin.js
│   │   └── img/
│   └── partials/                           ← Page templates (HTML only)
│       ├── dashboard.php
│       ├── settings.php
│       ├── data.php
│       └── reports.php
├── public/
│   └── assets/
│       ├── css/
│       │   └── gedebukpress-public.css
│       ├── js/
│       │   └── gedebukpress-public.js
│       └── img/
└── languages/                              ← .po/.mo/.pot translation files
```

## Quick Start

1. **Rename everything** — search & replace `gedebukpress`, `GedebukPress`, and `GEDEBUKPRESS` with your plugin's slug, class prefix, and text domain
2. **Update the plugin header** in `gedebukpress.php` — name, description, author, version
3. **Add your features** — register hooks in `class-gedebukpress.php`, implement logic in the relevant class
4. **Keep concerns separated** — PHP logic in `includes/`, HTML in `partials/`, CSS in `css/`, JS in `js/`

## Documentation, Examples & Generator

Full documentation, working example plugins, and the online boilerplate generator are available on the official website at **[gedebuk.dev](https://gedebuk.dev)**:

- **[Plugin Generator](https://gedebuk.dev)** — fill in a form and download a ready-to-install ZIP with all names, classes, and files rewritten automatically
- **[Documentation](https://gedebuk.dev)** — step-by-step guides covering Getting Started, Project Structure, Admin Panel, AJAX Endpoints, Database (`dbDelta`), Frontend, and Translation (i18n)
- **[Example Plugins](https://gedebuk.dev)** — ready-to-install reference plugins built on top of GedebukPress

## Requirements

- WordPress 5.8+
- PHP 7.4+

## Support

GedebukPress is free and open source. If it helps your work, consider supporting development:

[![Donate with PayPal](https://img.shields.io/badge/Donate-PayPal-00457C?style=for-the-badge&logo=paypal&logoColor=white)](https://paypal.me/DannieHerdyawan)

## License

GPLv2 or later — same as WordPress.
