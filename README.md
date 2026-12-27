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

## Test Dashboard Login

- **URL:** `http://localhost/greenfield-school/wp-admin/`
- **Username:** `jerry`
- **Password:** `1234`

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

## References

Used the official WordPress documentation as a reference while building the website.

- Editable homepage: [WordPress Settings API](https://developer.wordpress.org/plugins/settings/settings-api/) and [Media Library](https://developer.wordpress.org/reference/functions/wp_enqueue_media/).
- School News: [Registering Custom Post Types](https://developer.wordpress.org/plugins/post-types/registering-custom-post-types/) and [WordPress Template Hierarchy](https://developer.wordpress.org/themes/templates/template-hierarchy/).
- Parent Enquiries: [WordPress Database API (wpdb)](https://developer.wordpress.org/reference/classes/wpdb/) and [WordPress Nonces](https://developer.wordpress.org/apis/security/nonces/).

These were used as references during development.
