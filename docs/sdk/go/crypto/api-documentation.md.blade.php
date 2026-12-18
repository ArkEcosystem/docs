---
title: API Documentation
---

# API Documentation

All examples import the package as `crypto`:

```go
import "github.com/arkEcosystem/go-crypto/v3/crypto"
```

<x-alert type="info">
Functions that take hex strings, such as `PrivateKeyFromHex()`, `PublicKeyFromHex()` and `DeserializeTransaction()`, decode them with `HexDecode()`, which stops the program with `log.Fatal` if a string is not valid hex. Validate hex strings from untrusted sources before passing them on.
</x-alert>

## crypto.configuration

The package uses the Devnet network until another network is set with `SetNetwork()`. The available networks are `NETWORKS_MAINNET`, `NETWORKS_DEVNET` and `NETWORKS_TESTNET`.

Transactions are signed with Schnorr signatures by default. To sign with ECDSA instead, set `CONFIG_SIGNATURE_TYPE` to `SIGNATURE_TYPE_ECDSA`:

```go
crypto.CONFIG_SIGNATURE_TYPE = crypto.SIGNATURE_TYPE_ECDSA
```

### `SetNetwork()`

```go
func SetNetwork(network *Network)
```

Set the network to use in the crypto package.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*Network | network | Yes | `NETWORKS_MAINNET`, `NETWORKS_DEVNET` or `NETWORKS_TESTNET` |

### `GetNetwork()`

```go
func GetNetwork() *Network
```

Get the configured network. Returns `NETWORKS_DEVNET` when no network is set.

#### Return Value

`*Network`

### `GetFee()`

```go
func GetFee(transactionType uint16) FlexToshi
```

Get the configured fee of the given transaction type.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| uint16 | transactionType | Yes | Transaction type, such as `TRANSACTION_TYPES.Transfer` |

#### Return Value

`FlexToshi`

### `SetFee()`

```go
func SetFee(transactionType uint16, value FlexToshi)
```

Set the fee of the given transaction type. The builders use this fee for transactions that do not set a `Fee`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| uint16 | transactionType | Yes | Transaction type, such as `TRANSACTION_TYPES.Transfer` |
| FlexToshi | value | Yes | Fee in arktoshi |

## crypto.address

### `AddressFromPassphrase()`

```go
func AddressFromPassphrase(passphrase string) (string, error)
```

Derive the address of the given passphrase on the configured network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Passphrase |

#### Return Value

`(string, error)`

### `ValidateAddress()`

```go
func ValidateAddress(address string) (bool, error)
```

Validate the given address. Returns an error if the address is not valid Base58Check or does not belong to the configured network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | address | Yes | Address |

#### Return Value

`(bool, error)`

## crypto.private_key

`PrivateKey` embeds a `*secp256k1.PrivateKey` from `github.com/decred/dcrd/dcrec/secp256k1/v4` and holds its `PublicKey`.

### `PrivateKeyFromPassphrase()`

```go
func PrivateKeyFromPassphrase(passphrase string) (*PrivateKey, error)
```

Derive the private key of the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Passphrase |

#### Return Value

`(*PrivateKey, error)`

### `PrivateKeyFromHex()`

```go
func PrivateKeyFromHex(privateKeyHex string) (*PrivateKey, error)
```

Create a private key from a hex string.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | privateKeyHex | Yes | Private key as hex |

#### Return Value

`(*PrivateKey, error)`

### `PrivateKeyFromBytes()`

```go
func PrivateKeyFromBytes(bytes []byte) *PrivateKey
```

Create a private key from bytes.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \[\]byte | bytes | Yes | Private key bytes |

#### Return Value

`*PrivateKey`

### `ToHex()`

```go
func (privateKey *PrivateKey) ToHex() string
```

Convert the private key to a hex string.

#### Return Value

`string`

### `ToAddress()`

```go
func (privateKey *PrivateKey) ToAddress() string
```

Derive the address of the private key.

#### Return Value

`string`

