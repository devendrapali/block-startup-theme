# New Theme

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

#### WordPress Integration

- Activate the theme in WordPress admin
- Customize theme settings through the WordPress Customizer
- Use block editor for content creation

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
