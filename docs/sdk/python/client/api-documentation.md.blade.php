---
title: API Documentation
---

# API Documentation

All requests return the decoded JSON response as a `dict`. A request that fails raises a `client.exceptions.ArkHTTPException`, see [Exceptions](#clientexceptions).

## Query Parameters

Methods that accept `**kwargs` send every extra keyword argument as a query parameter. Parameters with a `None` value are not sent.

```python
transactions = client.transactions.all(page=1, limit=10, orderBy='amount:desc')
```

Nested values are sent in dot notation: a `dict` value `{'from': 1, 'to': 100}` for `amount` is sent as `amount.from=1&amount.to=100`.

```python
transactions = client.transactions.all(amount={'from': 1, 'to': 100})
```

## client.ArkClient

### `__init__()`

```python
def __init__(self, hostname)
```

Create a new client. The API resources below are available as attributes of the client, such as `client.blocks` and `client.wallets`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | hostname | Yes | API url of the node without a trailing slash, such as `https://my.node.ip:4003/api` |

#### Return Value

`<class 'client.client.ArkClient'>`

## client.api.blocks.Blocks

### `all()`

```python
def all(self, page=None, limit=100, **kwargs)
```

List all blocks.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | page | No | Page number |
| int | limit | No | Number of results per page |
| any | \*\*kwargs | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`<class 'dict'>`

### `get()`

```python
def get(self, block_id)
```

Retrieve a block.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | block_id | Yes | Block ID or height |

#### Return Value

`<class 'dict'>`

### `first()`

```python
def first(self)
```

Retrieve the first block of the blockchain.

#### Return Value

`<class 'dict'>`

### `last()`

```python
def last(self)
```

Retrieve the last block of the blockchain.

#### Return Value

`<class 'dict'>`

### `transactions()`

```python
def transactions(self, block_id, page=None, limit=100)
```

List all transactions of a block.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | block_id | Yes | Block ID or height |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

## client.api.delegates.Delegates

### `all()`

```python
def all(self, page=None, limit=100, **kwargs)
```

List all delegates.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | page | No | Page number |
| int | limit | No | Number of results per page |
| any | \*\*kwargs | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`<class 'dict'>`

### `get()`

```python
def get(self, delegate_id)
```

Retrieve a delegate.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | delegate_id | Yes | Username, address or public key of the delegate |

#### Return Value

`<class 'dict'>`

### `blocks()`

```python
def blocks(self, delegate_id, page=None, limit=100)
```

List all blocks forged by a delegate.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | delegate_id | Yes | Username, address or public key of the delegate |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

### `voters()`

```python
def voters(self, delegate_id, page=None, limit=100)
```

List all voters of a delegate.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | delegate_id | Yes | Username, address or public key of the delegate |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

## client.api.locks.Locks

### `all()`

```python
def all(self, page=None, limit=100, **kwargs)
```

List all locks.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | page | No | Page number |
| int | limit | No | Number of results per page |
| any | \*\*kwargs | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`<class 'dict'>`

### `get()`

```python
def get(self, lock_id)
```

Retrieve a lock.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | lock_id | Yes | Lock ID |

#### Return Value

`<class 'dict'>`

### `unlocked()`

```python
def unlocked(self, criteria, page=None, limit=100)
```

List all transactions that unlocked the given locks. The criteria are sent as the JSON body of a `POST` request.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| dict | criteria | Yes | Request body, such as `{'ids': ['validLockId']}` |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

## client.api.node.Node

### `configuration()`

```python
def configuration(self)
```

Retrieve the configuration of the node.

#### Return Value

`<class 'dict'>`

### `crypto()`

```python
def crypto(self)
```

Retrieve the crypto configuration of the network.

#### Return Value

`<class 'dict'>`

### `status()`

```python
def status(self)
```

Retrieve the status of the node.

#### Return Value

`<class 'dict'>`

### `syncing()`

```python
def syncing(self)
```

Retrieve the syncing status of the node.

#### Return Value

`<class 'dict'>`

### `fees()`

```python
def fees(self, days=None)
```

Retrieve the fee statistics of the node.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | days | No | Number of days to include in the statistics |

#### Return Value

`<class 'dict'>`

## client.api.peers.Peers

### `all()`

```python
def all(self, os=None, status=None, port=None, version=None, order_by=None, page=None, limit=100)
```

List all peers.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | os | No | Operating system |
| str | status | No | Peer status |
| int | port | No | Peer port |
| str | version | No | Peer version |
| str | order_by | No | Order of the results, sent as the `orderBy` query parameter |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

### `get()`

```python
def get(self, ip)
```

Retrieve a peer.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | ip | Yes | IP address of the peer |

#### Return Value

`<class 'dict'>`

## client.api.rounds.Rounds

### `delegates()`

```python
def delegates(self, round_id)
```

List the active delegates of a round.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | round_id | Yes | Round number |

#### Return Value

`<class 'dict'>`

## client.api.transactions.Transactions

### `all()`

```python
def all(self, page=None, limit=100, **kwargs)
```

List all transactions.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | page | No | Page number |
| int | limit | No | Number of results per page |
| any | \*\*kwargs | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`<class 'dict'>`

### `create()`

```python
def create(self, transactions)
```

Broadcast one or more signed transactions. The transactions are sent as `{'transactions': transactions}` in the JSON body of a `POST` request.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| list | transactions | Yes | Signed transactions as dictionaries, such as the result of `to_dict()` of a crypto transaction builder |

#### Return Value

`<class 'dict'>`

### `get()`

```python
def get(self, transaction_id)
```

Retrieve a transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | transaction_id | Yes | Transaction ID |

#### Return Value

`<class 'dict'>`

### `all_unconfirmed()`

```python
def all_unconfirmed(self, limit=100, offset=None, **kwargs)
```

List all unconfirmed transactions.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | limit | No | Number of results per page |
| int | offset | No | Number of results to skip |
| any | \*\*kwargs | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`<class 'dict'>`

### `get_unconfirmed()`

```python
def get_unconfirmed(self, transaction_id)
```

Retrieve an unconfirmed transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | transaction_id | Yes | Transaction ID |

#### Return Value

`<class 'dict'>`

### `types()`

```python
def types(self)
```

List the transaction types.

#### Return Value

`<class 'dict'>`

### `fees()`

```python
def fees(self)
```

List the static transaction fees.

#### Return Value

`<class 'dict'>`

## client.api.votes.Votes

### `all()`

```python
def all(self, page=None, limit=100)
```

List all votes.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

### `get()`

```python
def get(self, vote_id)
```

Retrieve a vote.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | vote_id | Yes | Transaction ID of the vote |

#### Return Value

`<class 'dict'>`

## client.api.wallets.Wallets

### `all()`

```python
def all(self, page=None, limit=100)
```

List all wallets.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

### `top()`

```python
def top(self, page=None, limit=100)
```

List the wallets with the highest balances.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

### `get()`

```python
def get(self, wallet_id)
```

Retrieve a wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | wallet_id | Yes | Address, public key or delegate username of the wallet |

#### Return Value

`<class 'dict'>`

### `locks()`

```python
def locks(self, wallet_id, page=None, limit=100, **kwargs)
```

List all locks of a wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | wallet_id | Yes | Address, public key or delegate username of the wallet |
| int | page | No | Page number |
| int | limit | No | Number of results per page |
| any | \*\*kwargs | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`<class 'dict'>`

### `transactions()`

```python
def transactions(self, wallet_id, page=None, limit=100, **kwargs)
```

List all transactions of a wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | wallet_id | Yes | Address, public key or delegate username of the wallet |
| int | page | No | Page number |
| int | limit | No | Number of results per page |
| any | \*\*kwargs | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`<class 'dict'>`

### `transactions_sent()`

```python
def transactions_sent(self, wallet_id, page=None, limit=100)
```

List all transactions sent by a wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | wallet_id | Yes | Address, public key or delegate username of the wallet |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

### `transactions_received()`

```python
def transactions_received(self, wallet_id, page=None, limit=100)
```

List all transactions received by a wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | wallet_id | Yes | Address, public key or delegate username of the wallet |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

### `votes()`

```python
def votes(self, wallet_id, page=None, limit=100)
```

List all votes of a wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | wallet_id | Yes | Address, public key or delegate username of the wallet |
| int | page | No | Page number |
| int | limit | No | Number of results per page |

#### Return Value

`<class 'dict'>`

## client.exceptions

### `ArkException`

```python
class ArkException(Exception)
```

Base class of all exceptions raised by the client.

### `ArkHTTPException`

```python
class ArkHTTPException(ArkException)
```

Raised when a request fails. The `response` attribute holds the `requests.Response` of the node when it responded with an error status, and is `None` when no response was received. Requests that fail because of a connection error or timeout are retried up to three times before this exception is raised.
