---
title: Getting Started
---

# Client

## Install Package via Gradle or Maven

Follow the instructions for **Gradle** or **Maven** to add the package to your project. The package is published on [Maven Central](https://central.sonatype.com/artifact/org.arkecosystem/client) and requires Java 8 or newer.

### Gradle

Add this to your **build.gradle** file:

```java
implementation 'org.arkecosystem:client:3.0.0'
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
   <artifactId>client</artifactId>
   <version>3.0.0</version>
</dependency>
```

Execute the following command:

```bash
mvn install
```

<x-alert type="info">
The client uses OkHttp 5 (`com.squareup.okhttp3:okhttp-jvm`) and Gson 2.15. If your project depends on an older OkHttp 4.x, align it to 5.x to avoid version conflicts.
</x-alert>

## Upgrading from 2.x

Version 3.0.0 changes how request parameters behave. Parameters set with `param()` now only apply to the **next** request on that resource and are cleared afterwards. Before, they were kept and sent with every following request.

```java
// 2.x: the limit was kept for both requests
// 3.x: the limit only applies to the first request
connection.api().wallets.param("limit", 100).all();
connection.api().wallets.all();
```

If you relied on parameters being kept, set them again before each request. Any request on the resource clears pending parameters, including requests that do not use them, such as `show()`.

Resources are not thread-safe: pending parameters are stored on the resource instance, so do not share a `Connection` between threads that set parameters at the same time.

## Development

1. Fork the [package](https://github.com/ArkEcosystem/java-client).
2. Clone the forked repository.

```bash
git clone https://github.com/<githubusername>/java-client
```

<!-- markdownlint-disable MD029 -->
3. Next, move into the freshly cloned directory.
<!-- markdownlint-enable MD029 -->

```bash
cd java-client
```

<!-- markdownlint-disable MD029 -->
4. Run the tests with the included Gradle wrapper to see if everything is running as it should. Building from source requires JDK 17 or newer.
<!-- markdownlint-enable MD029 -->

```bash
./gradlew test
```
