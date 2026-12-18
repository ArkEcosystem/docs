---
title: Getting Started
---

## PHP installation

The crypto package requires **PHP 8.3 or newer** with the [`gmp` extension](https://www.php.net/manual/en/book.gmp.php). PHP can be downloaded [here](https://www.php.net/downloads.php).

For further information on how to install PHP on your operating system:

[Windows guide](https://www.php.net/manual/en/install.windows.php)

[Unix guide](https://www.php.net/manual/en/install.unix.php)

[macOS guide](https://www.php.net/manual/en/install.macosx.php)

Alternatively you can use full solutions like [WampServer](https://www.wampserver.com/) for Windows, [LAMP](https://doc.ubuntu-fr.org/lamp) for Unix or [MAMP](https://www.mamp.info/en/) for macOS.

## Composer

> Composer is a tool for dependency management in PHP. It allows you to declare the libraries your project depends on and it will manage (install/update) them for you.

### Install Composer

To install Composer on your system, follow [this guide](https://getcomposer.org/doc/00-intro.md#installation-linux-unix-macos) for Unix and macOS and [this guide](https://getcomposer.org/doc/00-intro.md#installation-windows) for Windows.

## Install Package with Composer

```bash
composer require arkecosystem/crypto:^3.0
```

## Development

1. Fork the [package](https://github.com/ArkEcosystem/php-crypto).
2. Clone the forked repository.

```bash
git clone https://github.com/<githubusername>/php-crypto
```

<!-- markdownlint-disable MD029 -->
3. Next, move into the freshly cloned directory.
<!-- markdownlint-enable MD029 -->

```bash
cd php-crypto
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
