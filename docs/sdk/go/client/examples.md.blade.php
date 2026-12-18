---
title: Examples
---

# Examples

## Initialization

```go
package main

import (
    "context"
    "fmt"
    "log"
    "net/url"

    ark "github.com/arkEcosystem/go-client/v3/client"
)

func main() {
    // OPTIONAL: the client accepts a *http.Client.
    // Defaults to http.DefaultClient
    client := ark.NewClient(nil)

    // OPTIONAL: you can specify the API url of the node of your choice.
    // The url must end with a trailing slash.
    // Defaults to "https://dwallets.ark.io/api/"
    baseURL, _ := url.Parse("http://127.0.0.1:4003/api/")
    client.BaseURL = baseURL

    blocks, _, err := client.Blocks.List(context.Background(), &ark.Pagination{Limit: 10})
    if err != nil {
        log.Fatal(err)
    }

    for _, block := range blocks.Data {
        fmt.Println(block.Height, block.Id)
    }
}
```

Every service method returns the decoded response, the raw `*http.Response` and an `error`. The examples below leave out error handling for brevity.

### Pagination

Methods that return a list take a `*Pagination` with the page to request and the number of results per page. Always pass a `*Pagination`, as passing `nil` is not supported.

```go
query := &ark.Pagination{Page: 2, Limit: 100}
wallets, _, _ := client.Wallets.List(context.Background(), query)

fmt.Println(wallets.Meta.TotalCount)

>>> (*Wallets, *http.Response, error)
```

## Blocks

This service API grants access to the [blocks resource](/docs/api/public-rest-api/endpoints/blocks). A block is a signed set of transactions created by a delegate and permanently committed to the ARK blockchain.

> It is not possible to `POST` a block through the public API. Relay Nodes accept only blocks posted by a delegate at the correct time through the internal API.

### List All Blocks

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Blocks.List(context.Background(), query)

>>> (*Blocks, *http.Response, error)
```

### Retrieve a Block

```go
responseStruct, response, err := client.Blocks.Get(context.Background(), validBlockHeight)

>>> (*GetBlock, *http.Response, error)
```

### Retrieve the First Block

```go
responseStruct, response, err := client.Blocks.First(context.Background())

>>> (*GetBlock, *http.Response, error)
```

### Retrieve the Last Block

```go
responseStruct, response, err := client.Blocks.Last(context.Background())

>>> (*GetBlock, *http.Response, error)
```

### List All Transactions of a Block

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Blocks.Transactions(context.Background(), validBlockHeight, query)

>>> (*GetBlockTransactions, *http.Response, error)
```

## Delegates

The client SDK can be used to query the [delegate resource](/docs/api/public-rest-api/endpoints/delegates).

A delegate is a regular wallet that has broadcast a registration transaction, acquired a sufficient number of votes, and has a Relay Node configured to forge new blocks through a `forger` module. At any time only 51 delegates are active. They are cost-efficient miners running the ARK network.

> Voters are wallets which have broadcast a vote transaction on a delegate. A vote remains active until an un-vote transaction is sent (it does not have to be recast unless a wallet wishes to change from delegate). Voting for a delegate does not give the delegate access to the wallet nor does it lock the coins in it.

### List All Delegates

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Delegates.List(context.Background(), query)

>>> (*Delegates, *http.Response, error)
```

### Retrieve a Delegate

```go
responseStruct, response, err := client.Delegates.Get(context.Background(), "validDelegateId")

>>> (*GetDelegate, *http.Response, error)
```

### List All Blocks of a Delegate

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Delegates.Blocks(context.Background(), "validDelegateId", query)

>>> (*GetDelegateBlocks, *http.Response, error)
```

### List All Voters of a Delegate

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Delegates.Voters(context.Background(), "validDelegateId", query)

>>> (*GetDelegateVoters, *http.Response, error)
```

## Locks

The [locks resource](/docs/api/public-rest-api/endpoints/locks) provides access to the funds that are locked by HTLC Lock transactions.

### List All Locks

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Locks.List(context.Background(), query)

>>> (*Locks, *http.Response, error)
```

### Retrieve a Lock

```go
responseStruct, response, err := client.Locks.Get(context.Background(), "validLockId")

>>> (*GetLock, *http.Response, error)
```

### List All Unlocked Transactions

```go
query := &ark.Pagination{Limit: 1}
body := &ark.LocksUnlockedRequest{Ids: []string{"validLockId"}}
responseStruct, response, err := client.Locks.Unlocked(context.Background(), query, body)

>>> (*Transactions, *http.Response, error)
```

## Node

The ARK network consists of different anonymous nodes (servers), maintaining the public ledger, validating transactions and blocks and providing APIs. The [node resource](/docs/api/public-rest-api/endpoints/node) allows for querying the health and configurations of the node used by the instantiated client.

### Retrieve the Configuration

```go
responseStruct, response, err := client.Node.Configuration(context.Background())

>>> (*GetNodeConfiguration, *http.Response, error)
```

### Retrieve the Status

```go
responseStruct, response, err := client.Node.Status(context.Background())

>>> (*GetNodeStatus, *http.Response, error)
```

