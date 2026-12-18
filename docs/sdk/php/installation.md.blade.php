---
title: Installation
---

# Installation

The PHP SDKs run on **PHP 8.3 or newer**. PHP can be downloaded [here](https://www.php.net/downloads.php).

| Package | Minimum version | Requirements |
| :--- | :--- | :--- |
| Crypto (`arkecosystem/crypto` 3.x) | PHP 8.3 | The `gmp` extension |
| Client (`arkecosystem/client` 3.x) | PHP 8.3 | Guzzle 7.10 or 8 and `illuminate/support` 12 or 13, installed by Composer |

For further information on how to install PHP on your operating system:

- [Windows guide](https://www.php.net/manual/en/install.windows.php)
- [Unix guide](https://www.php.net/manual/en/install.unix.php)
- [macOS guide](https://www.php.net/manual/en/install.macosx.php)

Alternatively you can use full solutions like [WampServer](https://www.wampserver.com/) for Windows, [LAMP](https://doc.ubuntu-fr.org/lamp) for Unix or [MAMP](https://www.mamp.info/en/) for macOS.

Once PHP is installed, add the SDKs to your project with [Composer](https://getcomposer.org/) as described in the [Crypto](/docs/sdk/php/crypto/intro) and [Client](/docs/sdk/php/client/intro) getting started guides.
