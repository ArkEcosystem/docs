---
title: Installation
---

# Installation

The Go SDKs require **Go 1.26 or newer**. Go can be downloaded [here](https://go.dev/dl/), and [this guide](https://go.dev/doc/install) explains how to install it on Windows, Linux and macOS.

| Package | Version | Minimum Go version |
| :--- | :--- | :--- |
| `github.com/arkEcosystem/go-crypto/v3` | 3.0.0 | Go 1.26 |
| `github.com/arkEcosystem/go-client/v3` | 3.0.0 | Go 1.26 |

Both packages are Go modules, so your project needs a `go.mod` file. If it does not have one yet, create it with `go mod init`:

```bash
go mod init example.com/my-project
```

Once Go is installed, add the SDKs to your project with `go get` as described in the [Crypto](/docs/sdk/go/crypto/intro) and [Client](/docs/sdk/go/client/intro) getting started guides.
