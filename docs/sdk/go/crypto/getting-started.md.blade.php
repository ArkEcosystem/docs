---
title: Getting Started
---

## Go installation

The crypto package requires **Go 1.26 or newer**. Go can be downloaded [here](https://go.dev/dl/), and [this guide](https://go.dev/doc/install) explains how to install it on Windows, Linux and macOS.

### Go Get

> `go get` resolves the given module version, adds it to the `go.mod` file of your project and downloads it along with its dependencies.

### Install package with `go get`

```bash
go get github.com/arkEcosystem/go-crypto/v3@v3.0.0
```

Then import the package as `github.com/arkEcosystem/go-crypto/v3/crypto`.

## Development

1. Fork the [package](https://github.com/ArkEcosystem/go-crypto).
2. Clone the forked repository.

```bash
git clone https://github.com/<githubusername>/go-crypto
```

<!-- markdownlint-disable MD029 -->
3. Next, move into the freshly cloned directory.
<!-- markdownlint-enable MD029 -->

```bash
cd go-crypto
```

<!-- markdownlint-disable MD029 -->
4. Run the tests to see if everything is running as it should. Go downloads the dependencies automatically. Building from source requires Go 1.26 or newer.
<!-- markdownlint-enable MD029 -->

```bash
go test ./...
```