### `ToWif()`

```go
func (privateKey *PrivateKey) ToWif() string
```

Convert the private key to WIF.

#### Return Value

`string`

### `Sign()`

```go
func (privateKey *PrivateKey) Sign(hash []byte) ([]byte, error)
```

Sign the given hash with the signature type set in `CONFIG_SIGNATURE_TYPE`, which is Schnorr by default.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \[\]byte | hash | Yes | Hash to sign |

#### Return Value

`([]byte, error)`

### `SignECDSA()`

```go
func (privateKey *PrivateKey) SignECDSA(hash []byte) ([]byte, error)
```

Sign the given hash with ECDSA. Returns a DER encoded signature.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \[\]byte | hash | Yes | Hash to sign |

#### Return Value

`([]byte, error)`

### `SignSchnorr()`

```go
func (privateKey *PrivateKey) SignSchnorr(hash []byte) ([]byte, error)
```

Sign the given hash with Schnorr. Returns a 64 byte signature.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \[\]byte | hash | Yes | 32 byte hash to sign |

#### Return Value

`([]byte, error)`

## crypto.public_key

`PublicKey` embeds a `*secp256k1.PublicKey` from `github.com/decred/dcrd/dcrec/secp256k1/v4` and holds the `Network` that was configured when the key was created. Its address is derived for that network.

### `PublicKeyFromPassphrase()`

```go
func PublicKeyFromPassphrase(passphrase string) (*PublicKey, error)
```

Derive the public key of the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Passphrase |

#### Return Value

`(*PublicKey, error)`

### `PublicKeyFromHex()`

```go
func PublicKeyFromHex(publicKeyHex string) (*PublicKey, error)
```

Create a public key from a hex string. Returns an error if the bytes are not a valid public key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | publicKeyHex | Yes | Public key as hex |

#### Return Value

`(*PublicKey, error)`

### `PublicKeyFromBytes()`

```go
func PublicKeyFromBytes(bytes []byte) (*PublicKey, error)
```

Create a public key from bytes, in compressed or uncompressed format. Returns an error if the bytes are not a valid public key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \[\]byte | bytes | Yes | Public key bytes |

#### Return Value

`(*PublicKey, error)`

### `ToHex()`

```go
func (publicKey *PublicKey) ToHex() string
```

Convert the public key to a hex string.

#### Return Value

`string`

### `ToAddress()`

```go
func (publicKey *PublicKey) ToAddress() string
```

Derive the address of the public key.

#### Return Value

`string`

### `Serialize()`

```go
func (publicKey *PublicKey) Serialize() []byte
```

Serialize the public key, in the format it was created from. Public keys derived from a passphrase or private key are compressed.

#### Return Value

`[]byte`

### `AddressBytes()`

```go
func (publicKey *PublicKey) AddressBytes() []byte
```

Get the RIPEMD160 hash of the serialized public key, which the address is derived from.

#### Return Value

`[]byte`

### `Verify()`

```go
func (publicKey *PublicKey) Verify(signature []byte, data []byte) (bool, error)
```

Verify a signature of the given hash. Verifies a Schnorr signature or an ECDSA signature depending on the length of the signature.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \[\]byte | signature | Yes | Signature |
| \[\]byte | data | Yes | Hash that was signed |

#### Return Value

`(bool, error)`

### `VerifyECDSA()`

```go
func (publicKey *PublicKey) VerifyECDSA(signature []byte, data []byte) (bool, error)
```

Verify an ECDSA signature of the given hash. Returns an error if the signature is not strictly DER encoded.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \[\]byte | signature | Yes | DER encoded signature |
| \[\]byte | data | Yes | Hash that was signed |

#### Return Value

`(bool, error)`

### `VerifySchnorr()`

```go
func (publicKey *PublicKey) VerifySchnorr(signature []byte, hash []byte) (bool, error)
```

Verify a Schnorr signature of the given hash. Returns an error if the verification fails.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \[\]byte | signature | Yes | 64 byte signature |
| \[\]byte | hash | Yes | 32 byte hash that was signed |

