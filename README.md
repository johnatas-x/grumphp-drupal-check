# GrumPHP drupal-check task

[![CI](https://github.com/johnatas-x/grumphp-drupal-check/actions/workflows/ci.yml/badge.svg)](https://github.com/johnatas-x/grumphp-drupal-check/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/johnatas-x/grumphp-drupal-check)](https://packagist.org/packages/johnatas-x/grumphp-drupal-check)
[![License](https://img.shields.io/packagist/l/johnatas-x/grumphp-drupal-check)](LICENSE)

A [GrumPHP](https://github.com/phpro/grumphp) task running [drupal-check](https://github.com/mglaman/drupal-check) on your changed files: it fails when your Drupal code uses **deprecated APIs** (and optionally reports analysis and style issues).

> [!NOTE]
> drupal-check 1.x is built on PHPStan 1, which is not compatible with Drupal 12. On Drupal 11.3+, prefer
> [PHPStan](https://phpstan.org/) with [phpstan-drupal](https://github.com/mglaman/phpstan-drupal) and
> [phpstan-deprecation-rules](https://github.com/phpstan/phpstan-deprecation-rules) (e.g. via [Angry Bearded](https://github.com/johnatas-x/angry-bearded)).
> This extension stays maintained for existing projects.

## Compatibility

This extension follows [GrumPHP](https://github.com/phpro/grumphp)'s versions: release `x.y.z` targets GrumPHP `x.y` (since 2.27.2, any `x.y.*` patch release of GrumPHP).

| Extension | GrumPHP  | PHP                       |
|-----------|----------|---------------------------|
| `2.27.*`  | `2.27.*` | 8.2 – 8.6 (Drupal 10, 11) |
| `2.17.*` → `2.26.*` | same minor | 8.2+ |
| `2.0.*` → `2.16.*` | same minor | 8.1+ |
| `1.1.*`   | `1.15.*` | 7.4+                      |

## Installation

```sh
composer require --dev johnatas-x/grumphp-drupal-check
```

Use the extension release matching your GrumPHP version, e.g. `composer require --dev johnatas-x/grumphp-drupal-check:~2.27.0` for GrumPHP 2.27.

## Usage

Register the extension and configure the task in your `grumphp.yml`:

```yaml
grumphp:
  extensions:
    - GrumphpDrupalCheck\ExtensionLoader
  tasks:
    drupal_check:
      memory_limit: ~
      deprecations: true
      analysis: false
      style: false
      php8: false
      exclude_dir: []
```

| Option         | Type    | Default | Description                                                                              |
|----------------|---------|---------|------------------------------------------------------------------------------------------|
| `drupal_root`  | string  | `''`    | Path to the Drupal root, when drupal-check can't find it (deprecated by phpstan-drupal: the root is discovered automatically). |
| `memory_limit` | string  | `''`    | Memory limit for the process (e.g. `-1`).                                                |
| `deprecations` | boolean | `true`  | Check for deprecations.                                                                  |
| `analysis`     | boolean | `false` | Check code analysis.                                                                     |
| `style`        | boolean | `false` | Check code style.                                                                        |
| `php8`         | boolean | `false` | Set PHPStan `phpVersion` to 8.1 (Drupal 10 requirement).                                 |
| `exclude_dir`  | array   | `[]`    | Directories to exclude (wildcards work).                                                 |


The task checks the changed `php`, `inc`, `module`, `install`, `profile` and `theme` files.

## Maintenance

- Dependencies are updated by [Renovate](renovate.json) and automerged when CI passes.
- CI installs the extension in a temporary project on each supported PHP version and checks that the task passes on
  clean code and fails on bad code (`tests/smoke.sh`).
- When Renovate bumps GrumPHP to a new minor version `x.y`, tag `x.y.0` once merged.

## License

MIT, see [LICENSE](LICENSE). Originally forked from [Metadrop/grumphp-drupal-check](https://github.com/Metadrop/grumphp-drupal-check); the code has since been rewritten.
