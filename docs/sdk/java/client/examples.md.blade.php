---
title: Examples
---

# Examples

## Initialization

```java
import java.io.IOException;
import java.util.HashMap;
import java.util.Map;
import org.arkecosystem.client.Connection;

public class Main {
    public static void main(String[] args) throws IOException {
        Map<String, Object> config = new HashMap<>();
        config.put("host", "http://my.node.ip:port/api/");
        Connection connection = new Connection(config);
    }
}
```

Every request returns the decoded JSON response as a `Map<String, Object>`.

### Query Parameters

Use `param()` to add query parameters, such as pagination or filters, to a request. Parameters only apply to the **next** request on that resource and are cleared afterwards.

```java
Map<String, Object> transactions = connection.api().transactions
        .param("page", 1)
        .param("limit", 100)
        .all();

>>> Map<String, Object>
```

## Blockchain

Used to get the latest block and supply of the blockchain.

### Get blockchain data

```java
Map<String, Object> blockchain = connection.api().blockchain.all();

>>> Map<String, Object>
```

## Blocks

This service API grants access to the [blocks resource](/docs/api/public-rest-api/endpoints/blocks). A block is a signed set of transactions created by a delegate and permanently committed to the ARK blockchain.

> It is not possible to `POST` a block through the public API. Relay Nodes accept only blocks posted by a delegate at the correct time through the internal API.

### List All Blocks

```java
Map<String, Object> blocks = connection.api().blocks.all();

>>> Map<String, Object>
```

### Retrieve a Block

```java
Map<String, Object> block = connection.api().blocks.show("validBlockId");

>>> Map<String, Object>
```

### Retrieve the First Block

```java
Map<String, Object> block = connection.api().blocks.first();

>>> Map<String, Object>
```

### Retrieve the Last Block

```java
Map<String, Object> block = connection.api().blocks.last();

>>> Map<String, Object>
```

### List All Transactions of a Block

```java
Map<String, Object> blockTransactions = connection.api().blocks.transactions("validBlockId");

>>> Map<String, Object>
```

## Delegates

The client SDK can be used to query the [delegate resource](/docs/api/public-rest-api/endpoints/delegates).

A delegate is a regular wallet that has broadcast a registration transaction, acquired a sufficient number of votes, and has a Relay Node configured to forge new blocks through a `forger` module. At any time only 51 delegates are active. They are cost-efficient miners running the ARK network.

> Voters are wallets which have broadcast a vote transaction on a delegate. A vote remains active until an un-vote transaction is sent (it does not have to be recast unless a wallet wishes to change from delegate). Voting for a delegate does not give the delegate access to the wallet nor does it lock the coins in it.

### List All Delegates

```java
Map<String, Object> delegates = connection.api().delegates.all();

>>> Map<String, Object>
```

### Retrieve a Delegate

```java
Map<String, Object> delegate = connection.api().delegates.show("validDelegateId");

>>> Map<String, Object>
```

### List All Blocks of a Delegate

```java
Map<String, Object> delegateBlocks = connection.api().delegates.blocks("validDelegateId");

>>> Map<String, Object>
```

### List All Voters of a Delegate

```java
Map<String, Object> delegateVoters = connection.api().delegates.voters("validDelegateId");

>>> Map<String, Object>
```

## Entities

This service API grants access to the [entity resource](/docs/api/public-rest-api/endpoints/entities). This can be used to access all registered entities on the network.

### List All Entities

```java
Map<String, Object> entities = connection.api().entities.all();

>>> Map<String, Object>
```

### Retrieve an Entity

```java
Map<String, Object> entity = connection.api().entities.show("validEntityId");

>>> Map<String, Object>
```

## Locks

This service API grants access to the [lock resource](/docs/api/public-rest-api/endpoints/locks). This can be used to access all locks initiated for wallets.

### List All Locks

```java
Map<String, Object> locks = connection.api().locks.all();

>>> Map<String, Object>
```

### Retrieve a Lock

```java
Map<String, Object> lock = connection.api().locks.show("validLockId");

>>> Map<String, Object>
```

### Search Unlocked Locks

```java
Map<String, Object> criteria = new HashMap<>();
criteria.put("ids", Arrays.asList("validLockId"));

Map<String, Object> unlockedLocks = connection.api().locks.searchUnlocked(criteria);

>>> Map<String, Object>
```

## Node

The ARK network consists of different anonymous nodes (servers), maintaining the public ledger, validating transactions and blocks and providing APIs. The [node resource](/docs/api/public-rest-api/endpoints/node) allows for querying the health and configurations of the node used by the instantiated client.

### Retrieve the Configuration

```java
Map<String, Object> nodeConfiguration = connection.api().node.configuration();

>>> Map<String, Object>
```

### Retrieve the Crypto Configuration

```java
Map<String, Object> cryptoConfiguration = connection.api().node.crypto();

>>> Map<String, Object>
```

