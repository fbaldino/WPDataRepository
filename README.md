# WPDataRepository

WPDataRepository is a WordPress plugin that provides a simple data repository API so sites can store and distribute structured data.

## Installation

1. Copy this repository into your WordPress plugins directory as `wp-data-repository`.
2. Activate **WP Data Repository** from the WordPress admin plugins page.

## REST API

Routes are registered under:

`/wp-json/wp-data-repository/v1/data`

### `GET /data`

Returns the current stored payload.

### `POST /data`

Stores a new payload.

- Requires a user with `manage_options`.
- Accepts any JSON object/array body.