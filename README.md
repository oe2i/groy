<div align="center">

# 📦Oe2i™ Groy

**Groy - a Laravel package designed to accelerate web application development with clean utilities and expressive helpers**

[![CI](https://github.com/oe2i/groy/actions/workflows/ci.yml/badge.svg)](https://github.com/oe2i/groy/actions/workflows/ci.yml)
[![Tests](https://img.shields.io/github/actions/workflow/status/oe2i/groy/tests.yml?style=flat-square&label=Tests)](https://github.com/oe2i/groy/actions/workflows/tests.yml)
[![Latest Release](https://img.shields.io/github/v/release/oe2i/groy?style=flat-square&include_prereleases&label=Latest%20Release)](https://github.com/oe2i/groy/releases)
[![Total Downloads](https://img.shields.io/packagist/dt/oe2i/groy?style=flat-square&label=Downloads)](https://packagist.org/packages/oe2i/groy)
[![License](https://img.shields.io/github/license/oe2i/groy?style=flat-square&label=License)](LICENSE)

[![PHP](https://img.shields.io/badge/PHP-8.5%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com/)
[![PHPStan](https://img.shields.io/badge/PHPStan-level%20max-brightgreen?style=flat-square)](phpstan.neon)
[![Pint](https://img.shields.io/badge/Code%20Style-Pint-orange?style=flat-square)](pint.json)
[![Rector](https://img.shields.io/badge/Rector-Laravel%2013-green?style=flat-square)](rector.php)
[![Creator](https://img.shields.io/badge/Creator-AO%E2%84%A2-blue?style=flat-square)](https://osawere.com)
[![© 2026 Oe2i™](https://img.shields.io/badge/%C2%A9%202026-Oe2i%E2%84%A2-black?style=flat-square)](https://oe2i.com)

</div>

Groy is a developer-friendly Laravel library built to streamline web application development. By eliminating repetitive boilerplate and offering intuitive, expressive tools out of the box, Groy helps you write cleaner code and ship features faster—without getting in the way of Laravel's native elegance.

---

<details>
<summary>Table of Contents</summary>

- [Installation](#installation)
- [Configuration](#configuration)
- [Features](#features)
- [Developer](#developer)
- [Changelog](#changelog)
- [Support](#support)

</details>

---

## Installation

Install via Composer (requires PHP `^8.5` and Laravel `^13.0`):

```bash
composer require oe2i/groy
```

See the [installation guide](docs/getting-started/installation.md) for full setup details.

---

## Configuration

Publish `config/groy.php` to customize the package defaults (such as `currency`, which defaults to `NGN` and can also be set via `GROY_CURRENCY` in `.env`):

```bash
php artisan vendor:publish --tag="groy:config" --force
```

> **Note:** `--force` overwrites an existing `config/groy.php` file if one is already published.   
> Omit it on first-time setup or if you want to keep local changes.

See the [configuration guide](docs/getting-started/configuration.md) for more details.

---

## Features

1. [Debug](docs/features/debug.md) — Formatted variable dumping, HTML rendering, and oversight helpers (`dump`, `render`, `exit`, `trace`, `oversight`, `ensure`)
2. [Number](docs/features/number.md) — Currency formatting in figures and words (`toAmount`, `toAmountInFigures`, `toAmountInWords`, `toAmountInTitleCase`)

---

## Developer

### Available Scripts

See [available scripts](docs/developer/scripts.md) for the full list of Composer scripts.

### Testing

See the [testing guide](docs/developer/testing.md) for running the test suite.

### Contributing & Releases

See the [contributing guide](docs/developer/contributing.md) for branch workflow, CI checks, and release instructions.

---

## Changelog

See the [changelog](CHANGELOG.md) for a history of notable changes.

---

## Maintainer

- **Anthony Osawere, AO™**
  <br/>🌐 [osawere.com](https://osawere.com)
  <br/>✉️ `anthony@osawere.com`
  <br/><a href="https://dev-null.sh/@osawereao" title="dev-null.sh" aria-label="dev-null.sh"><img src=".github/assets/dev-null.svg" height="20" alt="dev-null.sh" /></a>&nbsp;&nbsp;<a href="https://www.linkedin.com/in/osawereao" title="LinkedIn" aria-label="LinkedIn"><img src="https://img.icons8.com/ios-filled/50/6B7280/linkedin.png" height="20" alt="LinkedIn" /></a>&nbsp;&nbsp;<a href="https://x.com/osawereao" title="X" aria-label="X"><img src="https://cdn.simpleicons.org/x/6B7280" height="20" alt="X" /></a>&nbsp;&nbsp;<a href="https://www.instagram.com/osawereao" title="Instagram" aria-label="Instagram"><img src="https://cdn.simpleicons.org/instagram/6B7280" height="20" alt="Instagram" /></a>&nbsp;&nbsp;<a href="https://www.tiktok.com/@osawereao" title="TikTok" aria-label="TikTok"><img src="https://cdn.simpleicons.org/tiktok/6B7280" height="20" alt="TikTok" /></a>&nbsp;&nbsp;<a href="https://www.youtube.com/@osawereao" title="YouTube" aria-label="YouTube"><img src="https://cdn.simpleicons.org/youtube/6B7280" height="20" alt="YouTube" /></a>

## Support

- 🐛 [Issues](https://github.com/oe2i/groy/issues)

---

Copyright © 2026 [Oe2i™](https://oe2i.com).