### Retrieve the Status

```java
Map<String, Object> nodeStatus = connection.api().node.status();

>>> Map<String, Object>
```

### Retrieve the Syncing Status

```java
Map<String, Object> nodeSyncingStatus = connection.api().node.syncing();

>>> Map<String, Object>
```

### Retrieve the Fees

```java
Map<String, Object> fees = connection.api().node.fees(7);

>>> Map<String, Object>
```

## Peers

Each node is connected to a set of peers, which are Relay or Delegate Nodes as well. The [peers resource](/docs/api/public-rest-api/endpoints/peers) provides access to all peers connected to our node.

> Peers have made their Public API available for use; however for mission-critical queries and transaction posting you should use a node which is under your control.

### List All Peers

```java
Map<String, Object> peers = connection.api().peers.all();

>>> Map<String, Object>
```

### Retrieve a Peer

```java
Map<String, Object> peer = connection.api().peers.show("validIpAddress");

>>> Map<String, Object>
```

## Rounds

This service API grants access to the round resource. This can be used to access all round information for the network.

### List Delegates for a Round

```java
Map<String, Object> delegates = connection.api().rounds.delegates(12345);

>>> Map<String, Object>
```

## Transactions

The heart of any blockchain is formed by its transactions; state-altering payloads signed by a wallet. Most likely you will be querying for transactions most often, using the [transaction resource](/docs/api/public-rest-api/endpoints/transactions).

> A transaction is the only object which may be posted by a non-delegate. It requires a signature from a wallet containing a sufficient amount of ARK.

### Create a Transaction

Build and sign the transaction with the [Crypto SDK](/docs/sdk/java/crypto/examples) and broadcast it with `create()`. See the [complementary examples](/docs/sdk/java/complementary-examples) for complete examples.

```java
List<Map<String, ?>> payload = new ArrayList<>();
payload.add(transaction.toHashMap());

Map<String, Object> response = connection.api().transactions.create(payload);

>>> Map<String, Object>
```

### Retrieve a Transaction

```java
Map<String, Object> transaction = connection.api().transactions.show("validTxId");

>>> Map<String, Object>
```

### List All Transactions

```java
Map<String, Object> transactions = connection.api().transactions.all();

>>> Map<String, Object>
```

### List All Unconfirmed Transactions

```java
Map<String, Object> unconfirmedTransactions = connection.api().transactions.allUnconfirmed();

>>> Map<String, Object>
```

### Get Unconfirmed Transaction

```java
Map<String, Object> unconfirmedTransaction = connection.api().transactions.showUnconfirmed("validTxId");

>>> Map<String, Object>
```

### List Transaction Types

```java
Map<String, Object> transactionTypes = connection.api().transactions.types();

>>> Map<String, Object>
```

### List Transaction Schemas

```java
Map<String, Object> schemas = connection.api().transactions.schemas();

>>> Map<String, Object>
```

### List Transaction Fees

```java
Map<String, Object> fees = connection.api().transactions.fees();

>>> Map<String, Object>
```

## Votes

A [vote](/docs/api/public-rest-api/endpoints/votes) is a transaction sub-type, where the `asset` field contains a `votes` object and the `transaction.type` is `3`.

### List All Votes

```java
Map<String, Object> votes = connection.api().votes.all();

>>> Map<String, Object>
```

### Retrieve a Vote

```java
Map<String, Object> vote = connection.api().votes.show("validVoteId");

>>> Map<String, Object>
```

## Wallets

The [wallet resource](/docs/api/public-rest-api/endpoints/wallets) provides access to:

* Wallets.
* Incoming and outgoing transactions per wallet.
* Each wallet's votes.

### Retrieve All Wallets

```java
Map<String, Object> wallets = connection.api().wallets.all();

>>> Map<String, Object>
```

### Retrieve a Wallet

```java
Map<String, Object> wallet = connection.api().wallets.show("validWalletId");

>>> Map<String, Object>
```

### List All Transactions of a Wallet

```java
Map<String, Object> walletTransactions = connection.api().wallets.transactions("validWalletId");

>>> Map<String, Object>
```

### List All Received Transactions of a Wallet

```java
Map<String, Object> receivedTransactions = connection.api().wallets.receivedTransactions("validWalletId");

>>> Map<String, Object>
```

### List All Sent Transactions of a Wallet

```java
Map<String, Object> sentTransactions = connection.api().wallets.sentTransactions("validWalletId");

>>> Map<String, Object>
```

### List All Votes of a Wallet

```java
Map<String, Object> walletVotes = connection.api().wallets.votes("validWalletId");

>>> Map<String, Object>
```

### List All Top Wallets

```java
Map<String, Object> topWallets = connection.api().wallets.top();

>>> Map<String, Object>
```

### List All Locks of a Wallet

```java
Map<String, Object> walletLocks = connection.api().wallets.locks("validWalletId");

>>> Map<String, Object>
```