### Retrieve the Syncing Status

```go
responseStruct, response, err := client.Node.Syncing(context.Background())

>>> (*GetNodeSyncing, *http.Response, error)
```

### Retrieve the Fee Statistics

```go
// Fee statistics of the last 7 days
responseStruct, response, err := client.Node.Fees(context.Background(), 7)

>>> (*GetNodeFees, *http.Response, error)
```

## Peers

Each node is connected to a set of peers, which are Relay or Delegate Nodes as well. The [peers resource](/docs/api/public-rest-api/endpoints/peers) provides access to all peers connected to our node.

> Peers have made their Public API available for use; however for mission-critical queries and transaction posting you should use a node which is under your control.

### List All Peers

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Peers.List(context.Background(), query)

>>> (*Peers, *http.Response, error)
```

### Retrieve a Peer

```go
responseStruct, response, err := client.Peers.Get(context.Background(), "validIpAddress")

>>> (*GetPeer, *http.Response, error)
```

## Rounds

A round is the period in which every active delegate forges one block.

### List All Delegates of a Round

```go
responseStruct, response, err := client.Rounds.Delegates(context.Background(), validRoundNumber)

>>> (*GetDelegates, *http.Response, error)
```

## Transactions

The heart of any blockchain is formed by its transactions; state-altering payloads signed by a wallet. Most likely you will be querying for transactions most often, using the [transaction resource](/docs/api/public-rest-api/endpoints/transactions).

> A transaction is the only object which may be posted by a non-delegate. It requires a signature from a wallet containing a sufficient amount of ARK.

### Create a Transaction

```go
body := &ark.CreateTransactionRequest{
    Transactions: []ark.Transaction{{
        Id:              "validTxId",
        Version:         2,
        Type:            0,
        TypeGroup:       1,
        Amount:          10000000,
        Fee:             10000000,
        SenderPublicKey: "validPublicKey",
        Recipient:       "validAddress",
        Signature:       "validSignature",
        VendorField:     "Hello World",
        Nonce:           1,
    }},
}
responseStruct, response, err := client.Transactions.Create(context.Background(), body)

fmt.Println(responseStruct.Data.Accept)

>>> (*GetCreateTransaction, *http.Response, error)
```

### Retrieve a Transaction

```go
responseStruct, response, err := client.Transactions.Get(context.Background(), "validTxId")

>>> (*GetTransaction, *http.Response, error)
```

### List All Transactions

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Transactions.List(context.Background(), query)

>>> (*Transactions, *http.Response, error)
```

### List All Unconfirmed Transactions

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Transactions.ListUnconfirmed(context.Background(), query)

>>> (*Transactions, *http.Response, error)
```

### Get Unconfirmed Transaction

```go
responseStruct, response, err := client.Transactions.GetUnconfirmed(context.Background(), "validTxId")

>>> (*GetTransaction, *http.Response, error)
```

### List Transaction Types

```go
responseStruct, response, err := client.Transactions.Types(context.Background())

>>> (*TransactionTypes, *http.Response, error)
```

### List Transaction Fees

```go
responseStruct, response, err := client.Transactions.Fees(context.Background())

>>> (*TransactionFees, *http.Response, error)
```

## Votes

A [vote](/docs/api/public-rest-api/endpoints/votes) is a transaction sub-type, where the `asset` field contains a `votes` object and the `transaction.type` is `3`.

### List All Votes

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Votes.List(context.Background(), query)

>>> (*Transactions, *http.Response, error)
```

### Retrieve a Vote

```go
responseStruct, response, err := client.Votes.Get(context.Background(), "validVoteId")

>>> (*GetTransaction, *http.Response, error)
```

## Wallets

The [wallet resource](/docs/api/public-rest-api/endpoints/wallets) provides access to:

* Wallets.
* Incoming and outgoing transactions per wallet.
* Each wallet's votes and locks.

### Retrieve All Wallets

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Wallets.List(context.Background(), query)

>>> (*Wallets, *http.Response, error)
```

### Retrieve a Wallet

```go
responseStruct, response, err := client.Wallets.Get(context.Background(), "validWalletId")

>>> (*GetWallet, *http.Response, error)
```

### List All Transactions of a Wallet

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Wallets.Transactions(context.Background(), "validWalletId", query)

>>> (*Transactions, *http.Response, error)
```

### List All Received Transactions of a Wallet

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Wallets.ReceivedTransactions(context.Background(), "validWalletId", query)

>>> (*Transactions, *http.Response, error)
```

### List All Sent Transactions of a Wallet

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Wallets.SentTransactions(context.Background(), "validWalletId", query)

>>> (*Transactions, *http.Response, error)
```

### List All Votes of a Wallet

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Wallets.Votes(context.Background(), "validWalletId", query)

>>> (*Transactions, *http.Response, error)
```

### List All Locks of a Wallet

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Wallets.Locks(context.Background(), "validWalletId", query)

>>> (*Locks, *http.Response, error)
```

### List All Top Wallets

```go
query := &ark.Pagination{Limit: 1}
responseStruct, response, err := client.Wallets.Top(context.Background(), query)

>>> (*Wallets, *http.Response, error)
```
