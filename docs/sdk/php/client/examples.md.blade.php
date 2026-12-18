---
title: Examples
---

# Examples

## Initialization

```php
use ArkEcosystem\Client\Connection;

$connection = new Connection([
    'host' => 'http://my.node.ip:port/api/',
]);
```

Every request returns the decoded JSON response as an `array`.

### Multiple Connections

Use the `ConnectionManager` to manage connections to several nodes. The default connection is named `main`.

```php
use ArkEcosystem\Client\ConnectionManager;

$manager = new ConnectionManager();

$manager->connect(['host' => 'http://my.node.ip:port/api/']);
$manager->connect(['host' => 'http://my.backup.node.ip:port/api/'], 'backup');

$wallets = $manager->connection()->wallets()->all();
$backupWallets = $manager->connection('backup')->wallets()->all();
```

### Query Parameters

Pass an array of query parameters, such as pagination or filters, to methods that accept a `$query` argument. Nested values are sent in dot notation, so the example below requests `amount.from=100000000`.

```php
$transactions = $connection->transactions()->all([
    'page'   => 1,
    'limit'  => 100,
    'amount' => ['from' => 100000000],
]);

echo gettype($transactions);

>>> array
```

## Blocks

This service API grants access to the [blocks resource](/docs/api/public-rest-api/endpoints/blocks). A block is a signed set of transactions created by a delegate and permanently committed to the ARK blockchain.

> It is not possible to `POST` a block through the public API. Relay Nodes accept only blocks posted by a delegate at the correct time through the internal API.

### List All Blocks

```php
$blocks = $connection->blocks()->all();

echo gettype($blocks);

>>> array
```

### Retrieve a Block

```php
$block = $connection->blocks()->show('validBlockId');

echo gettype($block);

>>> array
```

### Retrieve the First Block

```php
$block = $connection->blocks()->first();

echo gettype($block);

>>> array
```

### Retrieve the Last Block

```php
$block = $connection->blocks()->last();

echo gettype($block);

>>> array
```

### List All Transactions of a Block

```php
$blockTransactions = $connection->blocks()->transactions('validBlockId');

echo gettype($blockTransactions);

>>> array
```

## Delegates

The client SDK can be used to query the [delegate resource](/docs/api/public-rest-api/endpoints/delegates).

A delegate is a regular wallet that has broadcast a registration transaction, acquired a sufficient number of votes, and has a Relay Node configured to forge new blocks through a `forger` module. At any time only 51 delegates are active. They are cost-efficient miners running the ARK network.

> Voters are wallets which have broadcast a vote transaction on a delegate. A vote remains active until an un-vote transaction is sent (it does not have to be recast unless a wallet wishes to change from delegate). Voting for a delegate does not give the delegate access to the wallet nor does it lock the coins in it.

### List All Delegates

```php
$delegates = $connection->delegates()->all();

echo gettype($delegates);

>>> array
```

### Retrieve a Delegate

```php
$delegate = $connection->delegates()->show('validDelegateId');

echo gettype($delegate);

>>> array
```

### List All Blocks of a Delegate

```php
$delegateBlocks = $connection->delegates()->blocks('validDelegateId');

echo gettype($delegateBlocks);

>>> array
```

### List All Voters of a Delegate

```php
$delegateVoters = $connection->delegates()->voters('validDelegateId');

echo gettype($delegateVoters);

>>> array
```

## Locks

The [locks resource](/docs/api/public-rest-api/endpoints/locks) provides access to the locks of HTLC Lock transactions.

### List All Locks

```php
$locks = $connection->locks()->all();

echo gettype($locks);

>>> array
```

### Retrieve a Lock

```php
$lock = $connection->locks()->show('validLockId');

echo gettype($lock);

>>> array
```

### List Unlocked Locks

```php
$unlockedLocks = $connection->locks()->unlocked(['ids' => ['validLockId']]);

echo gettype($unlockedLocks);

>>> array
```

## Node

The ARK network consists of different anonymous nodes (servers), maintaining the public ledger, validating transactions and blocks and providing APIs. The [node resource](/docs/api/public-rest-api/endpoints/node) allows for querying the health and configurations of the node used by the instantiated client.

### Retrieve the Configuration

```php
$nodeConfiguration = $connection->node()->configuration();

echo gettype($nodeConfiguration);

>>> array
```

### Retrieve the Crypto Configuration

```php
$nodeCryptoConfiguration = $connection->node()->crypto();

echo gettype($nodeCryptoConfiguration);

>>> array
```

### Retrieve the Status

