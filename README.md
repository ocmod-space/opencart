English | [Українська](README.uk.md)

# OpenCart 3.x

### ocmod.space edition

[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/supported-versions.php)
[![PHP Quality](https://github.com/ocmod-space/opencart/actions/workflows/php-lint.yml/badge.svg?branch=3.x)](https://github.com/ocmod-space/opencart/actions/workflows/php-lint.yml)
[![License: GPL-3.0-or-later](https://img.shields.io/badge/License-GPL--3.0--or--later-blue.svg)](LICENSE.txt)

**Familiar OpenCart. Modern PHP. Easier maintenance.**

An OpenCart 3.x distribution with refreshed dependencies, a carefully maintained core and the architecture store owners and extension developers already know.

## Why ocmod.space edition

- **Modern PHP runtime:** PHP 8.1 and later, with CI syntax checks across PHP 8.1–8.5.
- **Current dependency line:** Twig 3.x and SCSSPHP 2.x, with Composer security auditing in GitHub Actions.
- **A focused core:** selected advertising, fraud, payment and shipping integrations have been removed; the exact paths are listed in [deleted.txt](deleted.txt). Retained OpenCart functionality and project customizations remain documented through the changelog.
- **OpenCart extension model:** familiar MVC structure, OCMOD modifications and Events remain available.
- **Quality checks:** PHPStan analysis and automated GitHub Actions checks support ongoing maintenance.
- **Build identification:** the admin footer can show the OpenCart version with a short source commit identifier when deployment supplies `version.json`.
- **File deployment tooling:** [oc.deployer](https://github.com/ocmod-space/oc.deployer) supports browser and CLI workflows for maintaining store files.

Review [CHANGELOG.md](CHANGELOG.md) for the upstream fixes and project-specific changes. Third-party extension and theme compatibility depends on each integration and should be tested on a disposable store copy.

## Requirements

- PHP 8.1 or later and the OpenCart-required extensions, including cURL, GD, OpenSSL, Zlib and MySQLi (or the selected supported database driver).
- MySQL or MariaDB with InnoDB and `utf8mb4` support.
- Apache or Nginx.
- The committed Composer dependencies in `system/storage/vendor/`.

## Installation

Use the stable [`3.x` branch](https://github.com/ocmod-space/opencart/tree/3.x) for store installation. `sync/3.x` is the integration and validation branch and is not the recommended install source.

1. Place the repository contents in the intended web root. OpenCart application directories are at the repository root, not in an `upload/` directory.
2. Create the runtime configuration files by copying `config-dist.php` to `config.php` and `admin/config-dist.php` to `admin/config.php`. The web installer writes the database credentials and store URLs to these files during setup.
3. For Apache, rename `.htaccess.txt` to `.htaccess` and ensure `mod_rewrite` and the required `AllowOverride` settings are enabled. The template includes a rule denying HTTP access to local `.git` metadata.
4. For Nginx, include [`docs/nginx/deny-git.conf`](docs/nginx/deny-git.conf) directly inside the site’s `server` block. It protects `.git` at the web root; adapt the location paths when the store is installed in a subdirectory. Its `^~` prefix location keeps later regex locations from handling root Git metadata requests. Run `nginx -t` and reload Nginx after changing the site configuration.
5. Ensure the web server can write to the required storage directories, then open `/install/` and follow the installer. Remove or disable the installer directory after setup.
6. Confirm that requests to `/.git` and `/.git/config` are rejected by the deployed web server. For a standard installation, deploy only the application files and omit `.git`. When using oc.deployer, follow its deployment instructions because its file backup workflow uses a local Git repository.

## Updating

Review the release notes and extension compatibility first. Back up the store files and database using separate, tested procedures, deploy the reviewed files, and run any documented OpenCart database upgrade. Verify the storefront, administration, checkout, payment and shipping workflows, then inspect application and web-server logs. Test the procedure on a disposable copy before updating a live store.

## Deploying with oc.deployer

[oc.deployer](https://github.com/ocmod-space/oc.deployer) is a file deployment and maintenance tool for OpenCart. Its release includes browser-based and CLI workflows for:

- **Install** a store from a supported distribution.
- **Attach** an existing store to managed deployment.
- **Update** store files from the stable `3.x` branch.
- **Backup** and **Restore** store files.
- **Reinstall** application files through the web interface when a clean file set is needed.

See the [latest oc.deployer release and its instructions](https://github.com/ocmod-space/oc.deployer/releases) for the supported commands and workflow details. The OpenCart admin footer reads an optional root `version.json`; when it contains a matching OpenCart version and a valid 40-character commit SHA, the footer displays the first eight SHA characters beside the version. Deployment tooling can generate this file for build identification.

oc.deployer manages files. Database backup and database migrations are separate tasks: use a database backup tool and OpenCart’s supported upgrade process, and verify both independently.

## Branches

- `3.x` is the stable production branch and the recommended source for installation.
- `sync/3.x` is used to integrate and validate changes before promotion.
- `upstream-normalized/3.x` records the flattened official upstream history used by the synchronization workflow.

## License

Licensed under the [GNU General Public License, version 3 or later](LICENSE.txt).

## Project links

- [ocmod.space on GitHub](https://github.com/ocmod-space)
- [OpenCart upstream](https://github.com/opencart/opencart)
- [oc.deployer releases](https://github.com/ocmod-space/oc.deployer/releases)
