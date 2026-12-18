---
title: API Documentation
---

# API Documentation

Private keys are represented by the bitcoinj `org.bitcoinj.crypto.ECKey` class.

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.configuration.Network;
<!-- markdownlint-enable MD026 -->

### `set()`

```java
public static void set(INetwork network)
```

Set the network to use in the crypto library.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| INetwork | network | Yes | `Mainnet`, `Devnet`, `Testnet` or a custom `INetwork` implementation |

#### Return Value

`void`

### `get()`

```java
public static INetwork get()
```

Get the selected network. The default network is Mainnet.

#### Return Value

`INetwork`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.encoding.Base58;
<!-- markdownlint-enable MD026 -->

### `encode()`

```java
public static String encode(byte[] value)
```

Encode bytes as Base58.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| byte[] | value | Yes | Bytes to encode |

#### Return Value

`String`

### `encodeChecked()`

```java
public static String encodeChecked(byte[] value)
```

Encode bytes as Base58 with a checksum.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| byte[] | value | Yes | Bytes to encode |

#### Return Value

`String`

### `decode()`

```java
public static byte[] decode(String value)
```

Decode a Base58 string.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | value | Yes | Base58 string |

#### Return Value

`byte[]`

### `decodeChecked()`

```java
public static byte[] decodeChecked(String value)
```

Decode a Base58 string with a checksum and verify the checksum.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | value | Yes | Base58 string |

#### Return Value

`byte[]`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.encoding.Hex;
<!-- markdownlint-enable MD026 -->

### `encode()`

```java
public static String encode(byte[] value)
```

Encode bytes as a lowercase hex string.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| byte[] | value | Yes | Bytes to encode |

#### Return Value

`String`

### `decode()`

```java
public static byte[] decode(String value)
```

Decode a hex string.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | value | Yes | Hex string |

#### Return Value

`byte[]`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.enums.CoreTransactionTypes;
<!-- markdownlint-enable MD026 -->

The transaction types of the core type group.

| Name | Value |
| :--- | :--- |
| TRANSFER | 0 |
| SECOND_SIGNATURE_REGISTRATION | 1 |
| DELEGATE_REGISTRATION | 2 |
| VOTE | 3 |
| MULTI_SIGNATURE_REGISTRATION | 4 |
| IPFS | 5 |
| MULTI_PAYMENT | 6 |
| DELEGATE_RESIGNATION | 7 |
| BLS_PUBLIC_KEY_REGISTRATION | 11 |

### `getValue()`

```java
public int getValue()
```

Get the value of the transaction type.

#### Return Value

`int`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.enums.Fees;
<!-- markdownlint-enable MD026 -->

The default fees in arktoshi that the builders use for each transaction type.

| Name | Value |
| :--- | :--- |
| TRANSFER | 10000000 |
| SECOND_SIGNATURE_REGISTRATION | 500000000 |
| DELEGATE_REGISTRATION | 2500000000 |
| VOTE | 100000000 |
| MULTI_SIGNATURE_REGISTRATION | 500000000 |
| IPFS | 500000000 |
| MULTI_PAYMENT | 10000000 |
| DELEGATE_RESIGNATION | 2500000000 |
| BLS_PUBLIC_KEY_REGISTRATION | 500000000 |

### `getValue()`

```java
public Long getValue()
```

Get the value of the fee.

#### Return Value

`Long`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.enums.TransactionTypeGroup;
<!-- markdownlint-enable MD026 -->

| Name | Value |
| :--- | :--- |
| TEST | 0 |
| CORE | 1 |
| RESERVED | 1000 |

### `getValue()`

```java
public int getValue()
```

Get the value of the type group.

#### Return Value

`int`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.identities.Address;
<!-- markdownlint-enable MD026 -->

### `fromPublicKey()` (string, integer)

```java
public static String fromPublicKey(String publicKey, Integer networkVersion)
```

Derive the address from the given public key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | publicKey | Yes | Public key |
| Integer | networkVersion | Yes | Version of the network, the selected network is used when `null` |

#### Return Value

`String`

### `fromPublicKey()` string

```java
public static String fromPublicKey(String publicKey)
```

Derive the address from the given public key for the selected network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | publicKey | Yes | Public key |

#### Return Value

`String`

