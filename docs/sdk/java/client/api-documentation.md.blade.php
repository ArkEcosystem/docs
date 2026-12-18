---
title: API Documentation
---

# API Documentation

All requests return the decoded JSON response as a `Map<String, Object>` and throw an `IOException` when the request fails. Nested objects in a response are maps as well, and nested arrays are lists.

## Query Parameters

Resources that implement `SupportsParams` accept query parameters through `param()`. Parameters only apply to the **next** request on that resource and are cleared afterwards, whether or not that request uses them.

```java
Map<String, Object> wallets = connection.api().wallets
        .param("page", 2)
        .param("limit", 100)
        .all();
```

Nested values are sent in dot notation: a map value `{"from": 1}` for `amount` is sent as `amount.from=1`, and lists are sent with their index, such as `ids.0`. Parameters with a `null` value are not sent.

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.Connection;
<!-- markdownlint-enable MD026 -->

### `Connection()`

```java
public Connection(Map<String, Object> config)
```

Create a new connection to a node.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Map | config | Yes | Configuration, the `host` key holds the API url of the node, such as `https://my.node.ip:4003/api/` |

### `api()`

```java
public Api api()
```

Get the API resources of the connection.

#### Return Value

`Api`

### `client()`

```java
public Client client()
```

Get the HTTP client of the connection.

#### Return Value

`Client`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.ConnectionManager;
<!-- markdownlint-enable MD026 -->

### `ConnectionManager()`

```java
public ConnectionManager()
```

Create a new connection manager. The default connection is named `main`.

### `getDefaultConnection()`

```java
public String getDefaultConnection()
```

Get the name of the default connection.

#### Return Value

`String`

### `setDefaultConnection()`

```java
public void setDefaultConnection(String name)
```

Set the name of the default connection.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the connection |

#### Return Value

`void`

### `getConnections()`

```java
public Map<String, Connection> getConnections()
```

Get all connections, keyed by name.

#### Return Value

`Map<String, Connection>`

### `connect()` (map, string)

```java
public Connection connect(Map<String, Object> config, String name)
```

Create a named connection. Throws an `IllegalArgumentException` if a connection with that name already exists.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Map | config | Yes | Configuration, see `Connection()` |
| String | name | Yes | Name of the connection |

#### Return Value

`Connection`

### `connect()` map

```java
public Connection connect(Map<String, Object> config)
```

Create the connection named `main`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Map | config | Yes | Configuration, see `Connection()` |

#### Return Value

`Connection`

### `disconnect()` string

```java
public void disconnect(String name)
```

Remove a connection. Removes the default connection when the name is `null` or empty.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the connection |

#### Return Value

`void`

### `disconnect()`

```java
public void disconnect()
```

Remove the default connection.

#### Return Value

`void`

### `connection()` string

```java
public Connection connection(String name)
```

Get a connection. Returns the default connection when the name is `null` or empty. Throws an `IllegalArgumentException` if the connection is not configured.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the connection |

#### Return Value

`Connection`

### `connection()`

```java
public Connection connection()
```

Get the default connection.

#### Return Value

`Connection`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.http.Client;
<!-- markdownlint-enable MD026 -->

### `Client()`

```java
public Client(String host)
```

Create a new HTTP client.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | host | Yes | API url of the node |

### `get()` (string, map)

```java
public Map<String, Object> get(String url, Map<String, Object> params) throws IOException
```

