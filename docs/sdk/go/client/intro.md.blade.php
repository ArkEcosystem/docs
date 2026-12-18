---
title: Getting Started
---

# Client

## Install Package with `go get`

Add the package to your project with `go get`. The package requires Go 1.26 or newer.

```bash
go get github.com/arkEcosystem/go-client/v3@v3.0.0
```

Then import the `client` package:

```go
import "github.com/arkEcosystem/go-client/v3/client"
```

<x-alert type="info">
Go module paths are case-sensitive. Use `github.com/arkEcosystem/go-client/v3` exactly as written, which matches the `module` line in the `go.mod` file of the package.
</x-alert>

## Upgrading from 2.x

Version 3.0.0 is the first release published as a Go module, so the import path changed. Update the import path everywhere in your code:

| 2.x | 3.x |
| :--- | :--- |
| `github.com/ArkEcosystem/go-client/client` | `github.com/arkEcosystem/go-client/v3/client` |

```go
// 2.x
import ark "github.com/ArkEcosystem/go-client/client"

// 3.x
import ark "github.com/arkEcosystem/go-client/v3/client"
```

Version 3.0.0 also contains the following breaking changes:

- `TransactionsService.Create()` now returns `*GetCreateTransaction` instead of `*CreateTransaction`. The accepted, excess and invalid transaction ids are available on its `Data` field, for example `response.Data.Accept`.
- `SendRequest()` now returns `*url.Error` values as they are, instead of re-parsing their URL.

Version 3.0.0 also fixes `FromTo`, which now serializes its `To` field as `to` instead of `from`.

If you are upgrading from 1.x, note that version 2.0.0 already removed the endpoints that are no longer available on the API: the `Search()` methods of the blocks, locks, transactions and wallets services, and the bridgechains and businesses services. Version 2.0.0 also added `Blocks.First()` and `Blocks.Last()`.

## Development

1. Fork the [package](https://github.com/ArkEcosystem/go-client).
2. Clone the forked repository.

```bash
git clone https://github.com/<githubusername>/go-client
```

<!-- markdownlint-disable MD029 -->
3. Next, move into the freshly cloned directory.
<!-- markdownlint-enable MD029 -->

```bash
cd go-client
```

<!-- markdownlint-disable MD029 -->
4. Run the tests to see if everything is running as it should. Go downloads the dependencies automatically. Building from source requires Go 1.26 or newer.
<!-- markdownlint-enable MD029 -->

```bash
go test ./...
```