#### Return Value

`(bool, error)`

## crypto.builder

The builders set the common fields of the given transaction, sign it and set its `Id`. To learn more about how sequential nonces work go to the following link: [Understanding Transaction Nonce](/docs/core/transactions/nonce)

### `BuildTransfer()`

```go
func BuildTransfer(transaction *Transaction, passphrase string, secondPassphrase string) *Transaction
```

Build and sign a transfer. The transaction must set `Amount`, `Nonce` and `RecipientId`, and can set `Expiration` and `VendorField`. The builder sets the `Type`, `TypeGroup` and `Version` of the transaction. It also sets the `Fee` to the configured fee, the `Network` to the configured network and the `Timestamp` to the current time, unless the transaction already sets them.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*Transaction | transaction | Yes | Transaction to build |
| string | passphrase | Yes | Passphrase |
| string | secondPassphrase | Yes | Second passphrase, or an empty string if the wallet has no second passphrase |

#### Return Value

`*Transaction`

### `BuildTransferMultiSignature()`

```go
func BuildTransferMultiSignature(transaction *Transaction, signerIndex int, passphrase string) *Transaction
```

Build a transfer of a multi-signature wallet and add the signature of one participant to its `Signatures`. Call it once for each participant. The transaction must set `Amount`, `Nonce`, `RecipientId` and `SenderPublicKey`, and can set `Expiration` and `VendorField`. The builder sets the `Type`, `TypeGroup` and `Version` of the transaction. It also sets the `Fee` to the configured fee, the `Network` to the configured network and the `Timestamp` to the current time, unless the transaction already sets them.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*Transaction | transaction | Yes | Transaction to build |
| int | signerIndex | Yes | Index of the public key of the participant in the multi-signature registration |
| string | passphrase | Yes | Passphrase of the participant |

#### Return Value

`*Transaction`

### `BuildSecondSignatureRegistration()`

```go
func BuildSecondSignatureRegistration(transaction *Transaction, passphrase string, secondPassphrase string) *Transaction
```

Build and sign a second signature registration. The transaction must set `Nonce`. The builder sets the asset to the public key of the second passphrase. The builder sets the `Type`, `TypeGroup` and `Version` of the transaction. It also sets the `Fee` to the configured fee, the `Network` to the configured network and the `Timestamp` to the current time, unless the transaction already sets them.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*Transaction | transaction | Yes | Transaction to build |
| string | passphrase | Yes | Passphrase |
| string | secondPassphrase | Yes | Second passphrase to register |

#### Return Value

`*Transaction`

### `BuildDelegateRegistration()`

```go
func BuildDelegateRegistration(transaction *Transaction, passphrase string, secondPassphrase string) *Transaction
```

Build and sign a delegate registration. The transaction must set `Nonce` and `Asset.Delegate.Username`. The builder sets the `Type`, `TypeGroup` and `Version` of the transaction. It also sets the `Fee` to the configured fee, the `Network` to the configured network and the `Timestamp` to the current time, unless the transaction already sets them.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*Transaction | transaction | Yes | Transaction to build |
| string | passphrase | Yes | Passphrase |
| string | secondPassphrase | Yes | Second passphrase, or an empty string if the wallet has no second passphrase |

#### Return Value

`*Transaction`

### `BuildVote()`

```go
func BuildVote(transaction *Transaction, passphrase string, secondPassphrase string) *Transaction
```

Build and sign a vote. The builder sets the `RecipientId` to the address of the sender. The transaction must set `Nonce` and `Asset.Votes`, which holds the public key of the delegate prefixed with `+` to vote or `-` to unvote. The builder sets the `Type`, `TypeGroup` and `Version` of the transaction. It also sets the `Fee` to the configured fee, the `Network` to the configured network and the `Timestamp` to the current time, unless the transaction already sets them.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*Transaction | transaction | Yes | Transaction to build |
| string | passphrase | Yes | Passphrase |
| string | secondPassphrase | Yes | Second passphrase, or an empty string if the wallet has no second passphrase |

