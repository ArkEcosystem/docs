---
title: Examples
---

# Examples

## Initialization

Set the network before building transactions or deriving addresses. The default network is Mainnet.

```java
import org.arkecosystem.crypto.configuration.Network;
import org.arkecosystem.crypto.networks.Devnet;

Network.set(new Devnet());
```

## Transactions

A transaction is an object specifying the transfer of funds from the sender's wallet to the recipient's. Each transaction must be signed by the sender's private key to prove authenticity and origin. After broadcasting through the [client SDK](/docs/sdk/java/client/examples), a transaction is permanently incorporated in the blockchain by a Delegate Node.

### Sign

The crypto SDK can sign a transaction using your passphrase (from which the private key is generated). Ensure you are familiar with [digital signatures](https://en.wikipedia.org/wiki/Digital_signature) before using the crypto SDKs.

To learn more about how sequential nonces work go to the following link: [Understanding Transaction Nonce](/docs/core/transactions/nonce)

#### Transfer

```java
import org.arkecosystem.crypto.transactions.builder.TransferBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

Transaction transaction = new TransferBuilder()
                .recipient("validAddress")
                .amount(100_000_000L) // amount of arktoshi we want to send
                .nonce(1)
                .vendorField("This is a transaction from Java")
                .sign("this is a top secret passphrase")
                .transaction;

>>> Transaction
```

#### MultiPayment

```java
import org.arkecosystem.crypto.transactions.builder.MultiPaymentBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

Transaction transaction = new MultiPaymentBuilder()
                .addPayment("validAddress", 100_000_000L)
                .addPayment("validAddress", 100_000_000L)
                .addPayment("validAddress", 100_000_000L)
                .nonce(1)
                .sign("this is a top secret passphrase")
                .transaction;

>>> Transaction
```

#### BLS Public Key Registration

Registers the BLS public key of a validator. Pass the BLS public key as 96 hex characters, or derive it from the validator passphrase with `newBlsPassphrase()`, which requires Java 11+ and the optional `foundation.icon:blst-java` package. When replacing a registered key, also pass the current key with `oldBlsPublicKey()` or `oldBlsPassphrase()`.

```java
import org.arkecosystem.crypto.transactions.builder.BlsPublicKeyRegistrationBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

Transaction transaction = new BlsPublicKeyRegistrationBuilder()
                .newBlsPublicKey("validBlsPublicKey")
                .nonce(1)
                .sign("this is a top secret passphrase")
                .transaction;

>>> Transaction
```

### Verify

```java
transaction.verify();

>>> boolean
```

### Serialize (AIP11)

> Serialization of a transaction object ensures it is compact and properly formatted to be incorporated in the ARK blockchain. If you are using the crypto SDK in combination with the public API SDK, you should not need to serialize manually.

```java
import org.arkecosystem.crypto.encoding.Hex;
import org.arkecosystem.crypto.transactions.Serializer;

byte[] bytes = Serializer.serialize(transaction);
String serializedHex = Hex.encode(bytes);

>>> String
```

### Deserialize (AIP11)

> A serialized transaction may be deserialized for inspection purposes. The public API does not return serialized transactions, so you should only need to deserialize in exceptional circumstances.

```java
import org.arkecosystem.crypto.transactions.Deserializer;
import org.arkecosystem.crypto.transactions.types.Transaction;

Transaction transaction = new Deserializer("serialized-hex").deserialize();

>>> Transaction
```

## Message

The crypto SDK not only supports transactions but can also work with other arbitrary data (expressed as strings).

### Sign

> Signing a string works much like signing a transaction: in most implementations, the message is hashed, and the resulting hash is signed using the `private key` or `passphrase`.

```java
import org.arkecosystem.crypto.utils.Message;

Message message = Message.sign("Hello World", "this is a top secret passphrase");

>>> Message
```

### Verify

> A message's signature can easily be verified by hash, without the private key that signed the message, by using the `verify` method.

```java
import org.arkecosystem.crypto.utils.Message;

Message message = Message.sign("Hello World", "this is a top secret passphrase");
message.verify();

>>> boolean
```

## Identities

> The identities classes allow for the creation and inspection of keys from `passphrases`. Here you find vital functions when creating transactions and managing wallets.

### Derive the Address from a Passphrase

```java
import org.arkecosystem.crypto.identities.Address;

Address.fromPassphrase("this is a top secret passphrase");

>>> String
```

### Derive the Address from a Public Key

```java
import org.arkecosystem.crypto.identities.Address;

Address.fromPublicKey("validPublicKey");

>>> String
```

### Derive the Address from a Private Key

```java
import org.arkecosystem.crypto.identities.Address;
import org.arkecosystem.crypto.identities.PrivateKey;

Address.fromPrivateKey(PrivateKey.fromHex("validPrivateKey"));

>>> String
```

### Validate an Address

```java
import org.arkecosystem.crypto.identities.Address;

Address.validate("validAddress");

>>> Boolean
```

## Private Key

> As the name implies, private keys and passphrases are to remain private. Never store these unencrypted and minimize access to these secrets

Private keys are returned as a bitcoinj `org.bitcoinj.crypto.ECKey`.

### Derive the Private Key from a Passphrase

```java
import org.arkecosystem.crypto.identities.PrivateKey;
import org.bitcoinj.crypto.ECKey;

ECKey privateKey = PrivateKey.fromPassphrase("this is a top secret passphrase");
privateKey.getPrivateKeyAsHex();

>>> String
```

### Derive the Private Key Instance Object from a Hexadecimal Encoded String

```java
import org.arkecosystem.crypto.identities.PrivateKey;
import org.bitcoinj.crypto.ECKey;

ECKey privateKey = PrivateKey.fromHex("validHexString");

>>> ECKey
```

### Derive the Private Key from a WIF

```java
This function has not been implemented in this client library.
```

## Public Key

> Public Keys may be freely shared, and are included in transaction objects to validate the authenticity.

### Derive the Public Key from a Passphrase

```java
import org.arkecosystem.crypto.identities.PublicKey;

PublicKey.fromPassphrase("this is a top secret passphrase");

>>> String
```

### Derive the Public Key Instance Object from a Hexadecimal Encoded String

```java
This function has not been implemented in this client library.
```

### Validate a Public Key

```java
This function has not been implemented in this client library.
```

## BLS Public Key

Derives the BLS public key that Mainsail derives for a validator passphrase. The passphrase must be a 12, 15, 18, 21 or 24 word mnemonic. Requires Java 11+ and the optional `foundation.icon:blst-java` package, otherwise an `UnsupportedOperationException` is thrown.

### Derive the BLS Public Key from a Passphrase

```java
import org.arkecosystem.crypto.identities.BlsPublicKey;

String validatorMnemonic = "..."; // the 12 to 24 word validator passphrase
BlsPublicKey.fromPassphrase(validatorMnemonic);

>>> String
```

## WIF

> The WIF should remain secret, just like your `passphrase` and `private key`.

### Derive the WIF from a Passphrase

```java
import org.arkecosystem.crypto.identities.WIF;

WIF.fromPassphrase("this is a top secret passphrase");

>>> String
```
