---
title: Examples
---

# Examples

## Initialization

Set the network before building transactions or deriving addresses. The default network is Devnet.

```go
package main

import (
    "github.com/arkEcosystem/go-crypto/v3/crypto"
)

func main() {
    crypto.SetNetwork(crypto.NETWORKS_MAINNET)
}
```

## Transactions

A transaction is an object specifying the transfer of funds from the sender's wallet to the recipient's. Each transaction must be signed by the sender's private key to prove authenticity and origin. After broadcasting through the [client SDK](/docs/sdk/go/client/examples), a transaction is permanently incorporated in the blockchain by a Delegate Node.

### Sign

The crypto SDK can sign a transaction using your passphrase (from which the private key is generated). Ensure you are familiar with [digital signatures](https://en.wikipedia.org/wiki/Digital_signature) before using the crypto SDKs.

The builders set the fee, network and timestamp of the transaction, sign it and set its id. Transactions are signed with Schnorr signatures by default.

To learn more about how sequential nonces work go to the following link: [Understanding Transaction Nonce](/docs/core/transactions/nonce)

#### Transfer

```go
transaction := crypto.BuildTransfer(
    &crypto.Transaction{
        Amount:      crypto.FlexToshi(100000000), // amount of arktoshi we want to send
        Nonce:       1,
        RecipientId: "validAddress",
        VendorField: "This is a transaction from Go",
    },
    "this is a top secret passphrase",
    "", // second passphrase, if the wallet has one
)

>>> *Transaction
```

#### MultiPayment

```go
transaction := crypto.BuildMultiPayment(
    &crypto.Transaction{
        Asset: &crypto.TransactionAsset{
            Payments: []*crypto.MultiPaymentAsset{
                {Amount: crypto.FlexToshi(100000000), RecipientId: "validAddress"},
                {Amount: crypto.FlexToshi(100000000), RecipientId: "validAddress"},
            },
        },
        Nonce: 1,
    },
    "this is a top secret passphrase",
    "",
)

>>> *Transaction
```

#### Vote

```go
transaction := crypto.BuildVote(
    &crypto.Transaction{
        Asset: &crypto.TransactionAsset{
            // prefix the public key of the delegate with "+" to vote or "-" to unvote
            Votes: []string{"+validPublicKey"},
        },
        Nonce: 1,
    },
    "this is a top secret passphrase",
    "",
)

>>> *Transaction
```

### Verify

```go
verified, err := transaction.Verify()

>>> (bool, error)
```

### Convert to JSON

> The JSON representation of a transaction contains all of its fields, including its signature and id.

```go
transactionJson, err := transaction.ToJson()

>>> (string, error)
```

### Deserialize (AIP11)

> A serialized transaction may be deserialized for inspection purposes. The public API does not return serialized transactions, so you should only need to deserialize in exceptional circumstances.

```go
transaction := crypto.DeserializeTransaction("serializedHex")

>>> *Transaction
```

## Message

The crypto SDK not only supports transactions but can also work with other arbitrary data (expressed as strings).

### Sign

> Signing a string works much like signing a transaction: in most implementations, the message is hashed, and the resulting hash is signed using the `private key` or `passphrase`.

```go
message, err := crypto.SignMessage("Hello World", "this is a top secret passphrase")

>>> (*Message, error)
```

### Verify

> A message's signature can easily be verified by hash, without the private key that signed the message, by using the `Verify()` method.

```go
message, _ := crypto.SignMessage("Hello World", "this is a top secret passphrase")
verified, err := message.Verify()

>>> (bool, error)
```

## Identities

> The identities functions allow for the creation and inspection of keyPairs from `passphrases`. Here you find vital functions when creating transactions and managing wallets.

### Derive the Address from a Passphrase

```go
address, err := crypto.AddressFromPassphrase("this is a top secret passphrase")

>>> (string, error)
```

### Derive the Address from a Public Key

```go
publicKey, _ := crypto.PublicKeyFromPassphrase("this is a top secret passphrase")
address := publicKey.ToAddress()

>>> string
```

### Derive the Address from a Private Key

```go
privateKey, _ := crypto.PrivateKeyFromPassphrase("this is a top secret passphrase")
address := privateKey.ToAddress()

>>> string
```

### Validate an Address

```go
valid, err := crypto.ValidateAddress("validAddress")

>>> (bool, error)
```

## Private Key

> As the name implies, private keys and passphrases are to remain private. Never store these unencrypted and minimize access to these secrets

### Derive the Private Key from a Passphrase

```go
privateKey, err := crypto.PrivateKeyFromPassphrase("this is a top secret passphrase")

>>> (*PrivateKey, error)
```

### Derive the Private Key Instance Object from a Hexadecimal Encoded String

```go
privateKey, err := crypto.PrivateKeyFromHex("validHexString")

>>> (*PrivateKey, error)
```

### Derive the Private Key from a WIF

This function has not been implemented in this library.

## Public Key

> Public Keys may be freely shared, and are included in transaction objects to validate the authenticity.

### Derive the Public Key from a Passphrase

```go
publicKey, err := crypto.PublicKeyFromPassphrase("this is a top secret passphrase")

>>> (*PublicKey, error)
```

### Derive the Public Key Instance Object from a Hexadecimal Encoded String

```go
publicKey, err := crypto.PublicKeyFromHex("validHexString")

>>> (*PublicKey, error)
```

### Validate a Public Key

There is no dedicated function to validate a public key. `PublicKeyFromBytes()` and `PublicKeyFromHex()` return an error if the given bytes are not a valid public key.

## WIF

> The WIF should remain secret, just like your `passphrase` and `private key`.

### Derive the WIF from a Passphrase

```go
privateKey, _ := crypto.PrivateKeyFromPassphrase("this is a top secret passphrase")
wif := privateKey.ToWif()

>>> string
```
