---
title: Installation
---

# Installation

The Java SDKs run on **Java 8 or newer**. We recommend installing an OpenJDK distribution such as [Eclipse Temurin](https://adoptium.net/), which provides installers for Windows, Linux and macOS.

| Use case | Minimum Java version |
| :--- | :--- |
| Using the Crypto and Client SDKs in your project | Java 8 |
| Deriving BLS public keys with `BlsPublicKey.fromPassphrase()` | Java 11 |
| Building the SDKs from source or running their tests | JDK 17 |

Once Java is installed, add the SDKs to your project through Gradle or Maven as described in the [Crypto](/docs/sdk/java/crypto/intro) and [Client](/docs/sdk/java/client/intro) getting started guides.