### `fromPrivateKey()` (eckey, integer)

```java
public static String fromPrivateKey(ECKey privateKey, Integer networkVersion)
```

Derive the address from the given private key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| ECKey | privateKey | Yes | Private key |
| Integer | networkVersion | Yes | Version of the network, the selected network is used when `null` |

#### Return Value

`String`

### `fromPrivateKey()` eckey

```java
public static String fromPrivateKey(ECKey privateKey)
```

Derive the address from the given private key for the selected network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| ECKey | privateKey | Yes | Private key |

#### Return Value

`String`

### `fromPassphrase()` (string, integer)

```java
public static String fromPassphrase(String passphrase, Integer networkVersion)
```

Derive the address from the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Passphrase |
| Integer | networkVersion | Yes | Version of the network, the selected network is used when `null` |

#### Return Value

`String`

### `fromPassphrase()` string

```java
public static String fromPassphrase(String passphrase)
```

Derive the address from the given passphrase for the selected network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Passphrase |

#### Return Value

`String`

### `validate()` (string, integer)

```java
public static Boolean validate(String address, Integer networkVersion)
```

Validate that the given address belongs to the network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | address | Yes | Address to validate |
| Integer | networkVersion | Yes | Version of the network, the selected network is used when `null` |

#### Return Value

`Boolean`

### `validate()` string

```java
public static Boolean validate(String address)
```

Validate that the given address belongs to the selected network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | address | Yes | Address to validate |

#### Return Value

`Boolean`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.identities.BlsPublicKey;
<!-- markdownlint-enable MD026 -->

### `fromPassphrase()`

```java
public static String fromPassphrase(String passphrase)
```

Derive the BLS public key that Mainsail derives for a validator passphrase, as a 96 character hex string.

Requires Java 11 or newer and the optional `foundation.icon:blst-java` package. Throws an `UnsupportedOperationException` when the package is missing or cannot be loaded, and an `IllegalArgumentException` when the passphrase is not a 12, 15, 18, 21 or 24 word mnemonic.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Validator passphrase |

#### Return Value

`String`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.identities.PrivateKey;
<!-- markdownlint-enable MD026 -->

### `fromPassphrase()`

```java
public static ECKey fromPassphrase(String passphrase)
```

Derive the private key for the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Passphrase |

#### Return Value

`org.bitcoinj.crypto.ECKey`

### `fromHex()`

```java
public static ECKey fromHex(String privateKey)
```

Create a private key instance from a hex string.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | privateKey | Yes | Hex string |

#### Return Value

`org.bitcoinj.crypto.ECKey`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.identities.PublicKey;
<!-- markdownlint-enable MD026 -->

### `fromPassphrase()`

```java
public static String fromPassphrase(String passphrase)
```

Derive the public key from the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Passphrase |

#### Return Value

`String`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.identities.WIF;
<!-- markdownlint-enable MD026 -->

### `fromPassphrase()`

```java
public static String fromPassphrase(String passphrase) throws IOException
```

Derive the WIF from the given passphrase for the selected network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Passphrase |

#### Return Value

`String`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.networks.INetwork;
<!-- markdownlint-enable MD026 -->

Implemented by `Mainnet`, `Devnet` and `Testnet`.

| Network | `version()` | `wif()` | `epoch()` |
| :--- | :--- | :--- | :--- |
| Mainnet | 23 | 170 | 2017-03-21 13:00:00 |
| Devnet | 30 | 170 | 2017-03-21 13:00:00 |
| Testnet | 23 | 186 | 2017-03-21 13:00:00 |

### `version()`

```java
int version()
```

Get the address version of the network.

#### Return Value

`int`

### `wif()`

```java
int wif()
```

Get the WIF version of the network.

#### Return Value

`int`

### `epoch()`

```java
String epoch()
```

Get the start time of the network in UTC, formatted as `yyyy-MM-dd HH:mm:ss`.

#### Return Value

`String`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.builder.AbstractTransactionBuilder;
<!-- markdownlint-enable MD026 -->

The base of all transaction builders. A new builder sets the version to `2`, the network to the selected network, the nonce to `0` and the fee to the default fee of its transaction type. The built transaction is available in the public `transaction` field.

### `version()`

```java
public TBuilder version(int version)
```

Set the version of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | version | Yes | Version of the transaction |

