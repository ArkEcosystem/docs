---
title: API Documentation
---

# API Documentation

All resource methods return the decoded JSON response as an `array`, or `null` if the response body could not be decoded. Requests are sent with [Guzzle](https://docs.guzzlephp.org/), which throws a `GuzzleHttp\Exception\GuzzleException` when a request fails, for example when the node responds with a 4xx or 5xx status code.

## Query Parameters

Methods that accept a `$query` array send it as query parameters, such as pagination or filters:

```php
$wallets = $connection->wallets()->all([
    'page'  => 2,
    'limit' => 100,
]);
```

Nested values are sent in dot notation: `['amount' => ['from' => 1]]` is sent as `amount.from=1`, and lists are sent with their index, such as `ids.0`.

## ArkEcosystem\Client\Connection

### `__construct()`

```php
public function __construct(array $config, ?HandlerStack $handler = null)
```

Create a new connection to a node.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | config | Yes | Configuration, the `host` key holds the API url of the node, such as `https://my.node.ip:4003/api/` |
| HandlerStack | handler | No | Guzzle handler stack to use for the requests, for example to add middleware |

### `api()`

```php
public function api(string $name): API\AbstractAPI
```

Get an API resource by its name, such as `Blocks` or `wallets`. Throws a `RuntimeException` if the resource does not exist.

Resources can also be accessed as methods of the connection, so `$connection->wallets()` is identical to `$connection->api('Wallets')`. Calling a resource that does not exist this way throws a `BadMethodCallException`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | name | Yes | Name of the resource |

#### Return Value

`AbstractAPI`

### `getHttpClient()`

```php
public function getHttpClient(): Client
```

Get the Guzzle client of the connection.

#### Return Value

`GuzzleHttp\Client`

## ArkEcosystem\Client\ConnectionManager

### `connect()`

```php
public function connect(array $config, string $name = 'main'): Connection
```

Create a named connection. Throws an `InvalidArgumentException` if a connection with that name already exists.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | config | Yes | Configuration, see `Connection::__construct()` |
| string | name | No | Name of the connection, defaults to `main` |

#### Return Value

`Connection`

### `disconnect()`

```php
public function disconnect(?string $name = null): void
```

Remove a connection. Removes the default connection when no name is given.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | name | No | Name of the connection |

#### Return Value

`void`

### `connection()`

```php
public function connection(?string $name = null): Connection
```

Get a connection. Returns the default connection when no name is given. Throws an `InvalidArgumentException` if the connection is not configured.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | name | No | Name of the connection |

#### Return Value

`Connection`

### `getDefaultConnection()`

```php
public function getDefaultConnection(): string
```

Get the name of the default connection. The default connection is named `main`.

#### Return Value

`string`

### `setDefaultConnection()`

```php
public function setDefaultConnection(string $name): void
```

Set the name of the default connection.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | name | Yes | Name of the connection |

#### Return Value

`void`

### `getConnections()`

```php
public function getConnections(): array
```

Get all connections, keyed by name.

#### Return Value

`array`

## ArkEcosystem\Client\API\AbstractAPI

All resources extend this class.

### `__construct()`

```php
public function __construct(Connection $connection)
```

Create a new API resource instance.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Connection | connection | Yes | Connection |

### `get()`

```php
protected function get(string $path, array $query = [])
```

Send a GET request with query parameters.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | path | Yes | Endpoint |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`array|null`

### `post()`

```php
protected function post(string $path, array $parameters = [])
```

Send a POST request with JSON-encoded parameters.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | path | Yes | Endpoint |
| array | parameters | No | Body parameters |

#### Return Value

`array|null`

## ArkEcosystem\Client\API\Blocks

### `all()`

```php
public function all(array $query = []): ?array
```

Get all blocks.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `show()`

```php
public function show(string $id): ?array
```

Get a block by the given ID or height.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Block ID or height |

#### Return Value

`?array`

### `first()`

```php
public function first(): ?array
```

Get the first block.

#### Return Value

`?array`

### `last()`

```php
public function last(): ?array
```

Get the last block.

#### Return Value

`?array`

### `transactions()`

```php
public function transactions(string $id, array $query = []): ?array
```

Get all transactions of the given block.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Block ID or height |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

## ArkEcosystem\Client\API\Delegates

### `all()`

```php
public function all(array $query = []): ?array
```

Get all delegates.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `show()`

```php
public function show(string $id): ?array
```

Get a delegate by the given identifier.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Delegate username, address or public key |

#### Return Value

`?array`

### `blocks()`

```php
public function blocks(string $id, array $query = []): ?array
```

Get all blocks forged by the given delegate.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Delegate username, address or public key |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `voters()`

```php
public function voters(string $id, array $query = []): ?array
```

Get all voters of the given delegate.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Delegate username, address or public key |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

## ArkEcosystem\Client\API\Locks

### `all()`

```php
public function all(array $query = []): ?array
```

Get all locks.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `show()`

```php
public function show(string $id): ?array
```

Get a lock by the given ID.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Lock ID |

#### Return Value

`?array`

### `unlocked()`

```php
public function unlocked(array $parameters): ?array
```

Get the unlocked locks matching the given parameters, such as `['ids' => ['lockId']]`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | parameters | Yes | Body parameters |

#### Return Value

`?array`

## ArkEcosystem\Client\API\Node

### `status()`

```php
public function status(): ?array
```

Get the node status.

#### Return Value

`?array`

### `syncing()`

```php
public function syncing(): ?array
```

Get the node syncing status.

#### Return Value

`?array`

### `configuration()`

```php
public function configuration(): ?array
```

Get the node configuration.

#### Return Value

`?array`

### `crypto()`

```php
public function crypto(): ?array
```

Get the crypto configuration of the node.

#### Return Value

`?array`

### `fees()`

```php
public function fees(?int $days = null): ?array
```

Get the fee statistics of the node.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | days | No | Number of days to calculate the statistics over |

#### Return Value

`?array`

## ArkEcosystem\Client\API\Peers

### `all()`

```php
public function all(array $query = []): ?array
```

Get all peers.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `show()`

```php
public function show(string $ip): ?array
```

Get a peer by the given IP address.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | ip | Yes | IP address |

#### Return Value

`?array`

## ArkEcosystem\Client\API\Rounds

### `delegates()`

```php
public function delegates(int $round_id): ?array
```

Get the forging delegates of the given round.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | round_id | Yes | Round number |

#### Return Value

`?array`

## ArkEcosystem\Client\API\Transactions

### `all()`

```php
public function all(array $query = []): ?array
```

Get all transactions.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `create()`

```php
public function create(array $transactions): ?array
```

Broadcast the given signed transactions. The transactions are sent as `{"transactions": [...]}`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | transactions | Yes | List of transactions, each one as an array |

#### Return Value

`?array`

### `show()`

```php
public function show(string $id): ?array
```

Get a transaction by the given ID.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Transaction ID |

#### Return Value

`?array`

### `allUnconfirmed()`

```php
public function allUnconfirmed(): ?array
```

Get all unconfirmed transactions.

#### Return Value

`?array`

### `showUnconfirmed()`

```php
public function showUnconfirmed(string $id): ?array
```

Get an unconfirmed transaction by the given ID.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Transaction ID |

#### Return Value

`?array`

### `types()`

```php
public function types(): ?array
```

Get a list of valid transaction types.

#### Return Value

`?array`

### `fees()`

```php
public function fees(): ?array
```

Get the static transaction fees.

#### Return Value

`?array`

## ArkEcosystem\Client\API\Votes

### `all()`

```php
public function all(array $query = []): ?array
```

Get all votes.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `show()`

```php
public function show(string $id): ?array
```

Get a vote by the given transaction ID.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Transaction ID |

#### Return Value

`?array`

## ArkEcosystem\Client\API\Wallets

### `all()`

```php
public function all(array $query = []): ?array
```

Get all wallets.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `show()`

```php
public function show(string $id): ?array
```

Get a wallet by the given identifier.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Wallet address or public key |

#### Return Value

`?array`

### `locks()`

```php
public function locks(string $id, array $query = []): ?array
```

Get all locks of the given wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Wallet address or public key |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `transactions()`

```php
public function transactions(string $id, array $query = []): ?array
```

Get all transactions of the given wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Wallet address or public key |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `sentTransactions()`

```php
public function sentTransactions(string $id, array $query = []): ?array
```

Get all transactions sent by the given wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Wallet address or public key |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `receivedTransactions()`

```php
public function receivedTransactions(string $id, array $query = []): ?array
```

Get all transactions received by the given wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Wallet address or public key |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `votes()`

```php
public function votes(string $id, array $query = []): ?array
```

Get all votes of the given wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | id | Yes | Wallet address or public key |
| array | query | No | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`?array`

### `top()`

```php
public function top(): ?array
```

Get all wallets sorted by balance in descending order.

#### Return Value

`?array`
