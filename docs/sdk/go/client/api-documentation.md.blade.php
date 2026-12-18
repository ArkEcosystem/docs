---
title: API Documentation
---

# API Documentation

All examples import the package as `ark`:

```go
import ark "github.com/arkEcosystem/go-client/v3/client"
```

Every service method takes a `context.Context` and returns the decoded response, the raw `*http.Response` and an `error`. When the request or decoding the response fails, the decoded response is `nil`.

## Pagination

Methods that return a list take a `*Pagination` with the page to request and the number of results per page:

```go
type Pagination struct {
    Page  int `url:"page"`
    Limit int `url:"limit"`
}
```

A `Page` of `0` is sent as page `1`. Both fields are always sent as query parameters, so set `Limit` to the number of results you want.

<x-alert type="info">
Always pass a `*Pagination` to these methods, such as `&ark.Pagination{Limit: 100}`. Passing `nil` is not supported.
</x-alert>

Responses that contain a list also contain a `Meta` field with the `Count`, `PageCount` and `TotalCount` of the results, and the `Self`, `First`, `Last`, `Next` and `Previous` page urls.

## client

### `NewClient()`

```go
func NewClient(httpClient *http.Client) *Client
```

Create a new client. The client sends its requests to `https://dwallets.ark.io/api/` by default, set its `BaseURL` field to use another node.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*http.Client | httpClient | No | HTTP client used to send requests, defaults to `http.DefaultClient` when `nil` |

#### Return Value

`*Client`

### `Client`

```go
type Client struct {
    BaseURL *url.URL

    Blocks       *BlocksService
    Delegates    *DelegatesService
    Locks        *LocksService
    Node         *NodeService
    Peers        *PeersService
    Rounds       *RoundsService
    Transactions *TransactionsService
    Votes        *VotesService
    Wallets      *WalletsService
}
```

The API url of the node is set through `BaseURL`, which must end with a trailing slash, such as `http://127.0.0.1:4003/api/`. Requests fail with an error otherwise. Each API resource is available as a service on the client.

### `SendRequest()`

```go
func (c *Client) SendRequest(ctx context.Context, method string, urlStr string, queryString interface{}, body interface{}, model interface{}) (*http.Response, error)
```

Send a request to the node and decode the JSON response into `model`. The service methods use this method, so you only need it for endpoints that the client does not implement. Errors from the HTTP client, including `*url.Error` values, are returned as they are. When the context is done, its error is returned instead.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | method | Yes | HTTP method, such as `GET` or `POST` |
| string | urlStr | Yes | Endpoint, relative to `BaseURL`, such as `blocks` |
| interface{} | queryString | No | Query parameters, encoded with their `url` struct tags |
| interface{} | body | No | Request body, encoded as JSON for `POST` requests |
| interface{} | model | Yes | Pointer to decode the JSON response into, or an `io.Writer` to copy the response body to |

#### Return Value

`(*http.Response, error)`

## client.Blocks

Access the blocks service through `Client.Blocks`.

### `List()`

```go
func (s *BlocksService) List(ctx context.Context, query *Pagination) (*Blocks, *http.Response, error)
```

Get all blocks.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Blocks, *http.Response, error)`

### `Get()`

```go
func (s *BlocksService) Get(ctx context.Context, id int64) (*GetBlock, *http.Response, error)
```

Get a block by the given height.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| int64 | id | Yes | Block height |

#### Return Value

`(*GetBlock, *http.Response, error)`

### `First()`

```go
func (s *BlocksService) First(ctx context.Context) (*GetBlock, *http.Response, error)
```

Get the first block of the blockchain.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |

#### Return Value

`(*GetBlock, *http.Response, error)`

### `Last()`

```go
func (s *BlocksService) Last(ctx context.Context) (*GetBlock, *http.Response, error)
```

Get the last block of the blockchain.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |

#### Return Value

`(*GetBlock, *http.Response, error)`

### `Transactions()`

```go
func (s *BlocksService) Transactions(ctx context.Context, id int64, query *Pagination) (*GetBlockTransactions, *http.Response, error)
```

Get all transactions of the given block.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| int64 | id | Yes | Block height |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*GetBlockTransactions, *http.Response, error)`

## client.Delegates

Access the delegates service through `Client.Delegates`.

### `List()`

