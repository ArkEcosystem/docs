---
title: Getting Started
---

# Crypto

## Install Composer

> Composer is a tool for dependency management in PHP. It allows you to declare the libraries your project depends on and it will manage (install/update) them for you.

To install Composer on your system, follow [this guide](https://getcomposer.org/doc/00-intro.md#installation-linux-unix-macos) for Unix and macOS and [this guide](https://getcomposer.org/doc/00-intro.md#installation-windows) for Windows.

## Install Package with Composer

The package is published on [Packagist](https://packagist.org/packages/arkecosystem/crypto) and requires PHP 8.3 or newer with the `gmp` extension.

```bash
composer require arkecosystem/crypto:^3.0
```

<x-alert type="info">
The crypto package no longer depends on a Bitcoin library. Elliptic curve operations use `simplito/elliptic-php` and Base58 encoding uses the `gmp` extension, so make sure `gmp` is enabled in your PHP installation.
</x-alert>

## Upgrading from 2.x

Version 3.0.0 contains the following breaking changes:

- The HTLC Lock, Claim and Refund transaction types were removed, including `HtlcLockBuilder`, `HtlcClaimBuilder`, `HtlcRefundBuilder`, the `HtlcLock`, `HtlcClaim` and `HtlcRefund` transaction types and the `HTLC_LOCK`, `HTLC_CLAIM` and `HTLC_REFUND` constants of `Types` and `Fees`. Serialized HTLC transactions can no longer be deserialized.

Version 3.0.0 also lowers the minimum PHP version from 8.5 to 8.3.

### Upgrading from 1.x

If you are upgrading from 1.x, versions 2.0.0 and 2.1.0 also contain the following changes:

- The BitWasp Bitcoin dependency (`bitwasp/bitcoin`, or `protonlabs/bitcoin` since 1.9.0) was dropped. `PrivateKey` and `PublicKey` methods now return `ArkEcosystem\Crypto\Identities\PrivateKey` and `ArkEcosystem\Crypto\Identities\PublicKey` instances instead of BitWasp `EcPrivateKey` and `EcPublicKey` instances. Both classes provide `getHex()`, `getBinary()` and `getBuffer()`, and `PrivateKey` also provides `getPublicKey()`, `sign()` and `toWif()`.
- `Address::fromPrivateKey()` now expects an `ArkEcosystem\Crypto\Identities\PrivateKey` instance.
- `Serializer::serialize()`, `Serializer::getBytes()` and `Transaction::getBytes()` now return an `ArkEcosystem\Crypto\Binary\Bytes` instance instead of a BitWasp `Buffer`. Use `getHex()` or `getBinary()` to read the result.
- The networks no longer extend the BitWasp `Network` class. `AbstractNetwork` provides the version byte getters itself, such as `getAddressByte()` and `getPrivByte()`.
- The `gmp` extension is now required.
- Schnorr signatures can now be verified. `Transaction::verify()`, `Transaction::secondVerify()` and `Message::verify()` accept both Schnorr and ECDSA signatures, and `PublicKey` provides `verifySchnorr()` and `verifySchnorrOrECDSA()`.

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
