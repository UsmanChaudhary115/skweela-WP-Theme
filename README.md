# Skweela — WordPress Theme

> A crisp, modern WordPress theme for product-led SaaS landing pages and marketing sites.

---

## Quick overview

Skweela is a lightweight, static WordPress theme focused on conversion-oriented landing pages. It's organized for easy editing of sections, assets, and templates without deep WordPress knowledge.

This repository contains only the theme files (drop into `wp-content/themes/` of a WordPress install).

## Project structure (high level)

- `style.css` — Theme metadata and global styles entry.
- `functions.php` — Theme setup, script/style enqueues, and helper functions.
- `header.php`, `footer.php`, `index.php`, `single.php`, `front-page.php` — Core theme templates and entry points.
- `page-*.php` — Custom page templates for specific pages (contact, demo, privacy, blog, etc.).
- `template-parts/` — Reusable page sections and components (hero, features, newsletter, footer, etc.).
- `assets/` — Static assets used by the theme:
  - `css/` — Compiled CSS files (animations, index, etc.).
  - `images/` — Theme imagery and icons.
  - `js/` — JavaScript (interactive bits).

> Note: The repository ships compiled assets — no build step required to use the theme.

## Installation

1. Copy the `skweela-wp-theme` folder into your WordPress install under `wp-content/themes/`.
2. In the WordPress admin, go to Appearance → Themes and activate "Skweela".
3. Create pages and choose the appropriate page templates (e.g., `Front Page`, `Contact`).

Optional: If you're developing, back up files before editing. Use a child theme to preserve upstream updates.

## Usage & customization

- Edit template parts in `template-parts/` to adjust layout blocks (hero, features, CTA, etc.).
- Update styles in `assets/css/index.css` or override via a child theme.
- Replace images in `assets/images/` and update references in templates.

## Contributing

This theme is intended to be simple and easy to tweak. Contributions are welcome:

- Bug reports or feature requests: open an issue.
- Small fixes: submit a PR with focused changes and a short description.

Please keep pull requests minimal and focused on one change at a time.

## License

Include your chosen license here (e.g., MIT, GPL-2.0+). If you want WordPress compatibility, GPL-2.0+ is recommended.
