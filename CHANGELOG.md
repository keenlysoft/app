# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

## [1.7.0] - 2026-06-01

### Added

- Add CI validation across PHP 7.4, 8.1, 8.2, and 8.3.

### Changed

- Declare support for PHP 7.4 through PHP 8.x.
- Align the application skeleton with Keenly `2.5.x` and Keenly Database `1.28.x`.

## [1.6.0] - 2026-06-01

### Added

- Basic CI for Composer validation, dependency auditing, PHP linting, and installer smoke testing
- Open source maintenance documentation and GitHub contribution templates
- Dependabot configuration for Composer and GitHub Actions

### Changed

- Align the application skeleton with Keenly `2.4.x`
- Remove the deprecated Laravel China Composer mirror
- Remove the unused Composer 1 development dependency
- Harden generated CLI and web entry-point paths

### Fixed

- Include default route dispatch in the generated web front controller

## [1.5.4] - 2018-12-31

- Last historical release before the maintenance refresh

[Unreleased]: https://github.com/keenlysoft/app/compare/1.7.0...master
[1.7.0]: https://github.com/keenlysoft/app/compare/1.6.0...1.7.0
[1.6.0]: https://github.com/keenlysoft/app/compare/1.5.4...1.6.0
[1.5.4]: https://github.com/keenlysoft/app/releases/tag/1.5.4