#### Return Value

`*Transaction`

### `BuildMultiSignatureRegistration()`

```go
func BuildMultiSignatureRegistration(transaction *Transaction, passphrase string, secondPassphrase string) *Transaction
```

Build and sign a multi-signature registration. The transaction must set `Nonce` and `Asset.MultiSignature`, which holds the minimum number of signatures as `Min` and the `PublicKeys` of the participants. The builder sets the `Type`, `TypeGroup` and `Version` of the transaction. It also sets the `Fee` to the configured fee, the `Network` to the configured network and the `Timestamp` to the current time, unless the transaction already sets them.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*Transaction | transaction | Yes | Transaction to build |
| string | passphrase | Yes | Passphrase |
| string | secondPassphrase | Yes | Second passphrase, or an empty string if the wallet has no second passphrase |

#### Return Value

`*Transaction`

### `BuildIpfs()`

```go
func BuildIpfs(transaction *Transaction, passphrase string, secondPassphrase string) *Transaction
```

Build and sign an IPFS transaction. The transaction must set `Nonce` and `Asset.Ipfs`, which holds the IPFS hash. The builder sets the `Type`, `TypeGroup` and `Version` of the transaction. It also sets the `Fee` to the configured fee, the `Network` to the configured network and the `Timestamp` to the current time, unless the transaction already sets them.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*Transaction | transaction | Yes | Transaction to build |
| string | passphrase | Yes | Passphrase |
| string | secondPassphrase | Yes | Second passphrase, or an empty string if the wallet has no second passphrase |

#### Return Value

`*Transaction`

### `BuildMultiPayment()`

```go
func BuildMultiPayment(transaction *Transaction, passphrase string, secondPassphrase string) *Transaction
```

Build and sign a multi-payment. The transaction must set `Nonce` and `Asset.Payments`, which holds the `Amount` and `RecipientId` of each payment. The builder sets the `Type`, `TypeGroup` and `Version` of the transaction. It also sets the `Fee` to the configured fee, the `Network` to the configured network and the `Timestamp` to the current time, unless the transaction already sets them.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*Transaction | transaction | Yes | Transaction to build |
| string | passphrase | Yes | Passphrase |
| string | secondPassphrase | Yes | Second passphrase, or an empty string if the wallet has no second passphrase |

#### Return Value

`*Transaction`

### `BuildDelegateResignation()`

```go
func BuildDelegateResignation(transaction *Transaction, passphrase string, secondPassphrase string) *Transaction
```

Build and sign a delegate resignation. The transaction must set `Nonce`. The builder sets the `Type`, `TypeGroup` and `Version` of the transaction. It also sets the `Fee` to the configured fee, the `Network` to the configured network and the `Timestamp` to the current time, unless the transaction already sets them.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*Transaction | transaction | Yes | Transaction to build |
| string | passphrase | Yes | Passphrase |
| string | secondPassphrase | Yes | Second passphrase, or an empty string if the wallet has no second passphrase |

#### Return Value

`*Transaction`

## crypto.deserializer

### `DeserializeTransaction()`

```go
func DeserializeTransaction(serialized string) *Transaction
```

Deserialize a serialized (AIP11) version 2 transaction and compute its `Id`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | serialized | Yes | Serialized transaction as hex |

#### Return Value

`*Transaction`

## crypto.transaction

### `GetId()`

```go
func (transaction *Transaction) GetId() string
```

Compute the id of the transaction.

#### Return Value

`string`

### `Sign()`

```go
func (transaction *Transaction) Sign(passphrase string)
```

Sign the transaction with the given passphrase and set its `SenderPublicKey` and `Signature`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Passphrase |

### `SecondSign()`

```go
func (transaction *Transaction) SecondSign(passphrase string)
```

Sign the transaction with the given second passphrase and set its `SecondSignature`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Second passphrase |

### `SignMulti()`

