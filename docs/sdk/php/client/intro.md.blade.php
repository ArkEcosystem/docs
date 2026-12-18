---
title: Getting Started
---

# Client

## Install Composer

> Composer is a tool for dependency management in PHP. It allows you to declare the libraries your project depends on and it will manage (install/update) them for you.

To install Composer on your system, follow [this guide](https://getcomposer.org/doc/00-intro.md#installation-linux-unix-macos) for Unix and macOS and [this guide](https://getcomposer.org/doc/00-intro.md#installation-windows) for Windows.

## Install Package with Composer

The package is published on [Packagist](https://packagist.org/packages/arkecosystem/client) and requires PHP 8.3 or newer.

```bash
composer require arkecosystem/client:^3.0
```

<x-alert type="info">
The client depends on `guzzlehttp/guzzle` (7.10 or 8) and `illuminate/support` (12 or 13). If your project, such as a Laravel application, requires other major versions of these packages, align them first to avoid version conflicts.
</x-alert>

## Upgrading from 2.x

Version 3.0.0 removes the `Entities` resource, as AIP36 entities are no longer supported. `$connection->entities()` and `$connection->api('Entities')` now throw an exception, so remove any calls to them.

Version 3.0.3 raises the minimum requirements. Earlier 3.0.x releases kept the PHP and Guzzle requirements of 2.x and added support for `illuminate/support` 9 to 13.

| Dependency | 2.2.0 | 3.0.3 |
| :--- | :--- | :--- |
| PHP | 7.4 or 8 | 8.3 or newer |
| `guzzlehttp/guzzle` | 6.5 or 7 | 7.10 or 8 |
| `illuminate/support` | 6, 7 or 8 | 12 or 13 |

The resource methods and their signatures are otherwise unchanged.

### Upgrading from 1.x

If you are upgrading from 1.x, version 2.0.0 also contains the following breaking changes:

- The `search()` methods of the `Blocks`, `Locks`, `Transactions` and `Wallets` resources were removed, as the API no longer provides these `POST` search endpoints. Pass the filters as query parameters to `all()` instead.
- The `Bridgechains` and `Businesses` resources were removed.
- Nested query parameters are now sent in dot notation, so `['amount' => ['from' => 1]]` is sent as `amount.from=1`. See [Query Parameters](/docs/sdk/php/client/api-documentation#query-parameters).

## Development

1. Fork the [package](https://github.com/ArkEcosystem/php-client).
2. Clone the forked repository.

```bash
git clone https://github.com/<githubusername>/php-client
```

<!-- markdownlint-disable MD029 -->
3. Next, move into the freshly cloned directory.
<!-- markdownlint-enable MD029 -->

```bash
cd php-client
```

<!-- markdownlint-disable MD029 -->
4. Install the dependencies with Composer.
<!-- markdownlint-enable MD029 -->

```bash
composer install
```

<!-- markdownlint-disable MD029 -->
5. Run the tests with [Pest](https://pestphp.com/) to see if everything is running as it should.
<!-- markdownlint-enable MD029 -->

```bash
./vendor/bin/pest
```
