---
title: Getting Started
---

# Crypto

## Install Package via Gradle or Maven

Follow the instructions for **Gradle** or **Maven** to add the package to your project. The package is published on [Maven Central](https://central.sonatype.com/artifact/org.arkecosystem/crypto) and requires Java 8 or newer.

### Gradle

Add this to your **build.gradle** file:

```java
implementation 'org.arkecosystem:crypto:3.0.0'
```

Execute the following command:

```bash
gradle build
```

### Maven

Add this to your **pom.xml** file:

```markup
<dependency>
   <groupId>org.arkecosystem</groupId>
   <artifactId>crypto</artifactId>
   <version>3.0.0</version>
</dependency>
```

Execute the following command:

```bash
mvn install
```

<x-alert type="info">
The crypto package exposes bitcoinj 0.17.1 as part of its API, as `PrivateKey.fromPassphrase()` returns a bitcoinj `ECKey`. If your project depends on another bitcoinj version, align it to 0.17.1 to avoid version conflicts.
</x-alert>

### BLS Public Keys (Optional)

Deriving a BLS public key from a passphrase with `BlsPublicKey.fromPassphrase()` requires Java 11 or newer and the `foundation.icon:blst-java` package. It is not included by default, so add it to your project when you need it:

```java
implementation 'foundation.icon:blst-java:0.3.2'
```

```markup
<dependency>
   <groupId>foundation.icon</groupId>
   <artifactId>blst-java</artifactId>
   <version>0.3.2</version>
</dependency>
```

Registering a BLS public key that you already have, with `BlsPublicKeyRegistrationBuilder.newBlsPublicKey()`, does not need this package.

## Upgrading from 2.x

Version 3.0.0 contains the following breaking changes:

- bitcoinj was upgraded from 0.15.8 to 0.17.1, which moved some of its classes. `PrivateKey.fromPassphrase()`, `PrivateKey.fromHex()` and the `Signer` and `Verifier` interfaces now use `org.bitcoinj.crypto.ECKey` instead of `org.bitcoinj.core.ECKey`. Update your imports:

| 2.x | 3.x |
| :--- | :--- |
| `org.bitcoinj.core.ECKey` | `org.bitcoinj.crypto.ECKey` |
| `org.bitcoinj.core.Sha256Hash` | `org.bitcoinj.base.Sha256Hash` |
| `org.bitcoinj.core.SignatureDecodeException` | `org.bitcoinj.crypto.SignatureDecodeException` |
| `org.bitcoinj.core.Base58` | `org.bitcoinj.base.Base58` |

- The HTLC Lock, Claim and Refund transaction types were removed, including `HtlcLockBuilder`, `HtlcClaimBuilder`, `HtlcRefundBuilder`, their assets and `HtlcLockExpirationType`. Serialized HTLC transactions can no longer be deserialized.
- The utility classes `Address`, `PublicKey`, `PrivateKey`, `WIF`, `Base58`, `Hex`, `Network`, `Schnorr` and `Slot` are now `final` and can no longer be instantiated. Their static methods are unchanged.

Version 3.0.0 also adds the BLS Public Key Registration transaction type and fixes deserializing vendor fields: vendor fields of 128 to 255 bytes are now read correctly and vendor fields are always decoded as UTF-8.

## Development

1. Fork the [package](https://github.com/ArkEcosystem/java-crypto).
2. Clone the forked repository.

```bash
git clone https://github.com/<githubusername>/java-crypto
```

<!-- markdownlint-disable MD029 -->
3. Next, move into the freshly cloned directory.
<!-- markdownlint-enable MD029 -->

```bash
cd java-crypto
```

<!-- markdownlint-disable MD029 -->
4. Run the tests with the included Gradle wrapper to see if everything is running as it should. Building from source requires JDK 17 or newer.
<!-- markdownlint-enable MD029 -->

```bash
./gradlew test
```
