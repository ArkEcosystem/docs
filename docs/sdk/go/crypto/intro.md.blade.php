---
title: Getting Started
---

# Crypto

## Install Package with `go get`

Add the package to your project with `go get`. The package requires Go 1.26 or newer.

```bash
go get github.com/arkEcosystem/go-crypto/v3@v3.0.0
```

Then import the `crypto` package:

```go
import "github.com/arkEcosystem/go-crypto/v3/crypto"
```

<x-alert type="info">
Go module paths are case-sensitive. Use `github.com/arkEcosystem/go-crypto/v3` exactly as written, which matches the `module` line in the `go.mod` file of the package.
</x-alert>

## Upgrading from 1.x

Version 3.0.0 is the first release published as a Go module, so the import path changed. Update the import path everywhere in your code:

| 1.x | 3.x |
| :--- | :--- |
| `github.com/ArkEcosystem/go-crypto/crypto` | `github.com/arkEcosystem/go-crypto/v3/crypto` |

```go
// 1.x
import "github.com/ArkEcosystem/go-crypto/crypto"

// 3.x
import "github.com/arkEcosystem/go-crypto/v3/crypto"
```

Version 3.0.0 also contains the following breaking changes:

- The HTLC Lock, Claim and Refund transaction types were removed, including `BuildHtlcLock()`, `BuildHtlcClaim()`, `BuildHtlcRefund()`, the `HtlcLockAsset`, `HtlcLockExpirationAsset`, `HtlcClaimAsset` and `HtlcRefundAsset` types, and the HTLC fields of `TRANSACTION_TYPES`, `TRANSACTION_FEES` and `TransactionAsset`. The assets of serialized HTLC transactions are no longer deserialized.
- `PrivateKey` and `PublicKey` now embed `*secp256k1.PrivateKey` and `*secp256k1.PublicKey` from [github.com/decred/dcrd/dcrec/secp256k1/v4](https://pkg.go.dev/github.com/decred/dcrd/dcrec/secp256k1/v4) instead of the `btcec` types. If you use the embedded keys or their methods directly, update your code to the `secp256k1` types:

| 1.x | 3.x |
| :--- | :--- |
| `*btcec.PrivateKey` | `*secp256k1.PrivateKey` |
| `*btcec.PublicKey` | `*secp256k1.PublicKey` |

- ECDSA signatures must be strictly DER encoded. `PublicKey.VerifyECDSA()`, and every method that verifies ECDSA signatures through it, now rejects signatures that are not.

Version 3.0.0 also replaces the `github.com/hbakhtiyor/schnorr` dependency with an internal implementation of the same Schnorr signature scheme, so signatures are unchanged, and uses `github.com/btcsuite/btcd/btcutil/base58` instead of the archived `github.com/btcsuite/btcutil`.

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