```go
func (s *DelegatesService) List(ctx context.Context, query *Pagination) (*Delegates, *http.Response, error)
```

Get all delegates.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Delegates, *http.Response, error)`

### `Get()`

```go
func (s *DelegatesService) Get(ctx context.Context, id string) (*GetDelegate, *http.Response, error)
```

Get a delegate by the given identifier.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Delegate username, address or public key |

#### Return Value

`(*GetDelegate, *http.Response, error)`

### `Blocks()`

```go
func (s *DelegatesService) Blocks(ctx context.Context, id string, query *Pagination) (*GetDelegateBlocks, *http.Response, error)
```

Get all blocks forged by the given delegate.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Delegate username, address or public key |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*GetDelegateBlocks, *http.Response, error)`

### `Voters()`

```go
func (s *DelegatesService) Voters(ctx context.Context, id string, query *Pagination) (*GetDelegateVoters, *http.Response, error)
```

Get all voters of the given delegate.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Delegate username, address or public key |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*GetDelegateVoters, *http.Response, error)`

## client.Locks

Access the locks service through `Client.Locks`.

### `List()`

```go
func (s *LocksService) List(ctx context.Context, query *Pagination) (*Locks, *http.Response, error)
```

Get all locks.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Locks, *http.Response, error)`

### `Get()`

```go
func (s *LocksService) Get(ctx context.Context, id string) (*GetLock, *http.Response, error)
```

Get a lock by the given id.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Lock ID |

#### Return Value

`(*GetLock, *http.Response, error)`

### `Unlocked()`

```go
func (s *LocksService) Unlocked(ctx context.Context, query *Pagination, body *LocksUnlockedRequest) (*Transactions, *http.Response, error)
```

Get the transactions that unlocked the given locks.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |
| \*LocksUnlockedRequest | body | Yes | Lock IDs, set through its `Ids` field |

#### Return Value

`(*Transactions, *http.Response, error)`

## client.Node

Access the node service through `Client.Node`.

### `Status()`

```go
func (s *NodeService) Status(ctx context.Context) (*GetNodeStatus, *http.Response, error)
```

Get the node status.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |

#### Return Value

`(*GetNodeStatus, *http.Response, error)`

### `Syncing()`

```go
func (s *NodeService) Syncing(ctx context.Context) (*GetNodeSyncing, *http.Response, error)
```

Get the node syncing status.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |

#### Return Value

`(*GetNodeSyncing, *http.Response, error)`

### `Configuration()`

```go
func (s *NodeService) Configuration(ctx context.Context) (*GetNodeConfiguration, *http.Response, error)
```

Get the node configuration.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |

#### Return Value

`(*GetNodeConfiguration, *http.Response, error)`

### `Fees()`

```go
func (s *NodeService) Fees(ctx context.Context, days int) (*GetNodeFees, *http.Response, error)
```

Get the fee statistics of the node for the given number of days.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| int | days | Yes | Number of days to include in the statistics |

#### Return Value

`(*GetNodeFees, *http.Response, error)`

## client.Peers

Access the peers service through `Client.Peers`.

### `List()`

```go
func (s *PeersService) List(ctx context.Context, query *Pagination) (*Peers, *http.Response, error)
```

Get all peers.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Peers, *http.Response, error)`

### `Get()`

```go
func (s *PeersService) Get(ctx context.Context, ip string) (*GetPeer, *http.Response, error)
```

Get a peer by the given IP address.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | ip | Yes | IP address |

#### Return Value

`(*GetPeer, *http.Response, error)`

## client.Rounds

Access the rounds service through `Client.Rounds`.

### `Delegates()`

```go
func (s *RoundsService) Delegates(ctx context.Context, id int64) (*GetDelegates, *http.Response, error)
```

Get the delegates of the given round.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| int64 | id | Yes | Round number |

#### Return Value

`(*GetDelegates, *http.Response, error)`

## client.Transactions

Access the transactions service through `Client.Transactions`.

### `List()`

```go
func (s *TransactionsService) List(ctx context.Context, query *Pagination) (*Transactions, *http.Response, error)
```

Get all transactions.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Transactions, *http.Response, error)`

### `Create()`

```go
func (s *TransactionsService) Create(ctx context.Context, body *CreateTransactionRequest) (*GetCreateTransaction, *http.Response, error)
```

