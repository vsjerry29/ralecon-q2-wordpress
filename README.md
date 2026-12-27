# Greenfield International School — Custom WordPress Website

A custom WordPress website built for **Greenfield International School** without page builders, form plugins, ACF, or third-party starter themes.

## 1. Project Overview

This repository contains:
- **Custom Theme (`theme/greenfield/`)** — Responsive blue-and-white theme using standard WordPress templates and editable **Homepage Settings** (Settings API + Media Library).
- **Custom Plugin (`plugin/greenfield-core/`)** — Registers the `school_news` custom post type, creates and manages the `{prefix}greenfield_enquiries` MySQL table via `dbDelta()`, handles secure frontend enquiry submissions (nonce, honeypot, PRG, server-side validation), and provides the **Parent Enquiries** admin management interface.
- **Database Export (`database/greenfield.sql`)** — Complete MySQL dump including pages, navigation menus, sample published/draft news articles, and custom enquiries table schema.

## 2. Technology Stack

- WordPress 7.2 (compatible with 6.0+)
- PHP 8.2 (compatible with 7.4+)
- MySQL 9.1 / MariaDB
- HTML5, CSS3 (Grid/Flexbox), Vanilla JavaScript

## 3. WAMPServer Requirements

- WAMPServer (or XAMPP) with Apache, PHP 7.4+, and MySQL/MariaDB running.
- `mod_rewrite` enabled for pretty permalinks (`/%postname%/`).

## 4. Installation Steps

1. Install WordPress locally at `C:\wamp64\www\greenfield-school`.
2. Copy `theme/greenfield/` to `wp-content/themes/greenfield/`.
3. Copy `plugin/greenfield-core/` to `wp-content/plugins/greenfield-core/`.
4. Import `database/greenfield.sql` via phpMyAdmin into your database (`greenfield-school`).
5. Update `siteurl` and `home` in `wp_options` if your local URL differs from `http://localhost/greenfield-school`.
6. Activate the **Greenfield International School** theme and **Greenfield School Core** plugin, then click **Settings → Permalinks → Save Changes**.

## 5. Administrator Access

Demo administrator credentials are **not** stored in this public repository. They are shared privately with the evaluator.

- **Local Website:** `http://localhost/greenfield-school/`
- **Dashboard:** `http://localhost/greenfield-school/wp-admin/`

## 6. Key Features & Management

- **Homepage Settings (`Dashboard → Homepage Settings`):** Edit the hero banner image (via WordPress Media Library), heading, supporting description, CTA button label, and destination URL.
- **School News (`Dashboard → School News`):** Create, edit, publish, or delete news articles with featured images and excerpts. The homepage automatically displays the **latest three published** articles and excludes drafts.
- **Parent Enquiries (`Dashboard → Parent Enquiries`):** View, search, filter by grade, inspect full details, and delete submitted parent enquiries stored in `{prefix}greenfield_enquiries`.

## 7. Screenshots

Add captured screenshots inside the [`screenshots/`](screenshots/) directory:
- `homepage.png` — Homepage with hero banner, sections, and latest 3 news articles
- `about.png` — About page
- `admissions.png` — Admissions page
- `contact.png` — Contact page with Google Maps embed and parent enquiry form
- `news-archive.png` — School News listing
- `news-single.png` — Individual news article
- `wp-admin-homepage-settings.png` — Homepage Settings dashboard screen
- `wp-admin-news.png` — School News management screen
- `wp-admin-enquiries.png` — Parent Enquiries dashboard screen
