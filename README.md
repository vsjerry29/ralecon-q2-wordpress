# Greenfield International School

A custom WordPress website built for the Ralecon assignment.

## Project Structure

- `theme/greenfield/` – Custom WordPress theme.
- `plugin/greenfield-core/` – Handles School News and Parent Enquiries.
- `database/greenfield.sql` – Database export.

## Requirements

- WAMPServer or XAMPP
- WordPress
- PHP 7.4 or newer
- MySQL or MariaDB

## Setup

1. Install WordPress in `C:\wamp64\www\greenfield-school`.
2. Copy the `greenfield` theme folder into `wp-content/themes/`.
3. Copy the `greenfield-core` plugin folder into `wp-content/plugins/`.
4. Create a database named `greenfield-school`.
5. Import `database/greenfield.sql` using phpMyAdmin.
6. If your local URL is different, update the `siteurl` and `home` values in the `wp_options` table.
7. Open the WordPress dashboard and activate the Greenfield theme and Greenfield School Core plugin.
8. Go to **Settings → Permalinks** and click **Save Changes**.

## Login

Website: http://localhost/greenfield-school/

Dashboard: http://localhost/greenfield-school/wp-admin/

Test administrator credentials will be shared separately.

## Features

**Homepage**

The banner image, heading, description and button can be edited from Homepage Settings in the dashboard.

**School News**

Add and manage news articles from the School News menu. The three latest published articles appear on the homepage. Each article has its own page.

**Parent Enquiries**

Parents can submit an enquiry using the contact form. Submitted enquiries are saved in the dashboard under Parent Enquiries, where they can be viewed and deleted.