#### Return Value

`TBuilder`

### `nonce()`

```java
public TBuilder nonce(long nonce)
```

Set the nonce of the transaction. To see how sequential nonces work, check this guide [Understanding Transaction Nonce](/docs/core/transactions/nonce).

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| long | nonce | Yes | Sequential nonce of the transaction |

#### Return Value

`TBuilder`

### `network()`

```java
public TBuilder network(int network)
```

Set the network of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | network | Yes | Version of the network |

#### Return Value

`TBuilder`

### `fee()`

```java
public TBuilder fee(long fee)
```

Set the fee of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| long | fee | Yes | Fee in arktoshi |

#### Return Value

`TBuilder`

### `amount()`

```java
public TBuilder amount(long amount)
```

Set the amount of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| long | amount | Yes | Amount in arktoshi |

#### Return Value

`TBuilder`

### `sign()`

```java
public TBuilder sign(String passphrase)
```

Sign the transaction with the given passphrase and compute its ID.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Passphrase of the sender |

#### Return Value

`TBuilder`

### `secondSign()`

```java
public TBuilder secondSign(String passphrase)
```

Add a second signature with the given second passphrase and compute the ID of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Second passphrase of the sender |

#### Return Value

`TBuilder`

### `multiSign()`

```java
public TBuilder multiSign(String passphrase, int index)
```

Add a multi signature with the given passphrase and compute the ID of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Passphrase of a participant |
| int | index | Yes | Index of the participant's public key in the multi signature |

#### Return Value

`TBuilder`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.builder.BlsPublicKeyRegistrationBuilder;
<!-- markdownlint-enable MD026 -->

Builds a BLS Public Key Registration transaction. BLS public keys are 96 hex characters and may be prefixed with `0x`. An `IllegalArgumentException` is thrown for an invalid key.

### `newBlsPublicKey()`

```java
public BlsPublicKeyRegistrationBuilder newBlsPublicKey(String newBlsPublicKey)
```

Set the BLS public key to register.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | newBlsPublicKey | Yes | BLS public key |

#### Return Value

`BlsPublicKeyRegistrationBuilder`

### `oldBlsPublicKey()`

```java
public BlsPublicKeyRegistrationBuilder oldBlsPublicKey(String oldBlsPublicKey)
```

Set the currently registered BLS public key, required when replacing it.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | oldBlsPublicKey | Yes | Registered BLS public key |

#### Return Value

`BlsPublicKeyRegistrationBuilder`

### `newBlsPassphrase()`

```java
public BlsPublicKeyRegistrationBuilder newBlsPassphrase(String passphrase)
```

Set the BLS public key to register, derived from a validator passphrase with `BlsPublicKey.fromPassphrase()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Validator passphrase |

#### Return Value

`BlsPublicKeyRegistrationBuilder`

### `oldBlsPassphrase()`

```java
public BlsPublicKeyRegistrationBuilder oldBlsPassphrase(String passphrase)
```

Set the currently registered BLS public key, derived from the previous validator passphrase with `BlsPublicKey.fromPassphrase()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Previous validator passphrase |

#### Return Value

`BlsPublicKeyRegistrationBuilder`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.builder.DelegateRegistrationBuilder;
<!-- markdownlint-enable MD026 -->

### `username()`

```java
public DelegateRegistrationBuilder username(String username)
```

Set the username to register.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | username | Yes | Username |

#### Return Value

`DelegateRegistrationBuilder`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.builder.DelegateResignationBuilder;
<!-- markdownlint-enable MD026 -->

Builds a Delegate Resignation transaction. It has no methods besides those of `AbstractTransactionBuilder`.

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.builder.IpfsBuilder;
<!-- markdownlint-enable MD026 -->

### `ipfsAsset()`

```java
public IpfsBuilder ipfsAsset(String ipfsAsset)
```

Set the IPFS hash.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | ipfsAsset | Yes | IPFS hash |

#### Return Value

`IpfsBuilder`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.builder.MultiPaymentBuilder;
<!-- markdownlint-enable MD026 -->

### `addPayment()`

```java
public MultiPaymentBuilder addPayment(String recipientId, long amount)
```

Add a payment. A multi payment holds at most 64 payments.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | recipientId | Yes | Address of the recipient |
| long | amount | Yes | Amount in arktoshi |