Send a GET request with query parameters.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | url | Yes | Endpoint |
| Map | params | Yes | Query parameters, see [Query Parameters](#query-parameters) |

#### Return Value

`Map<String, Object>`

### `get()` string

```java
public Map<String, Object> get(String url) throws IOException
```

Send a GET request without query parameters.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | url | Yes | Endpoint |

#### Return Value

`Map<String, Object>`

### `post()`

```java
public Map<String, Object> post(String url, Map<String, Object> payload) throws IOException
```

Send a POST request with a JSON-encoded body.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | url | Yes | Endpoint |
| Map | payload | Yes | Request body |

#### Return Value

`Map<String, Object>`

### `getClient()`

```java
public OkHttpClient getClient()
```

Get the underlying OkHttp client.

#### Return Value

`OkHttpClient`

### `setClient()`

```java
public void setClient(OkHttpClient client)
```

Replace the underlying OkHttp client, for example to configure timeouts or interceptors.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| OkHttpClient | client | Yes | OkHttp 5 client |

#### Return Value

`void`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Api;
<!-- markdownlint-enable MD026 -->

Holds the API resources of a connection as public fields.

| Type | Name |
| :--- | :--- |
| Blockchain | blockchain |
| Blocks | blocks |
| Delegates | delegates |
| Entities | entities |
| Locks | locks |
| Node | node |
| Peers | peers |
| Rounds | rounds |
| Transactions | transactions |
| Votes | votes |
| Wallets | wallets |

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Blockchain;
<!-- markdownlint-enable MD026 -->

### `all()`

```java
public Map<String, Object> all() throws IOException
```

Get the latest block and supply of the blockchain.

#### Return Value

`Map<String, Object>`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Blocks;
<!-- markdownlint-enable MD026 -->

### `param()`

```java
public Blocks param(String name, Object value)
```

Set a query parameter for the next request.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the parameter |
| Object | value | Yes | Value of the parameter |

#### Return Value

`Blocks`

### `all()`

```java
public Map<String, Object> all() throws IOException
```

List all blocks. Uses the parameters set with `param()`.

#### Return Value

`Map<String, Object>`

### `first()`

```java
public Map<String, Object> first() throws IOException
```

Get the first block.

#### Return Value

`Map<String, Object>`

### `last()`

```java
public Map<String, Object> last() throws IOException
```

Get the last block.

#### Return Value

`Map<String, Object>`

### `show()`

```java
public Map<String, Object> show(String id) throws IOException
```

Get a block.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | ID or height of the block |

#### Return Value

`Map<String, Object>`

### `transactions()`

```java
public Map<String, Object> transactions(String id) throws IOException
```

List the transactions of a block. Uses the parameters set with `param()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | ID or height of the block |

#### Return Value

`Map<String, Object>`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Delegates;
<!-- markdownlint-enable MD026 -->

### `param()`

```java
public Delegates param(String name, Object value)
```

Set a query parameter for the next request.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the parameter |
| Object | value | Yes | Value of the parameter |

#### Return Value

`Delegates`

### `all()`

```java
public Map<String, Object> all() throws IOException
```

List all delegates. Uses the parameters set with `param()`.

#### Return Value

`Map<String, Object>`

### `show()`

```java
public Map<String, Object> show(String id) throws IOException
```

Get a delegate.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | Username, address or public key of the delegate |

#### Return Value

`Map<String, Object>`

### `blocks()`

```java
public Map<String, Object> blocks(String id) throws IOException
```

List the blocks forged by a delegate. Uses the parameters set with `param()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | Username, address or public key of the delegate |

#### Return Value

`Map<String, Object>`

### `voters()`

```java
public Map<String, Object> voters(String id) throws IOException
```

List the voters of a delegate. Uses the parameters set with `param()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | Username, address or public key of the delegate |

#### Return Value

`Map<String, Object>`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Entities;
<!-- markdownlint-enable MD026 -->

### `param()`

```java
public Entities param(String name, Object value)
```

Set a query parameter for the next request.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the parameter |
| Object | value | Yes | Value of the parameter |

#### Return Value

`Entities`

### `all()`

```java
public Map<String, Object> all() throws IOException
```

List all entities. Uses the parameters set with `param()`.

#### Return Value

`Map<String, Object>`

### `show()`

```java
public Map<String, Object> show(String id) throws IOException
```

Get an entity.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | ID of the entity |

#### Return Value

`Map<String, Object>`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Locks;
<!-- markdownlint-enable MD026 -->

### `param()`

```java
public Locks param(String name, Object value)
```

Set a query parameter for the next request.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the parameter |
| Object | value | Yes | Value of the parameter |

#### Return Value

`Locks`

### `all()`

```java
public Map<String, Object> all() throws IOException
```

List all locks. Uses the parameters set with `param()`.

#### Return Value

`Map<String, Object>`

### `show()`

```java
public Map<String, Object> show(String id) throws IOException
```

Get a lock.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | ID of the lock |

#### Return Value

`Map<String, Object>`

### `searchUnlocked()`

```java
public Map<String, Object> searchUnlocked() throws IOException
```

Search unlocked locks. The parameters set with `param()` are sent as the request body.

#### Return Value

`Map<String, Object>`

### `searchUnlocked()` map

```java
public Map<String, Object> searchUnlocked(Map<String, Object> parameters) throws IOException
```

Search unlocked locks with the given request body.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Map | parameters | Yes | Search criteria, such as `ids` |

#### Return Value

`Map<String, Object>`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Node;
<!-- markdownlint-enable MD026 -->

### `configuration()`

```java
public Map<String, Object> configuration() throws IOException
```

Get the configuration of the node.

#### Return Value

`Map<String, Object>`

### `crypto()`

```java
public Map<String, Object> crypto() throws IOException
```

Get the crypto configuration of the node.

#### Return Value

`Map<String, Object>`

### `status()`

```java
public Map<String, Object> status() throws IOException
```

Get the status of the node.

#### Return Value

`Map<String, Object>`

### `syncing()`

```java
public Map<String, Object> syncing() throws IOException
```

Get the syncing status of the node.

#### Return Value

`Map<String, Object>`

### `fees()` int

```java
public Map<String, Object> fees(int days) throws IOException
```

Get the fee statistics of the node over the given number of days.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | days | Yes | Number of days |

#### Return Value

`Map<String, Object>`

### `fees()`

```java
public Map<String, Object> fees() throws IOException
```

Get the fee statistics of the node over the default period.

#### Return Value

`Map<String, Object>`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Peers;
<!-- markdownlint-enable MD026 -->

### `param()`

```java
public Peers param(String name, Object value)
```

Set a query parameter for the next request.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the parameter |
| Object | value | Yes | Value of the parameter |

#### Return Value

`Peers`

### `all()`

```java
public Map<String, Object> all() throws IOException
```

List all peers. Uses the parameters set with `param()`.

#### Return Value

`Map<String, Object>`

### `show()`

```java
public Map<String, Object> show(String ip) throws IOException
```

Get a peer.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | ip | Yes | IP address of the peer |

#### Return Value

`Map<String, Object>`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Rounds;
<!-- markdownlint-enable MD026 -->

### `delegates()`

```java
public Map<String, Object> delegates(int id) throws IOException
```

List the delegates of a round.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | id | Yes | Number of the round |

#### Return Value

`Map<String, Object>`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Transactions;
<!-- markdownlint-enable MD026 -->

### `param()`

```java
public Transactions param(String name, Object value)
```

Set a query parameter for the next request.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the parameter |
| Object | value | Yes | Value of the parameter |

#### Return Value

`Transactions`

### `all()`

```java
public Map<String, Object> all() throws IOException
```

List all transactions. Uses the parameters set with `param()`.

#### Return Value

`Map<String, Object>`

### `create()`

```java
public Map<String, Object> create(List<Map<String, ?>> transactions) throws IOException
```

Broadcast signed transactions to the node.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| List | transactions | Yes | Transactions to broadcast, such as the result of `Transaction.toHashMap()` from the Crypto SDK |

#### Return Value

`Map<String, Object>`

### `show()`

```java
public Map<String, Object> show(String id) throws IOException
```

Get a transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | ID of the transaction |

#### Return Value

`Map<String, Object>`

### `allUnconfirmed()`

```java
public Map<String, Object> allUnconfirmed() throws IOException
```

List all unconfirmed transactions. Uses the parameters set with `param()`.

#### Return Value

`Map<String, Object>`

### `showUnconfirmed()`

```java
public Map<String, Object> showUnconfirmed(String id) throws IOException
```

Get an unconfirmed transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | ID of the transaction |

#### Return Value

`Map<String, Object>`

### `types()`

```java
public Map<String, Object> types() throws IOException
```

List the transaction types.

#### Return Value

`Map<String, Object>`

### `schemas()`

```java
public Map<String, Object> schemas() throws IOException
```

List the transaction schemas.

#### Return Value

`Map<String, Object>`

### `fees()`

```java
public Map<String, Object> fees() throws IOException
```

List the static transaction fees.

#### Return Value

`Map<String, Object>`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Votes;
<!-- markdownlint-enable MD026 -->

### `param()`

```java
public Votes param(String name, Object value)
```

Set a query parameter for the next request.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the parameter |
| Object | value | Yes | Value of the parameter |

#### Return Value

`Votes`

### `all()`

```java
public Map<String, Object> all() throws IOException
```

List all votes. Uses the parameters set with `param()`.

#### Return Value

`Map<String, Object>`

### `show()`

```java
public Map<String, Object> show(String id) throws IOException
```

Get a vote.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | ID of the vote transaction |

#### Return Value

`Map<String, Object>`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.client.api.Wallets;
<!-- markdownlint-enable MD026 -->

### `param()`

```java
public Wallets param(String name, Object value)
```

Set a query parameter for the next request.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | name | Yes | Name of the parameter |
| Object | value | Yes | Value of the parameter |

#### Return Value

`Wallets`

### `all()`

```java
public Map<String, Object> all() throws IOException
```

List all wallets. Uses the parameters set with `param()`.

#### Return Value

`Map<String, Object>`

### `top()`

```java
public Map<String, Object> top() throws IOException
```

List the wallets with the highest balance. Uses the parameters set with `param()`.

#### Return Value

`Map<String, Object>`

### `show()`

```java
public Map<String, Object> show(String id) throws IOException
```

Get a wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | Address, public key or username of the wallet |

#### Return Value

`Map<String, Object>`

### `transactions()`

```java
public Map<String, Object> transactions(String id) throws IOException
```

List all transactions of a wallet. Uses the parameters set with `param()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | Address, public key or username of the wallet |

#### Return Value

`Map<String, Object>`

### `sentTransactions()`

```java
public Map<String, Object> sentTransactions(String id) throws IOException
```

List the transactions sent by a wallet. Uses the parameters set with `param()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | Address, public key or username of the wallet |

#### Return Value

`Map<String, Object>`

### `receivedTransactions()`

```java
public Map<String, Object> receivedTransactions(String id) throws IOException
```

List the transactions received by a wallet. Uses the parameters set with `param()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | Address, public key or username of the wallet |

#### Return Value

`Map<String, Object>`

### `votes()`

```java
public Map<String, Object> votes(String id) throws IOException
```

List the votes of a wallet. Uses the parameters set with `param()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | Address, public key or username of the wallet |

#### Return Value

`Map<String, Object>`

### `locks()`

```java
public Map<String, Object> locks(String id) throws IOException
```

List the locks of a wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | id | Yes | Address, public key or username of the wallet |

#### Return Value

`Map<String, Object>`
