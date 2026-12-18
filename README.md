# Block Startup

A modern WordPress theme boilerplate designed for startups, featuring responsive design, optimized performance, and developer-friendly tooling.

## Getting Started for Developers

This guide provides manual setup instructions for developers to get started with the theme development.

### Prerequisites

Before you begin, ensure you have the following installed on your system:

- **Node.js** (version 20 or higher) - for JavaScript tooling and dependencies
- **PHP** (CLI with mbstring extension) - for WordPress development
- **Composer** - for PHP dependency management

### Installation

1. **Clone the repository:**
   ```bash
   git clone <your-repo-url>
   cd startup-theme
   ```

2. **If using as boilerplate in an existing site:**

   If you're integrating this theme into an existing WordPress site or project, after cloning, remove the following files and folders that may conflict with your existing setup:

   ```bash
   rm -rf .git
   rm -rf .github
   rm -rf node_modules
   rm -rf vendor
   rm eslint.config.mjs
   rm stylelint.config.mjs
   rm package-lock.json
   rm composer.lock
   # Remove any other conflicting files as needed
   ```

   This ensures no conflicts with your existing development environment and dependencies.

3. **Set up the development environment:**
   
   The project includes a Makefile for automated setup. Run:
   ```bash
   make all
   ```
   
   This command will:
   - Install Node.js, PHP, and Composer if they're not already installed
   - Install npm dependencies
   - Install Composer dependencies
   
   Alternatively, if you already have the prerequisites installed, you can run:
   ```bash
   npm install
   composer install
   ```

### Replacing Placeholders

This theme boilerplate uses placeholders that need to be replaced with your specific theme information. The placeholders are located throughout the codebase in various files (PHP, JavaScript, CSS, JSON, Markdown, etc.).

Use your code editor's find-and-replace feature or command-line tools to replace the following placeholders:

- `{{THEME_NAME_LC}}` → `new-theme`
- `{{THEME_TITLE}}` → `New Theme`
- `{{THEME_PACKAGE_NAME}}` → `New_Theme`
- `{{THEME_PACKAGE_NAME_LC}}` → `new_theme`

**Command-line replacement example:**
```bash
# Replace in all relevant files
find . -type f \( -name "*.php" -o -name "*.js" -o -name "*.css" -o -name "*.json" -o -name "*.md" -o -name "*.txt" \) -not -path "./node_modules/*" -not -path "./vendor/*" | xargs sed -i 's/{{THEME_NAME_LC}}/new-theme/g'
find . -type f \( -name "*.php" -o -name "*.js" -o -name "*.css" -o -name "*.json" -o -name "*.md" -o -name "*.txt" \) -not -path "./node_modules/*" -not -path "./vendor/*" | xargs sed -i 's/{{THEME_TITLE}}/New Theme/g'
find . -type f \( -name "*.php" -o -name "*.js" -o -name "*.css" -o -name "*.json" -o -name "*.md" -o -name "*.txt" \) -not -path "./node_modules/*" -not -path "./vendor/*" | xargs sed -i 's/{{THEME_PACKAGE_NAME}}/New_Theme/g'
find . -type f \( -name "*.php" -o -name "*.js" -o -name "*.css" -o -name "*.json" -o -name "*.md" -o -name "*.txt" \) -not -path "./node_modules/*" -not -path "./vendor/*" | xargs sed -i 's/{{THEME_PACKAGE_NAME_LC}}/new_theme/g'
```

**Important:** After replacing placeholders, verify that all files have been updated correctly and test the theme to ensure everything works as expected.

### Development Workflow

#### Code Quality Tools

- **ESLint** for JavaScript linting:
  ```bash
  npx eslint assets/js/
  ```

- **Stylelint** for CSS linting:
  ```bash
  npx stylelint assets/css/
  ```

- **PHP CS Fixer** for PHP code formatting:
  ```bash
  composer run php-cs-fixer fix
  ```

#### File Structure

- `assets/css/` - Stylesheets
- `assets/js/` - JavaScript files
- `assets/fonts/` - Font files
- `parts/` - Template parts
- `patterns/` - Block patterns
- `templates/` - Page templates

- `inc/blocks/` - SCF blocks (one folder per block, auto-registered)
- `acf-json/` - SCF field groups (Local JSON, loaded and saved automatically)
- `theme.json` - Fonts, font sizes, colours and spacing (edit in Appearance > Editor > Styles)

#### Styles (fonts, sizes, colours)