#### Return Value

`MultiPaymentBuilder`

### `vendorField()`

```java
public MultiPaymentBuilder vendorField(String vendorField)
```

Set the vendor field.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | vendorField | Yes | Vendor field, at most 255 bytes |

#### Return Value

`MultiPaymentBuilder`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.builder.MultiSignatureRegistrationBuilder;
<!-- markdownlint-enable MD026 -->

### `min()` int

```java
public MultiSignatureRegistrationBuilder min(int min)
```

Set the minimum number of signatures.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | min | Yes | Minimum number of signatures |

#### Return Value

`MultiSignatureRegistrationBuilder`

### `min()` byte

```java
public MultiSignatureRegistrationBuilder min(byte min)
```

Set the minimum number of signatures.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| byte | min | Yes | Minimum number of signatures |

#### Return Value

`MultiSignatureRegistrationBuilder`

### `publicKeys()`

```java
public MultiSignatureRegistrationBuilder publicKeys(List<String> publicKeys)
```

Set the public keys of the participants. Also sets the fee to the default fee multiplied by the number of participants plus one.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| List<String> | publicKeys | Yes | Public keys of the participants |

#### Return Value

`MultiSignatureRegistrationBuilder`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.builder.SecondSignatureRegistrationBuilder;
<!-- markdownlint-enable MD026 -->

### `signature()`

```java
public SecondSignatureRegistrationBuilder signature(String signature)
```

Set the second passphrase to register.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | signature | Yes | Second passphrase |

#### Return Value

`SecondSignatureRegistrationBuilder`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.builder.TransferBuilder;
<!-- markdownlint-enable MD026 -->

### `recipient()`

```java
public TransferBuilder recipient(String recipientId)
```

Set the recipient.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | recipientId | Yes | Address of the recipient |

#### Return Value

`TransferBuilder`

### `amount()`

```java
public TransferBuilder amount(long amount)
```

Set the amount to send.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| long | amount | Yes | Amount in arktoshi |

#### Return Value

`TransferBuilder`

### `expiration()`

```java
public TransferBuilder expiration(int expiration)
```

Set the block height after which the transaction expires.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | expiration | Yes | Block height |

#### Return Value

`TransferBuilder`

### `vendorField()`

```java
public TransferBuilder vendorField(String vendorField)
```

Set the vendor field.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | vendorField | Yes | Vendor field, at most 255 bytes |

#### Return Value

`TransferBuilder`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.builder.VoteBuilder;
<!-- markdownlint-enable MD026 -->

### `addVote()`

```java
public VoteBuilder addVote(String vote)
```

Add a vote. Prefix the delegate public key with `+` to vote and with `-` to unvote.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | vote | Yes | Prefixed public key of the delegate |

#### Return Value

`VoteBuilder`

### `addVotes()`

```java
public VoteBuilder addVotes(List votes)
```

Set the votes, replacing any votes added before.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| List | votes | Yes | Prefixed public keys of the delegates |

#### Return Value

`VoteBuilder`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.Deserializer;
<!-- markdownlint-enable MD026 -->

### `Deserializer()`

```java
public Deserializer(String serialized)
```

Create a new deserializer.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | serialized | Yes | Serialized transaction as hex |

### `deserialize()`

```java
public Transaction deserialize()
```

Deserialize the transaction and compute its ID.

#### Return Value

`Transaction`

### `setNewTransactionType()`

```java
public void setNewTransactionType(Transaction transaction)
```

Register a custom transaction type, so it can be deserialized.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Transaction | transaction | Yes | Instance of the custom transaction type |

#### Return Value

`void`

### `hasTransactionType()`

```java
public boolean hasTransactionType(int typeGroup, int type)
```

Check if a transaction type can be deserialized.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | typeGroup | Yes | Type group of the transaction |
| int | type | Yes | Type of the transaction |

#### Return Value

`boolean`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.Serializer;
<!-- markdownlint-enable MD026 -->

### `serialize()`

```java
public static byte[] serialize(Transaction transaction)
```

Serialize the transaction, including its signatures.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Transaction | transaction | Yes | Transaction to serialize |

#### Return Value

`byte[]`

### `serialize()` with options

