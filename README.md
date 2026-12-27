# Greenfield International School — Custom WordPress Website

A production-quality custom WordPress website built for **Greenfield International School** without page builders, form plugins, ACF, or third-party starter themes.

## 1. Project Overview

This repository contains:
- **Custom Theme (`theme/greenfield/`)** — Responsive blue-and-white academic design system with native WordPress template hierarchy and editable **Homepage Settings** (Settings API + Media Library).
- **Custom Plugin (`plugin/greenfield-core/`)** — Registers the `school_news` custom post type, creates and manages the `{prefix}greenfield_enquiries` MySQL table via `dbDelta()`, handles secure frontend enquiry submissions (nonce, honeypot, PRG, server-side validation), and provides the **Parent Enquiries** admin management interface.
- **Database Export (`database/greenfield.sql`)** — Complete MySQL dump including pages, navigation menus, sample published/draft news articles, and custom enquiries table schema.

## 2. Technology Stack

- WordPress 7.2 (compatible with 6.0+)
- PHP 8.2 (compatible with 7.4+)
- MySQL 9.1 / MariaDB
- HTML5, CSS3 (responsive Grid/Flexbox), Vanilla JavaScript

## 3. WAMPServer Requirements

- WAMPServer with Apache, PHP 7.4+, and MySQL/MariaDB running.
- `mod_rewrite` enabled for pretty permalinks (`/%postname%/`).

## 4. Installation Steps

1. Install WordPress locally at `C:\wamp64\www\greenfield-school`.
2. Copy `theme/greenfield/` to `wp-content/themes/greenfield/`.
3. Copy `plugin/greenfield-core/` to `wp-content/plugins/greenfield-core/`.
4. Import `database/greenfield.sql` via phpMyAdmin into your database (`greenfield-school`).
5. Update `siteurl` and `home` in `wp_options` if your local URL differs from `http://localhost/greenfield-school`.

## 5. Demo Dashboard Login

> **Note:** Demo-only credentials for local evaluation. Change or remove before any public deployment.

- **Dashboard URL:** `http://localhost/greenfield-school/wp-admin/`
- **Username:** `demo_admin`
- **Password:** `GreenfieldDemo!2026`

## 6. Key Features & Management

- **Homepage Settings (`Dashboard → Homepage Settings`):** Edit the hero banner image (via WordPress Media Library), heading, supporting description, CTA button label, and destination URL.
- **School News (`Dashboard → School News`):** Create, edit, publish, or delete news articles with featured images and excerpts. The homepage automatically displays the **latest three published** articles and excludes drafts.
- **Parent Enquiries (`Dashboard → Parent Enquiries`):** View, search, filter by grade, inspect full details, and delete submitted parent enquiries stored in `{prefix}greenfield_enquiries`.