Typography and colours for body text, headings, links and buttons live in `theme.json`, so they can be changed in **Appearance > Editor > Styles** without code. Don't hard-code font families, font sizes or colours in CSS; use the preset variables instead, e.g. `var(--wp--preset--color--primary)` or `var(--wp--preset--font-size--large)`. The older `--c-*`, `--fs-*` and `--color-*` variables in `style.css` are aliases of those presets.

#### SCF Blocks

Requires the **Secure Custom Fields** plugin (ACF Pro works too).

Every folder in `inc/blocks/` (or in `inc/blocks/categories/category-<name>/`, which also creates an inserter category) is registered as a block named `acf/theme-<folder-name>`. A block folder contains:

```
inc/blocks/my-block/
├── my-block.php     # render template (required)
├── my-block.css     # optional, loaded only where the block is used
├── my-block.js      # optional, loaded only where the block is used
└── preview.png      # optional inserter preview image
```

The block's settings come from the header comment of its PHP file:

```php
<?php
/**
 * Block Name: My Block
 * Description: What the block does (shown in the inserter).
 * Block Keywords: hero, banner
 * Block Icon: star-filled                (optional Dashicon slug or SVG; default theme icon)
 * Block Mode: preview                     (optional: preview | edit | auto; default preview)
 * Script Dependencies: slick, jquery      (optional: jquery, slick, lenis or any script handle)
 * Style Dependencies: slick               (optional)
 * Block Requires: woocommerce             (optional: only register when the plugin is active; woocommerce, gravityforms, or a function/class name)
 */
```

Note: the block's *name* (`acf/theme-<folder>`) comes from the folder and is saved in page content, so don't rename a block folder once the block is in use. The *title* shown in the editor comes from `Block Name:`.

**Fields:** create a field group in **SCF > Field Groups** with the location rule *Block is equal to <your block>*. It is saved to `acf-json/` automatically, so it travels with the theme. Read fields in the template with `get_field('field_name')`. Every block also gets the shared **Block Options** group (width, background, height, spacing), shown as the last tab in the block's sidebar. Start your own field group with a tab (e.g. "Content") so its fields sit in the same tab bar. Call `site_render_block_options($block, 'prefix')` in the template to use them (see existing blocks).

**Layout:** theme blocks are full-width sections by default (alignfull), so backgrounds span the page and stacked sections have no gap between them. Put the content in a `.wrap` element with the Block Options width class (`$site_block_opts['class']`); `.wrap` centres it at that width and adds a side gutter (`--site-gutter`) so it never touches the screen edge. Use the section's own padding (`.custom-block`) for vertical spacing. Small inline blocks (Subscription, Post Share, Accordion Text) stay in the normal content column; change the list with the `site_block_default_align` filter.

**Combined blocks and content conversion:** some older blocks were folded into newer ones (inner banners into Banner – Page Header, Hero Default into Banner – Hero, CTA Text / One Column into CTA – Call to Action, 50/50, Two Column and Text & Image into Text & Image, Contact Details into Contact Form, Related Posts into Post Grid). `inc/block-migrations.php` converts any saved content that still uses an old block, once per site on the first admin page load after the update (a revision is saved first). If you combine blocks again, add the old block to `site_block_migration_map()` and raise `SITE_BLOCK_MIGRATION_VERSION`.

**Shared parts for section blocks:** `assets/css/components.css` (colour schemes `.scheme-tint|dark|brand`, `.eyebrow`, `.section-head`, `.tag`, `.chip`, `.check-list`, `.grid-cols`, `.ui-card`, search form) and `inc/block-ui.php` (`site_section_head()`, `site_scheme_class()`, `site_heading_html()`, `site_block_image()`, `site_search_form()`). Buttons always use `site_button()` from `inc/button-styles.php`, so they follow Styles → Blocks → Button. Everything uses theme.json presets only.

#### WordPress Integration

- Activate the theme in WordPress admin
- Install and activate Secure Custom Fields
- Use the block editor for content creation

### Building for Production

Currently, this theme doesn't require a build step as it uses vanilla CSS and JavaScript. For production deployment:

1. Ensure all placeholders are replaced
2. Run code quality checks
3. Zip the theme folder (excluding `node_modules/`, `vendor/`, and development files)
4. Upload to WordPress site

### Contributing

1. Follow the code quality standards
2. Run all linting tools before committing
3. Test changes in a local WordPress environment

### Support

For issues or questions, please check the repository's issue tracker or contact the development team.
