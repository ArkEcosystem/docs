---
title: Getting Started
---

## Java installation

The crypto package requires **Java 8 or newer**. Deriving BLS public keys from a passphrase requires Java 11 or newer. We recommend installing an OpenJDK distribution such as [Eclipse Temurin](https://adoptium.net/), which provides installers for Windows, Linux and macOS.

## Gradle

> Gradle is an open-source build automation tool that is designed to be flexible enough to build almost any type of software.

### Install Gradle

To install Gradle on your operating system, follow [this guide](https://gradle.org/install/).

[More detailed guide on Gradle](https://docs.gradle.org/current/userguide/getting_started.html).

Once installed, add the following dependency to the `build.gradle` file of your project:

```java
implementation 'org.arkecosystem:crypto:3.0.0'
```

## Maven

> Maven is a build automation tool used primarily for Java projects.

### Install Maven

To install Maven on your operating system, follow [this guide](https://maven.apache.org/install.html).

[More detailed guide on Maven](https://maven.apache.org/guides/getting-started/maven-in-five-minutes.html).

Once installed, you can edit the `pom.xml` file of the project and add the following values:

```xml
<dependency>
   <groupId>org.arkecosystem</groupId>
   <artifactId>crypto</artifactId>
   <version>3.0.0</version>
</dependency>
```

## Development

1. Fork the [package](https://github.com/ArkEcosystem/java-crypto).

2. Clone your forked repository.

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
