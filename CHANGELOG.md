# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 2024-01-22

### Added
- Initial release of API Response Formatter package
- Support for multiple response formats: custom, JSend, and JSON:API
- Automatic Laravel Resource detection and formatting
- Configurable response messages
- Automatic pagination metadata extraction
- Default status codes with per-call overrides
- Static facade (`ApiResponse`) for easy access
- Controller trait (`ApiResponseTrait`) for convenient usage
- Custom exception class (`ApiException`) for formatted error responses
- Comprehensive configuration via config file and environment variables
- Support for Laravel 8, 9, 10, and 11

[Unreleased]: https://github.com/greelogix/api-response-formatter/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/greelogix/api-response-formatter/releases/tag/v1.0.0

