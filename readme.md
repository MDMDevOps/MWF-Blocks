# MWF Blocks

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-3858e9?logo=wordpress&logoColor=fff)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4?logo=php&logoColor=fff)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](https://www.gnu.org/licenses/gpl-2.0.html)

Addons and enhancements for the WordPress core blocks.

## Description

MWF Blocks bundles several block enhancement packages into a single WordPress plugin:

- **Button Block Enhancements** — extended controls for the core button block
- **Navigation Block Enhancements** — extended controls for the core navigation block
- **Block Preset Classes** — register preset CSS classes selectable in the block editor
- **Featured Image Block Fallback** — fallback image support for the featured image block
- **Enable List Icons** — icon support for the core list block
- **Responsive Grid Extension** — responsive column controls for the core group/grid block

## Requirements

- WordPress 6.0+
- PHP 8.2+

## Installation

Download the latest release zip from the [Releases](https://github.com/MDMDevOps/MWF-Blocks/releases) page and install it through **Plugins > Add New > Upload Plugin**.

## Development

### Prerequisites

- PHP 8.2+
- Composer
- Node.js + npm
- Docker (for release builds)

### Setup

```bash
composer install
npm install
npm run build
```

### Linting

```bash
composer run phpstan      # PHPStan static analysis
composer run phpsniff     # PHP_CodeSniffer
composer run phpunit      # PHPUnit tests
```

### Building a Release

```bash
composer run build-release:docker
```

This produces a `mwf-blocks.zip` ready for distribution. The build runs inside Docker to ensure a clean, reproducible environment, and runs the PHP-Scoper dependency isolation step automatically.

## License

GPL-2.0-or-later — see [LICENSE](LICENSE).