```go
func (transaction *Transaction) SignMulti(signerIndex int, passphrase string)
```

Sign the transaction as a participant of a multi-signature wallet and add the signature, prefixed with the index of the participant, to its `Signatures`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | signerIndex | Yes | Index of the public key of the participant in the multi-signature registration |
| string | passphrase | Yes | Passphrase of the participant |

### `Verify()`

```go
func (transaction *Transaction) Verify(multiSignatureAsset ...*MultiSignatureRegistrationAsset) (bool, error)
```

Verify the signature of the transaction. When a multi-signature asset with a `Min` above `0` is given, verifies the `Signatures` of the transaction with `VerifyMultiSignature()` instead.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*MultiSignatureRegistrationAsset | multiSignatureAsset | No | Multi-signature registration of the sender |

#### Return Value

`(bool, error)`

### `VerifyMultiSignature()`

```go
func (transaction *Transaction) VerifyMultiSignature(multiSignatureAsset *MultiSignatureRegistrationAsset) (bool, error)
```

Verify that at least `Min` of the `Signatures` of the transaction are valid signatures of the given participants.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*MultiSignatureRegistrationAsset | multiSignatureAsset | Yes | Multi-signature registration of the sender |

#### Return Value

`(bool, error)`

### `SecondVerify()`

```go
func (transaction *Transaction) SecondVerify(secondPublicKey *PublicKey) (bool, error)
```

Verify the second signature of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \*PublicKey | secondPublicKey | Yes | Second public key |

#### Return Value

`(bool, error)`

### `ParseSignatures()`

```go
func (transaction *Transaction) ParseSignatures(sigOffset int) *Transaction
```

Parse the signature, second signature and multi-signatures from the `Serialized` bytes of the transaction, starting at the given offset. Used by `DeserializeTransaction()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | sigOffset | Yes | Offset of the signatures in `Serialized` |

#### Return Value

`*Transaction`

### `ToMap()`

```go
func (transaction *Transaction) ToMap() map[string]interface{}
```

Convert the transaction to a map, keyed by the names of the `Transaction` struct fields.

#### Return Value

`map[string]interface{}`

### `ToJson()`

```go
func (transaction *Transaction) ToJson() (string, error)
```

Convert the transaction to JSON.

#### Return Value

`(string, error)`

## crypto.message

### `SignMessage()`

```go
func SignMessage(message string, passphrase string) (*Message, error)
```

Sign the SHA256 hash of a message with the given passphrase, using the signature type set in `CONFIG_SIGNATURE_TYPE`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | message | Yes | Message |
| string | passphrase | Yes | Passphrase |

#### Return Value

`(*Message, error)`

### `Verify()`

```go
func (message *Message) Verify() (bool, error)
```

Verify the signature of the message against its public key.

#### Return Value

`(bool, error)`

### `ToMap()`

```go
func (message *Message) ToMap() map[string]interface{}
```

Convert the message to a map, keyed by the names of the `Message` struct fields.

#### Return Value

`map[string]interface{}`

### `ToJson()`

```go
func (message *Message) ToJson() (string, error)
```

Convert the message to JSON.

#### Return Value

`(string, error)`

## crypto.slot

### `GetTime()`

```go
func GetTime() int32
```

Get the number of seconds since the epoch of the configured network.

#### Return Value

`int32`

### `GetEpoch()`

```go
func GetEpoch() uint32
```

Get the seconds component of the epoch of the configured network. Use `GetNetwork().Epoch` to get the epoch itself.

#### Return Value

`uint32`

## crypto.utils

### `HexEncode()`

```go
func HexEncode(data []byte) string
```

Encode bytes as a hex string.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| \[\]byte | data | Yes | Bytes |

#### Return Value

`string`

### `HexDecode()`

```go
func HexDecode(data string) []byte
```

Decode a hex string to bytes. Stops the program with `log.Fatal` if the string is not valid hex.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | data | Yes | Hex string |

#### Return Value

`[]byte`
