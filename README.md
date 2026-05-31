# Keenly Application Skeleton

`keenlysoft/app` is the Composer application skeleton for the [Keenly lightweight PHP framework](https://github.com/keenlysoft/keenly). It creates a small web application with example controllers, views, configuration templates, and the `keenly` command-line helper.

## Features

- Composer-based project creation
- Default `index` and `admin` application modules
- Generated framework configuration files
- Web front controller for route dispatch
- `keenly` CLI helper for model generation and controller actions
- Minimal defaults intended for extension by application developers

## Requirements

- PHP 7.1 through PHP 7.4
- Composer 2
- A web server such as Nginx, Apache, or IIS
- PHP extensions required by the enabled Keenly features

PHP 7.4 is the recommended runtime for the current stable line. PHP 8.x support remains experimental until `keenlysoft/keenly` and `keenlysoft/database` complete a coordinated compatibility pass.

## Installation

Create a new project with Composer:

```bash
composer create-project keenlysoft/app keenly
cd keenly
```

Composer uses Packagist by default. Older releases referenced a regional Composer mirror; that mirror is no longer required.

## Quick Start

Start the PHP development server from the generated project:

```bash
php -S 127.0.0.1:8080 -t web
```

Open `http://127.0.0.1:8080` in a browser. For production, configure your web server document root to point to `web/`.

Example Nginx routing:

```nginx
server {
    listen 80;
    server_name example.test;
    root /path/to/keenly/web;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ [^/]\.php(/|$) {
        try_files $uri =404;
        fastcgi_pass unix:/path/to/php-fpm.sock;
        fastcgi_index index.php;
        include fastcgi.conf;
    }
}
```

Replace the document root and `fastcgi_pass` value with paths for your environment.

## CLI Usage

Generate models from the application root:

```bash
php keenly model
php keenly model user
php keenly model -f user
```

Run a controller action:

```bash
php keenly cli admin@index@index argument1 argument2
```

The CLI route format is `project@controller@method`, followed by optional arguments.

## Project Structure

| Path | Purpose |
| --- | --- |
| `admin/` | Example admin module |
| `index/` | Default web module |
| `models/` | Application models and one-time installation hook |
| `config/` | Generated application configuration |
| `web/` | Generated public document root and front controller |
| `keenly` | Generated CLI entry point |

## Configuration

Configuration files are generated under `config/` during `composer create-project`. Review them before deployment. Do not commit production credentials. Use environment-specific configuration for database and Redis secrets.

## Documentation

- [Framework documentation](https://github.com/keenlysoft/keenly)
- [Routing guide](https://github.com/keenlysoft/keenly/blob/master/doc/routes.md)
- [View guide](https://github.com/keenlysoft/keenly/blob/master/VIEW.md)
- [Database package](https://github.com/keenlysoft/database)

## Roadmap

- Validate the application skeleton against the Keenly PHP 8.x compatibility work
- Add a full generated-project smoke test
- Review environment-based configuration examples
- Refresh the default landing page and server configuration examples

## Contributing

Contributions are welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md), follow the [Code of Conduct](CODE_OF_CONDUCT.md), and report security issues according to [SECURITY.md](SECURITY.md).

## License

The Keenly application skeleton is released under the [Apache License 2.0](LICENSE).
