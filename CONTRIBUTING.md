# Contributing to the Keenly Application Skeleton

Thank you for helping improve the default Keenly project.

## Development Setup

1. Install PHP 7.4 and Composer 2.
2. Run `composer install`.
3. Run `composer validate --strict --no-check-publish`.
4. Run `composer test`.
5. Run `find . -path ./.git -prune -o -path ./vendor -prune -o -name '*.php' -print0 | xargs -0 -n1 php -l`.

## Pull Requests

- Keep changes focused on the application skeleton.
- Preserve compatibility with the supported Keenly stable line.
- Update the README when installation behavior changes.
- Add or update smoke checks for installer changes.
- Do not commit credentials, generated configuration, `vendor/`, or `composer.lock`.

## Reporting Bugs

Use the GitHub issue templates for reproducible bugs and feature requests. Report security issues privately according to [SECURITY.md](SECURITY.md).
