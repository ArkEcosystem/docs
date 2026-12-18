---
title: Examples
---

# Examples

## Initialization

```python
from client import ArkClient

client = ArkClient('https://my.node.ip:4003/api')
```

Every request returns the decoded JSON response as a `dict`.

### Query Parameters

Pass pagination and filters as keyword arguments. Methods that accept `**kwargs` send every extra keyword argument as a query parameter, and nested values are sent in dot notation.

```python
transactions = client.transactions.all(page=1, limit=10, orderBy='amount:desc')

# Sent as amount.from=100000000&amount.to=500000000
transactions = client.transactions.all(amount={'from': 100000000, 'to': 500000000})

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### Error Handling

A failed request raises an `ArkHTTPException`. When the node responded with an error, the `response` attribute holds its response.

```python
from client.exceptions import ArkHTTPException

try:
    wallet = client.wallets.get('validWalletId')
except ArkHTTPException as exception:
    if exception.response is not None:
        print(exception.response.json())
```

## Blocks

This service API grants access to the [blocks resource](/docs/api/public-rest-api/endpoints/blocks). A block is a signed set of transactions created by a delegate and permanently committed to the ARK blockchain.

> It is not possible to `POST` a block through the public API. Relay Nodes accept only blocks posted by a delegate at the correct time through the internal API.

### List All Blocks

```python
blocks = client.blocks.all()

# With parameters
blocks = client.blocks.all(page=5, limit=10, orderBy='height:desc')

print(blocks)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### Retrieve a Block

```python
block = client.blocks.get('validBlockId')

print(block)

>>> {'data': {'id': 'validBlockId', ...}}
```

### Retrieve the First Block

```python
block = client.blocks.first()

print(block)

>>> {'data': {'height': 1, ...}}
```

### Retrieve the Last Block

```python
block = client.blocks.last()

print(block)

>>> {'data': {'id': 'lastBlockId', ...}}
```

### List All Transactions of a Block

```python
block_transactions = client.blocks.transactions('validBlockId')

# With parameters
block_transactions = client.blocks.transactions('validBlockId', page=5, limit=10)

print(block_transactions)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

## Delegates

The client SDK can be used to query the [delegate resource](/docs/api/public-rest-api/endpoints/delegates).

A delegate is a regular wallet that has broadcast a registration transaction, acquired a sufficient number of votes, and has a Relay Node configured to forge new blocks through a `forger` module. At any time only 51 delegates are active. They are cost-efficient miners running the ARK network.

> Voters are wallets which have broadcast a vote transaction on a delegate. A vote remains active until an un-vote transaction is sent (it does not have to be recast unless a wallet wishes to change from delegate). Voting for a delegate does not give the delegate access to the wallet nor does it lock the coins in it.

### List All Delegates

```python
delegates = client.delegates.all()

# With parameters
delegates = client.delegates.all(page=5, limit=20, orderBy='rank:asc')

print(delegates)

>>> {'meta': {'count': 20, ...}, 'data': [...]}
```

### Retrieve a Delegate

```python
delegate = client.delegates.get('delegateName')

print(delegate)

>>> {'data': {'username': 'delegateName', ...}}
```

### List All Blocks of a Delegate

```python
delegate_blocks = client.delegates.blocks('delegateName')

# With parameters
delegate_blocks = client.delegates.blocks('delegateName', page=1, limit=20)

print(delegate_blocks)

>>> {'meta': {'count': 20, ...}, 'data': [...]}
```

### List All Voters of a Delegate

```python
delegate_voters = client.delegates.voters('delegateName')

# With parameters
delegate_voters = client.delegates.voters('delegateName', page=1, limit=10)

print(delegate_voters)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

## Locks

This service API grants access to the [lock resource](/docs/api/public-rest-api/endpoints/locks). This can be used to access all locks initiated for wallets.

### List All Locks

```python
locks = client.locks.all()

# With parameters
locks = client.locks.all(page=1, limit=10, orderBy='amount:desc')

print(locks)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### Retrieve a Lock

```python
lock = client.locks.get('validLockId')

print(lock)

>>> {'data': {'lockId': 'validLockId', ...}}
```

### Search Unlocked Locks

```python
unlocked = client.locks.unlocked({'ids': ['validLockId']})

# With parameters
unlocked = client.locks.unlocked({'ids': ['validLockId']}, page=1, limit=10)

print(unlocked)

>>> {'meta': {'count': 1, ...}, 'data': [...]}
```

## Node

The ARK network consists of different anonymous nodes (servers), maintaining the public ledger, validating transactions and blocks and providing APIs. The [node resource](/docs/api/public-rest-api/endpoints/node) allows for querying the health and configurations of the node used by the instantiated client.

### Retrieve the Configuration

```python
configuration = client.node.configuration()

print(configuration)

>>> {'data': {'nethash': '6e84d08bd299ed97c212c886c98a57e36545c8f5d645ca7eeae63a8bd62d8988', ...}}
```

### Retrieve the Crypto Configuration

```python
crypto_configuration = client.node.crypto()

print(crypto_configuration)

>>> {'data': {...}}
```

### Retrieve the Status

```python
status = client.node.status()

print(status)

>>> {'data': {'synced': True, 'now': 6897158, 'blocksCount': -1, ...}}
```

### Retrieve the Syncing Status

```python
syncing_status = client.node.syncing()

print(syncing_status)