```php
$nodeStatus = $connection->node()->status();

echo gettype($nodeStatus);

>>> array
```

### Retrieve the Syncing Status

```php
$nodeSyncingStatus = $connection->node()->syncing();

echo gettype($nodeSyncingStatus);

>>> array
```

### Retrieve the Fees

```php
$nodeFees = $connection->node()->fees(7);

echo gettype($nodeFees);

>>> array
```

## Peers

Each node is connected to a set of peers, which are Relay or Delegate Nodes as well. The [peers resource](/docs/api/public-rest-api/endpoints/peers) provides access to all peers connected to our node.

> Peers have made their Public API available for use; however for mission-critical queries and transaction posting you should use a node which is under your control.

### List All Peers

```php
$peers = $connection->peers()->all();

echo gettype($peers);

>>> array
```

### Retrieve a Peer

```php
$peer = $connection->peers()->show('validIpAddress');

echo gettype($peer);

>>> array
```

## Rounds

A round is the period in which each active delegate forges one block.

### List the Delegates of a Round

```php
$roundDelegates = $connection->rounds()->delegates(12345);

echo gettype($roundDelegates);

>>> array
```

## Transactions

The heart of any blockchain is formed by its transactions; state-altering payloads signed by a wallet. Most likely you will be querying for transactions most often, using the [transaction resource](/docs/api/public-rest-api/endpoints/transactions).

> A transaction is the only object which may be posted by a non-delegate. It requires a signature from a wallet containing a sufficient amount of ARK.

### Create a Transaction

`create()` expects a list of signed transactions, each one as an array, such as the result of `toArray()` of a transaction built with the [crypto SDK](/docs/sdk/php/crypto/examples).

```php
$response = $connection->transactions()->create([
    $transaction->toArray(),
]);

echo gettype($response);

>>> array
```

### Retrieve a Transaction

```php
$transaction = $connection->transactions()->show('validTransactionId');

echo gettype($transaction);

>>> array
```

### List All Transactions

```php
$transactions = $connection->transactions()->all();

echo gettype($transactions);

>>> array
```

### List All Unconfirmed Transactions

```php
$unconfirmedTransactions = $connection->transactions()->allUnconfirmed();

echo gettype($unconfirmedTransactions);

>>> array
```

### Retrieve an Unconfirmed Transaction

```php
$unconfirmedTransaction = $connection->transactions()->showUnconfirmed('validTransactionId');

echo gettype($unconfirmedTransaction);

>>> array
```

### List Transaction Types

```php
$transactionTypes = $connection->transactions()->types();

echo gettype($transactionTypes);

>>> array
```

### List Transaction Fees

```php
$transactionFees = $connection->transactions()->fees();

echo gettype($transactionFees);

>>> array
```

## Votes

A [vote](/docs/api/public-rest-api/endpoints/votes) is a transaction sub-type, where the `asset` field contains a `votes` object and the `transaction.type` is `3`.

### List All Votes

```php
$votes = $connection->votes()->all();

echo gettype($votes);

>>> array
```

### Retrieve a Vote

```php
$vote = $connection->votes()->show('validTransactionId');

echo gettype($vote);

>>> array
```

## Wallets

The [wallet resource](/docs/api/public-rest-api/endpoints/wallets) provides access to:

- Wallets.
- Incoming and outgoing transactions per wallet.
- Each wallet's votes and locks.

### Retrieve All Wallets

```php
$wallets = $connection->wallets()->all();

echo gettype($wallets);

>>> array
```

### Retrieve a Wallet

```php
$wallet = $connection->wallets()->show('validWalletId');

echo gettype($wallet);

>>> array
```

### List All Transactions of a Wallet

```php
$walletTransactions = $connection->wallets()->transactions('validWalletId');

echo gettype($walletTransactions);

>>> array
```

### List All Received Transactions of a Wallet

```php
$walletReceivedTransactions = $connection->wallets()->receivedTransactions('validWalletId');

echo gettype($walletReceivedTransactions);

>>> array
```

### List All Sent Transactions of a Wallet

```php
$walletSentTransactions = $connection->wallets()->sentTransactions('validWalletId');

echo gettype($walletSentTransactions);

>>> array
```

### List All Votes of a Wallet

```php
$walletVotes = $connection->wallets()->votes('validWalletId');

echo gettype($walletVotes);

>>> array
```

### List All Locks of a Wallet

```php
$walletLocks = $connection->wallets()->locks('validWalletId');

echo gettype($walletLocks);

>>> array
```

### List All Top Wallets

```php
$topWallets = $connection->wallets()->top();

echo gettype($topWallets);

>>> array
```