```java
public static byte[] serialize(Transaction transaction, boolean skipSignature, boolean skipSecondSignature, boolean skipMultiSignature)
```

Serialize the transaction, optionally without its signatures.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Transaction | transaction | Yes | Transaction to serialize |
| boolean | skipSignature | Yes | Leave out the signature |
| boolean | skipSecondSignature | Yes | Leave out the second signature |
| boolean | skipMultiSignature | Yes | Leave out the multi signatures |

#### Return Value

`byte[]`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.transactions.types.Transaction;
<!-- markdownlint-enable MD026 -->

The base of all transaction types: `Transfer`, `SecondSignatureRegistration`, `DelegateRegistration`, `Vote`, `MultiSignatureRegistration`, `Ipfs`, `MultiPayment`, `DelegateResignation` and `BlsPublicKeyRegistration`. Its data is available in public fields, such as `id`, `nonce`, `fee`, `amount`, `recipientId`, `vendorField`, `senderPublicKey`, `signature` and `asset`.

### `computeId()`

```java
public void computeId()
```

Compute the ID of the transaction and store it in the `id` field.

#### Return Value

`void`

### `getId()`

```java
public String getId()
```

Compute the ID of the transaction.

#### Return Value

`String`

### `sign()`

```java
public Transaction sign(String passphrase)
```

Sign the transaction with the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Passphrase of the sender |

#### Return Value

`Transaction`

### `secondSign()`

```java
public Transaction secondSign(String passphrase)
```

Add a second signature with the given second passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Second passphrase of the sender |

#### Return Value

`Transaction`

### `multiSign()`

```java
public Transaction multiSign(String passphrase, int index)
```

Add a multi signature with the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | passphrase | Yes | Passphrase of a participant |
| int | index | Yes | Index of the participant's public key in the multi signature |

#### Return Value

`Transaction`

### `verify()`

```java
public boolean verify()
```

Verify the signature of the transaction.

#### Return Value

`boolean`

### `secondVerify()`

```java
public boolean secondVerify(String secondPublicKey)
```

Verify the second signature of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | secondPublicKey | Yes | Second public key of the sender |

#### Return Value

`boolean`

### `multiVerify()`

```java
public boolean multiVerify(int min, List<String> publicKeys)
```

Verify that the transaction holds at least `min` valid multi signatures.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | min | Yes | Minimum number of signatures |
| List<String> | publicKeys | Yes | Public keys of the participants |

#### Return Value

`boolean`

### `toHashMap()`

```java
public HashMap toHashMap()
```

Convert the transaction to a map, ready to broadcast with the [Client SDK](/docs/sdk/java/client/api-documentation).

#### Return Value

`HashMap`

### `toJson()`

```java
public String toJson()
```

Convert the transaction to JSON.

#### Return Value

`String`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.utils.Message;
<!-- markdownlint-enable MD026 -->

### `Message()`

```java
public Message(String publickey, String signature, String message)
```

Create a new message instance.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | publickey | Yes | Public key of the signer |
| String | signature | Yes | Signature |
| String | message | Yes | Message |

### `sign()`

```java
public static Message sign(String message, String passphrase)
```

Sign a message with the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| String | message | Yes | Message |
| String | passphrase | Yes | Passphrase |

#### Return Value

`Message`

### `verify()`

```java
public boolean verify()
```

Verify the signature of the message.

#### Return Value

`boolean`

### `toMap()`

```java
public Map toMap()
```

Convert the message to a map.

#### Return Value

`Map`

### `toJson()`

```java
public String toJson()
```

Convert the message to JSON.

#### Return Value

`String`

### `getMessage()`

```java
public String getMessage()
```

Get the message.

#### Return Value

`String`

### `getPublickey()`

```java
public String getPublickey()
```

Get the public key of the signer.

#### Return Value

`String`

### `getSignature()`

```java
public String getSignature()
```

Get the signature.

#### Return Value

`String`

<!-- markdownlint-disable MD026 -->
## org.arkecosystem.crypto.utils.Slot;
<!-- markdownlint-enable MD026 -->

### `time()`

```java
public static int time()
```

Get the number of seconds since the start of the selected network.

#### Return Value

`int`

### `epoch()`

```java
public static long epoch()
```

Get the start time of the selected network in milliseconds since the Unix epoch.

#### Return Value

`long`
