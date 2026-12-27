# Greenfield International School

A custom WordPress website built for the Ralecon WordPress assignment. It uses a custom theme and a small custom plugin; no page builder or form plugin is required.

## Project structure

```text
theme/
  greenfield/
    assets/
      css/
      images/
      js/
    archive-school_news.php
    footer.php
    front-page.php
    functions.php
    header.php
    index.php
    page-about.php
    page-admissions.php
    page-contact.php
    page.php
    single-school_news.php
    style.css
plugin/
  greenfield-core/
    greenfield-core.php
database/
  greenfield.sql
```

## Requirements

- WordPress
- PHP 7.4 or newer
- MySQL or MariaDB
- A local PHP environment such as WAMPServer or XAMPP

## Installation

1. Set up a local WordPress installation.
2. Create a MySQL database for the site.
3. Import `database/greenfield.sql` using phpMyAdmin or the MySQL command line.
4. Copy `theme/greenfield/` into `wp-content/themes/greenfield/`.
5. Copy `plugin/greenfield-core/` into `wp-content/plugins/greenfield-core/`.
6. Update the database connection values in `wp-config.php` to match your local environment.
7. If the local URL differs from the URL stored in the database, update the `siteurl` and `home` options in the `wp_options` table.
8. Sign in to WordPress admin and activate **Greenfield** under Appearance → Themes.
9. Activate **Greenfield Core** under Plugins.
10. Open Settings → Permalinks and save the settings to refresh rewrite rules.

## Features

### Custom theme

The theme contains templates for the homepage, About, Admissions, Contact, the School News archive and individual School News articles. It registers the document title, featured images, custom image sizes, a custom logo and primary/footer navigation menus. CSS and JavaScript assets are enqueued through WordPress.

### Editable homepage banner

The **Homepage Settings** dashboard page lets an administrator change the hero image, heading, description, button label and button URL. The settings are stored as a WordPress option. The image selector uses the built-in Media Library.

### School News

The **School News** custom post type is registered by the plugin. Staff can create and publish articles with a title, body, featured image and publication date. The homepage queries the three latest published articles, and each article has its own single-post template. The archive template lists the news posts.

### Parent enquiry form

The Contact page contains a parent enquiry form with fields for parent name, email, phone, grade and message. The form posts to WordPress's `admin-post.php` handler. The plugin checks a nonce, sanitizes and validates the submitted fields, and stores valid enquiries in a custom database table created on plugin activation. Administrators can view saved enquiries under **Parent Enquiries** in the dashboard.

## How the project is built

- Theme presentation and page templates live in `theme/greenfield/`.
- Site-specific functionality that should remain available independently of the theme lives in `plugin/greenfield-core/greenfield-core.php`.
- WordPress hooks register theme setup, asset loading, dashboard settings, the School News post type and enquiry form handlers.
- The database export is provided in `database/greenfield.sql`.

## Hardest part

The enquiry workflow connects a public form to WordPress's server-side request handler and a custom database table. The handler checks the form nonce, cleans submitted values, validates the email and selected grade, inserts the enquiry using the WordPress database API, and redirects back with a status value. The table is created with `dbDelta()` when the plugin is activated.

## Official documentation

The implementation uses WordPress core APIs. These official references explain the APIs used in the theme and plugin:

- [Theme functions and custom functionality](https://developer.wordpress.org/themes/core-concepts/custom-functionality/)
- [Theme setup hook: `after_setup_theme`](https://developer.wordpress.org/reference/hooks/after_setup_theme/)
- [Theme support: `add_theme_support()`](https://developer.wordpress.org/reference/functions/add_theme_support/)
- [Navigation menus: `register_nav_menus()`](https://developer.wordpress.org/reference/functions/register_nav_menus/)
- [Enqueuing scripts and styles](https://developer.wordpress.org/reference/functions/wp_enqueue_script/)
- [Settings API](https://developer.wordpress.org/plugins/settings/settings-api/)
- [Registering custom post types](https://developer.wordpress.org/plugins/post-types/registering-custom-post-types/)
- [Creating tables with plugins and `dbDelta()`](https://developer.wordpress.org/plugins/creating-tables-with-plugins/)
- [WordPress database class: `wpdb`](https://developer.wordpress.org/reference/classes/wpdb/)
- [Admin post handlers](https://developer.wordpress.org/reference/hooks/admin_post_action/)
- [Nonces](https://developer.wordpress.org/apis/security/nonces/)
- [Sanitizing data](https://developer.wordpress.org/apis/security/sanitizing/)
- [Escaping data](https://developer.wordpress.org/apis/security/escaping/)
- [PHP manual: prepared statements](https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php)

These links are API documentation and learning references, not a list of third-party code snippets.
