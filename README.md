# ShubhPress

A lightweight, Gutenberg-first WordPress theme foundation for an editorial and learning website.

> **Status:** Complete implementation pass. The theme includes homepage modules, Customizer controls, article layouts, sidebars, ad placements and accessibility-focused navigation. WordPress integration testing is still required in a live WordPress installation.

## Features

- WordPress classic theme structure with `theme.json` editor settings.
- Responsive post-card listing and an empty-content state.
- Registered primary and footer navigation locations.
- Custom logo, featured images, wide blocks, responsive embeds, and editor styles.
- Accessible skip link, focus styles, semantic landmarks, and reduced-motion support.
- Centralized responsive design tokens with dark-mode and system-color support.
- Self-hosted DM Sans typography and a navy/blue homepage palette based on the provided preview.
- Customizable hero content, category shortcuts, article/resource sections, author profile, footer and newsletter integration.
- No required external fonts, libraries, or runtime services.

## Requirements

- WordPress 6.6 or newer
- PHP 8.0 or newer

## Install in WordPress

1. Download or clone this repository.
2. If uploading through the WordPress dashboard, create a ZIP whose top-level folder is `shubhpress`.
3. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**.
4. Upload the ZIP, install it, and activate **ShubhPress**.
5. Add posts and featured images, then assign navigation menus under **Appearance → Menus**.
6. Under **Appearance → Customize → ShubhPress**, update the homepage, author and contact details, and select categories for resources/testimonials.
7. Connect a newsletter form by pasting supported form markup from your email provider, or set a subscription URL in the Customizer.

For manual installation, copy the `shubhpress` folder into `wp-content/themes/`.

## Repository layout

```text
style.css       Theme metadata and frontend styles
functions.php   Theme setup, support flags, menus, and asset loading
theme.json      Gutenberg settings and global style presets
assets/css/     Shared design tokens and frontend/editor global styles
header.php      Document head, branding, primary navigation
index.php       Main post listing and fallback template
footer.php      Footer and WordPress hooks
README.txt      Short installation and release notes
```

## Development

The theme uses PHP and native WordPress APIs, with CSS and `theme.json` for styling. There is no build step or runtime dependency. For WordPress API autocomplete and diagnostics in VS Code, run `composer install` to install the development-only WordPress stubs. Keep theme-specific design and presentation in this repository; site-specific functionality that should survive a theme change belongs in a plugin.

Git Updater reads the repository URI and branch from `style.css`. For each WordPress update, publish a matching versioned release ZIP named `shubhpress-VERSION.zip` (for example, `shubhpress-1.3.0.zip`).

## License

ShubhPress is distributed under the GNU General Public License v2 or later. See [LICENSE](LICENSE).
The bundled DM Sans font is separately licensed under the SIL Open Font License 1.1; see [OFL-DM-Sans.txt](assets/fonts/OFL-DM-Sans.txt).