>>> {'data': {'syncing': False, 'blocks': -1, 'height': 6897160, 'id': 'validBlockId'}}
```

### Retrieve the Node Fees

```python
fees = client.node.fees()

# With parameters
fees = client.node.fees(days=7)

print(fees)

>>> {'meta': {'days': 7}, 'data': {...}}
```

## Peers

Each node is connected to a set of peers, which are Relay or Delegate Nodes as well. The [peers resource](/docs/api/public-rest-api/endpoints/peers) provides access to all peers connected to our node.

> Peers have made their Public API available for use; however for mission-critical queries and transaction posting you should use a node which is under your control.

### List All Peers

```python
peers = client.peers.all()

# With parameters
peers = client.peers.all(port=4002, order_by='latency:asc', page=1, limit=10)

print(peers)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### Retrieve a Peer

```python
peer = client.peers.get('validIpAddress')

print(peer)

>>> {'data': {'ip': 'validIpAddress', ...}}
```

## Rounds

This service API grants access to the round resource. This can be used to access all round information for the network.

### List Delegates for a Round

```python
round_delegates = client.rounds.delegates(12345)

print(round_delegates)

>>> {'data': [...]}
```

## Transactions

The heart of any blockchain is formed by its transactions; state-altering payloads signed by a wallet. Most likely you will be querying for transactions most often, using the [transaction resource](/docs/api/public-rest-api/endpoints/transactions).

> A transaction is the only object which may be posted by a non-delegate. It requires a signature from a wallet containing a sufficient amount of ARK.

### Create a Transaction

Signed transactions are created with the [Crypto SDK](/docs/sdk/python/crypto/examples), see the [Complementary Examples](/docs/sdk/python/complementary-examples) for complete examples.

```python
response = client.transactions.create([signed_transaction.to_dict()])

print(response)

>>> {'data': {...}}
```

### Retrieve a Transaction

```python
transaction = client.transactions.get('validTransactionId')

print(transaction)

>>> {'data': {'id': 'validTransactionId', ...}}
```

### List All Transactions

```python
transactions = client.transactions.all()

# With parameters
transactions = client.transactions.all(page=1, limit=10, orderBy='amount:desc')

print(transactions)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### List All Unconfirmed Transactions

```python
unconfirmed_transactions = client.transactions.all_unconfirmed()

# With parameters
unconfirmed_transactions = client.transactions.all_unconfirmed(limit=10, offset=20)

print(unconfirmed_transactions)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### Get Unconfirmed Transaction

```python
unconfirmed_transaction = client.transactions.get_unconfirmed('validTransactionId')

print(unconfirmed_transaction)

>>> {'data': {'id': 'validTransactionId', ...}}
```

### List Transaction Types

```python
types = client.transactions.types()

print(types)

>>> {'data': {...}}
```

### List Transaction Fees (Non-Dynamic)

```python
fees = client.transactions.fees()

print(fees)

>>> {'data': {...}}
```

## Votes

A [vote](/docs/api/public-rest-api/endpoints/votes) is a transaction sub-type, where the `asset` field contains a `votes` object and the `transaction.type` is `3`.

### List All Votes

```python
votes = client.votes.all()

# With parameters
votes = client.votes.all(page=1, limit=10)

print(votes)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### Retrieve a Vote

```python
vote = client.votes.get('validVoteId')

print(vote)

>>> {'data': {'id': 'validVoteId', ...}}
```

## Wallets

The [wallet resource](/docs/api/public-rest-api/endpoints/wallets) provides access to:

* Wallets.
* Incoming and outgoing transactions per wallet.
* Each wallet's votes and locks.

### Retrieve All Wallets

```python
wallets = client.wallets.all()

# With parameters
wallets = client.wallets.all(page=1, limit=10)

print(wallets)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### Retrieve a Wallet

```python
wallet = client.wallets.get('validWalletId')

print(wallet)

>>> {'data': {'address': 'validWalletId', ...}}
```

### List All Transactions of a Wallet

```python
wallet_transactions = client.wallets.transactions('validWalletId')

# With parameters
wallet_transactions = client.wallets.transactions('validWalletId', page=1, limit=10, orderBy='amount:desc')

print(wallet_transactions)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### List All Received Transactions of a Wallet

```python
received_transactions = client.wallets.transactions_received('validWalletId')

# With parameters
received_transactions = client.wallets.transactions_received('validWalletId', page=1, limit=10)

print(received_transactions)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### List All Sent Transactions of a Wallet

```python
sent_transactions = client.wallets.transactions_sent('validWalletId')

# With parameters
sent_transactions = client.wallets.transactions_sent('validWalletId', page=1, limit=10)

print(sent_transactions)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### List All Votes of a Wallet

```python
wallet_votes = client.wallets.votes('validWalletId')

# With parameters
wallet_votes = client.wallets.votes('validWalletId', page=1, limit=10)

print(wallet_votes)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### List All Locks of a Wallet

```python
wallet_locks = client.wallets.locks('validWalletId')

# With parameters
wallet_locks = client.wallets.locks('validWalletId', page=1, limit=10, orderBy='amount:desc')

print(wallet_locks)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```

### List All Top Wallets

```python
top_wallets = client.wallets.top()

# With parameters
top_wallets = client.wallets.top(page=1, limit=10)

print(top_wallets)

>>> {'meta': {'count': 10, ...}, 'data': [...]}
```