Broadcast the given transactions. The ids of the accepted, excess and invalid transactions are available on the `Data` field of the response.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*CreateTransactionRequest | body | Yes | Transactions to broadcast, set through its `Transactions` field |

#### Return Value

`(*GetCreateTransaction, *http.Response, error)`

### `Get()`

```go
func (s *TransactionsService) Get(ctx context.Context, id string) (*GetTransaction, *http.Response, error)
```

Get a transaction by the given id.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Transaction ID |

#### Return Value

`(*GetTransaction, *http.Response, error)`

### `ListUnconfirmed()`

```go
func (s *TransactionsService) ListUnconfirmed(ctx context.Context, query *Pagination) (*Transactions, *http.Response, error)
```

Get all unconfirmed transactions.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Transactions, *http.Response, error)`

### `GetUnconfirmed()`

```go
func (s *TransactionsService) GetUnconfirmed(ctx context.Context, id string) (*GetTransaction, *http.Response, error)
```

Get an unconfirmed transaction by the given id.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Transaction ID |

#### Return Value

`(*GetTransaction, *http.Response, error)`

### `Types()`

```go
func (s *TransactionsService) Types(ctx context.Context) (*TransactionTypes, *http.Response, error)
```

Get the transaction types, grouped by type group.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |

#### Return Value

`(*TransactionTypes, *http.Response, error)`

### `Fees()`

```go
func (s *TransactionsService) Fees(ctx context.Context) (*TransactionFees, *http.Response, error)
```

Get the static transaction fees.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |

#### Return Value

`(*TransactionFees, *http.Response, error)`

## client.Votes

Access the votes service through `Client.Votes`.

### `List()`

```go
func (s *VotesService) List(ctx context.Context, query *Pagination) (*Transactions, *http.Response, error)
```

Get all votes.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Transactions, *http.Response, error)`

### `Get()`

```go
func (s *VotesService) Get(ctx context.Context, id string) (*GetTransaction, *http.Response, error)
```

Get a vote by the given transaction id.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Vote transaction ID |

#### Return Value

`(*GetTransaction, *http.Response, error)`

## client.Wallets

Access the wallets service through `Client.Wallets`.

### `List()`

```go
func (s *WalletsService) List(ctx context.Context, query *Pagination) (*Wallets, *http.Response, error)
```

Get all wallets.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Wallets, *http.Response, error)`

### `Top()`

```go
func (s *WalletsService) Top(ctx context.Context, query *Pagination) (*Wallets, *http.Response, error)
```

Get all wallets sorted by balance in descending order.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Wallets, *http.Response, error)`

### `Get()`

```go
func (s *WalletsService) Get(ctx context.Context, id string) (*GetWallet, *http.Response, error)
```

Get a wallet by the given identifier.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Wallet address, public key or username |

#### Return Value

`(*GetWallet, *http.Response, error)`

### `Locks()`

```go
func (s *WalletsService) Locks(ctx context.Context, id string, query *Pagination) (*Locks, *http.Response, error)
```

Get all locks of the given wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Wallet address, public key or username |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Locks, *http.Response, error)`

### `Transactions()`

```go
func (s *WalletsService) Transactions(ctx context.Context, id string, query *Pagination) (*Transactions, *http.Response, error)
```

Get all transactions of the given wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Wallet address, public key or username |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Transactions, *http.Response, error)`

### `SentTransactions()`

```go
func (s *WalletsService) SentTransactions(ctx context.Context, id string, query *Pagination) (*Transactions, *http.Response, error)
```

Get all transactions sent by the given wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Wallet address, public key or username |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Transactions, *http.Response, error)`

### `ReceivedTransactions()`

```go
func (s *WalletsService) ReceivedTransactions(ctx context.Context, id string, query *Pagination) (*Transactions, *http.Response, error)
```

Get all transactions received by the given wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Wallet address, public key or username |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Transactions, *http.Response, error)`

### `Votes()`

```go
func (s *WalletsService) Votes(ctx context.Context, id string, query *Pagination) (*Transactions, *http.Response, error)
```

Get all votes of the given wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| context.Context | ctx | Yes | Context |
| string | id | Yes | Wallet address, public key or username |
| \*Pagination | query | Yes | Pagination, see [Pagination](#pagination) |

#### Return Value

`(*Transactions, *http.Response, error)`
