---
title: API Documentation
---

# API Documentation

All classes live in the `ArkEcosystem\Crypto` namespace. Unless noted otherwise, methods that expect a hash accept a binary string or an `ArkEcosystem\Crypto\Binary\Bytes` instance, and methods that expect a signature accept a hex string or a `Bytes` instance.

## ArkEcosystem\Crypto\Binary\Bytes

Holds binary data, such as a hash, a signature or a serialized transaction.

### `__construct()`

```php
public function __construct(string $binary = '')
```

Create a new instance from a binary string.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | binary | No | Binary data |

### `fromHex()`

```php
public static function fromHex(string $hex): self
```

Create a new instance from a hex string. Throws an `InvalidArgumentException` if the value is not valid hex.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | hex | Yes | Hex encoded data |

#### Return Value

`Bytes`

### `getBinary()`

```php
public function getBinary(): string
```

Get the bytes as a binary string.

#### Return Value

`string`

### `getHex()`

```php
public function getHex(): string
```

Get the bytes as a lowercase hex string.

#### Return Value

`string`

### `getSize()`

```php
public function getSize(): int
```

Get the number of bytes.

#### Return Value

`int`

## ArkEcosystem\Crypto\Configuration\Fee

### `get()`

```php
public static function get(int $type): string
```

Get the fee, in arktoshi, of the given transaction type.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | type | Yes | Transaction type, see `Enums\Types` |

#### Return Value

`string`

### `set()`

```php
public static function set(int $type, string $fee): void
```

Set the fee, in arktoshi, that transaction builders use for the given transaction type.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | type | Yes | Transaction type, see `Enums\Types` |
| string | fee | Yes | Fee in arktoshi |

#### Return Value

`void`

## ArkEcosystem\Crypto\Configuration\Network

Static calls to other methods are forwarded to the configured network, so `Network::version()` returns the version of the configured network.

### `set()`

```php
public static function set(AbstractNetwork $network): void
```

Set the network to use in the crypto library.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| AbstractNetwork | network | Yes | `Mainnet`, `Devnet`, `Testnet` or a custom network |

#### Return Value

`void`

### `get()`

```php
public static function get(): AbstractNetwork
```

Get the configured network. The default network is Devnet.

#### Return Value

`AbstractNetwork`

## ArkEcosystem\Crypto\Enums\Types

Transaction types of the core type group.

| Constant | Value |
| :--- | :--- |
| `TRANSFER` | `0` |
| `SECOND_SIGNATURE_REGISTRATION` | `1` |
| `DELEGATE_REGISTRATION` | `2` |
| `VOTE` | `3` |
| `MULTI_SIGNATURE_REGISTRATION` | `4` |
| `IPFS` | `5` |
| `MULTI_PAYMENT` | `6` |
| `DELEGATE_RESIGNATION` | `7` |

## ArkEcosystem\Crypto\Enums\TypeGroup

| Constant | Value |
| :--- | :--- |
| `TEST` | `0` |
| `CORE` | `1` |
| `RESERVED` | `1000` |

## ArkEcosystem\Crypto\Enums\Fees

Default fees in arktoshi, as strings.

| Constant | Value |
| :--- | :--- |
| `TRANSFER` | `'10000000'` |
| `SECOND_SIGNATURE_REGISTRATION` | `'500000000'` |
| `DELEGATE_REGISTRATION` | `'2500000000'` |
| `VOTE` | `'100000000'` |
| `MULTI_SIGNATURE_REGISTRATION` | `'500000000'` |
| `IPFS` | `'500000000'` |
| `MULTI_PAYMENT` | `'10000000'` |
| `DELEGATE_RESIGNATION` | `'2500000000'` |

## ArkEcosystem\Crypto\Helpers

### `version()`

```php
public static function version($network): int
```

Get the version byte of the given network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| AbstractNetwork\|int | network | Yes | Network or its version byte |

#### Return Value

`int`

## ArkEcosystem\Crypto\Identities\Address

### `fromPassphrase()`

```php
public static function fromPassphrase(string $passphrase, ?AbstractNetwork $network = null): string
```

Derive the address from the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Passphrase |
| AbstractNetwork | network | No | Network, defaults to the configured network |

#### Return Value

`string`

### `fromPublicKey()`

```php
public static function fromPublicKey(string $publicKey, $network = null): string
```

Derive the address from the given public key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | publicKey | Yes | Hex encoded public key |
| AbstractNetwork\|int | network | No | Network or its version byte, defaults to the configured network |

#### Return Value

`string`

### `fromPrivateKey()`

```php
public static function fromPrivateKey(PrivateKey $privateKey, ?AbstractNetwork $network = null): string
```

Derive the address from the given private key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| PrivateKey | privateKey | Yes | Private key |
| AbstractNetwork | network | No | Network, defaults to the configured network |

#### Return Value

`string`

### `fromMultiSignatureAsset()`

```php
public static function fromMultiSignatureAsset(int $min, array $publicKeys): string
```

Derive the address of a multi-signature wallet on the configured network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | min | Yes | Minimum number of signatures |
| array | publicKeys | Yes | Hex encoded public keys of the participants |

#### Return Value

`string`

### `validate()`

```php
public static function validate(string $address, $network = null): bool
```

Validate the given address for the given network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | address | Yes | Address to validate |
| AbstractNetwork\|int | network | No | Network or its version byte, defaults to the configured network |

#### Return Value

`bool`

## ArkEcosystem\Crypto\Identities\PrivateKey

Private keys are created with the static methods below, the constructor is private.

### `fromPassphrase()`

```php
public static function fromPassphrase(string $passphrase): self
```

Derive the private key from the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Passphrase |

#### Return Value

`PrivateKey`

### `fromHex()`

```php
public static function fromHex($privateKey): self
```

Create a private key from a 32-byte hex string or `Bytes` instance. Throws an `InvalidArgumentException` if the value is not a valid private key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes\|string | privateKey | Yes | Hex encoded private key |

#### Return Value

`PrivateKey`

### `fromWif()`

```php
public static function fromWif(string $wif, ?AbstractNetwork $network = null): self
```

Create a private key from the given WIF. Throws an `InvalidArgumentException` if the WIF is invalid or does not belong to the network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | wif | Yes | WIF |
| AbstractNetwork | network | No | Network, defaults to the configured network |

#### Return Value

`PrivateKey`

### `getHex()`

```php
public function getHex(): string
```

Get the private key as hex.

#### Return Value

`string`

### `getBinary()`

```php
public function getBinary(): string
```

Get the private key as a binary string.

#### Return Value

`string`

### `getBuffer()`

```php
public function getBuffer(): Bytes
```

Get the private key as bytes.

#### Return Value

`Bytes`

### `getPublicKey()`

```php
public function getPublicKey(): PublicKey
```

Get the public key of the private key.

#### Return Value

`PublicKey`

### `sign()`

```php
public function sign($hash): Bytes
```

Sign the given 32-byte hash with deterministic (RFC 6979), low-S ECDSA.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes\|string | hash | Yes | Hash to sign |

#### Return Value

`Bytes`

The DER encoded signature.

### `toWif()`

```php
public function toWif(?AbstractNetwork $network = null): string
```

Encode the private key as a compressed WIF.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| AbstractNetwork | network | No | Network, defaults to the configured network |

#### Return Value

`string`

## ArkEcosystem\Crypto\Identities\PublicKey

Public keys are created with the static methods below, the constructor is private.

### `fromPassphrase()`

```php
public static function fromPassphrase(string $passphrase): self
```

Derive the public key from the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Passphrase |

#### Return Value

`PublicKey`

### `fromHex()`

```php
public static function fromHex($publicKey): self
```

Create a public key from a compressed or uncompressed hex string or `Bytes` instance. Throws an `InvalidArgumentException` if the value is not a valid public key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes\|string | publicKey | Yes | Hex encoded public key |

#### Return Value

`PublicKey`

### `fromMultiSignatureAsset()`

```php
public static function fromMultiSignatureAsset(int $min, array $publicKeys): self
```

Derive the public key of a multi-signature wallet.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | min | Yes | Minimum number of signatures |
| array | publicKeys | Yes | Hex encoded public keys of the participants |

#### Return Value

`PublicKey`

### `fromKeyPair()`

```php
public static function fromKeyPair(KeyPair $keyPair): self
```

Create a public key from the public half of a `simplito/elliptic-php` key pair.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Elliptic\EC\KeyPair | keyPair | Yes | Key pair |

#### Return Value

`PublicKey`

### `getHex()`

```php
public function getHex(): string
```

Get the compressed public key as hex.

#### Return Value

`string`

### `getBinary()`

```php
public function getBinary(): string
```

Get the compressed public key as a binary string.

#### Return Value

`string`

### `getBuffer()`

```php
public function getBuffer(): Bytes
```

Get the compressed public key as bytes.

#### Return Value

`Bytes`

### `verify()`

```php
public function verify($hash, $signature): bool
```

Verify a DER encoded ECDSA signature over the given hash.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes\|string | hash | Yes | 32-byte hash that was signed |
| Bytes\|string | signature | Yes | Hex encoded signature |

#### Return Value

`bool`

### `verifySchnorr()`

```php
public function verifySchnorr($hash, $signature): bool
```

Verify a 64-byte Schnorr signature over the given hash. This is the Schnorr scheme ARK Core uses for transactions and ARK Vault uses for signed messages, not BIP340.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes\|string | hash | Yes | 32-byte hash that was signed |
| Bytes\|string | signature | Yes | Hex encoded signature |

#### Return Value

`bool`

### `verifySchnorrOrECDSA()`

```php
public function verifySchnorrOrECDSA($hash, $signature): bool
```

Verify a signature over the given hash as Schnorr when it is 64 bytes long, and as DER encoded ECDSA otherwise.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes\|string | hash | Yes | 32-byte hash that was signed |
| Bytes\|string | signature | Yes | Hex encoded signature |

#### Return Value

`bool`

## ArkEcosystem\Crypto\Identities\WIF

### `fromPassphrase()`

```php
public static function fromPassphrase(string $passphrase, ?AbstractNetwork $network = null): string
```

Derive the WIF from the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Passphrase |
| AbstractNetwork | network | No | Network, defaults to the configured network |

#### Return Value

`string`

## ArkEcosystem\Crypto\Networks\AbstractNetwork

`Mainnet`, `Devnet` and `Testnet` extend this class. Extend it to configure a custom network.

### `new()`

```php
public static function new()
```

Create a new network instance.

#### Return Value

`static`

### `version()`

```php
public function version(): int
```

Get the address version byte as a number.

#### Return Value

`int`

### `pubKeyHash()`

```php
public function pubKeyHash(): int
```

Get the network identifier that transaction builders use.

#### Return Value

`int`

### `epoch()`

```php
public function epoch(): string
```

Get the start of the network as an ISO 8601 date.

#### Return Value

`string`

### `getAddressByte()`

```php
public function getAddressByte(): string
```

Get the hex encoded version byte of addresses.

#### Return Value

`string`

### `getP2shByte()`

```php
public function getP2shByte(): string
```

Get the hex encoded version byte of pay-to-script-hash addresses.

#### Return Value

`string`

### `getPrivByte()`

```php
public function getPrivByte(): string
```

Get the hex encoded version byte of WIFs.

#### Return Value

`string`

### `getHDPubByte()`

```php
public function getHDPubByte(): string
```

Get the hex encoded BIP32 prefix of extended public keys.

#### Return Value

`string`

### `getHDPrivByte()`

```php
public function getHDPrivByte(): string
```

Get the hex encoded BIP32 prefix of extended private keys.

#### Return Value

`string`

## ArkEcosystem\Crypto\Networks\Mainnet, Devnet and Testnet

| Network | `version()` | `pubKeyHash()` | `getPrivByte()` | `epoch()` |
| :--- | :--- | :--- | :--- | :--- |
| `Mainnet` | `23` | `23` | `'aa'` | `'2017-03-21T13:00:00.000Z'` |
| `Devnet` | `30` | `30` | `'aa'` | `'2017-03-21T13:00:00.000Z'` |
| `Testnet` | `23` | `23` | `'ba'` | `'2017-03-21T13:00:00.000Z'` |

## ArkEcosystem\Crypto\Transactions\Builder\AbstractTransactionBuilder

All transaction builders extend this class. New transactions use version 2, a nonce of `'0'`, the default fee of their type and the `pubKeyHash()` of the configured network. The built transaction is available through the public `$transaction` property.

### `new()`

```php
public static function new(): self
```

Create a new transaction builder.

#### Return Value

`AbstractTransactionBuilder`

### `withFee()`

```php
public function withFee(string $fee): self
```

Set the fee in arktoshi.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | fee | Yes | Fee in arktoshi |

#### Return Value

`AbstractTransactionBuilder`

### `withNonce()`

```php
public function withNonce(string $nonce): self
```

Set the nonce. Use the nonce of the sender wallet plus one.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | nonce | Yes | Nonce |

#### Return Value

`AbstractTransactionBuilder`

### `withNetwork()`

```php
public function withNetwork(int $network): self
```

Set the network identifier.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | network | Yes | Network identifier, such as `23` for Mainnet |

#### Return Value

`AbstractTransactionBuilder`

### `sign()`

```php
public function sign(string $passphrase): self
```

Sign the transaction with the given passphrase. Sets the sender public key, the signature and the ID.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Passphrase |

#### Return Value

`AbstractTransactionBuilder`

### `secondSign()`

```php
public function secondSign(string $secondPassphrase): self
```

Add a second signature with the given second passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | secondPassphrase | Yes | Second passphrase |

#### Return Value

`AbstractTransactionBuilder`

### `verify()`

```php
public function verify(): bool
```

Verify the signature of the transaction. Both Schnorr and ECDSA signatures are supported.

#### Return Value

`bool`

### `secondVerify()`

```php
public function secondVerify(string $secondPublicKey): bool
```

Verify the second signature of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | secondPublicKey | Yes | Hex encoded second public key |

#### Return Value

`bool`

### `toArray()`

```php
public function toArray(): array
```

Convert the transaction to its array representation.

#### Return Value

`array`

### `toJson()`

```php
public function toJson(): string
```

Convert the transaction to its JSON representation.

#### Return Value

`string`

### `__toString()`

```php
public function __toString()
```

Convert the transaction to its JSON representation.

#### Return Value

`string`

## ArkEcosystem\Crypto\Transactions\Builder\TransferBuilder

### `recipient()`

```php
public function recipient(string $recipientId): self
```

Set the recipient address.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | recipientId | Yes | Recipient address |

#### Return Value

`TransferBuilder`

### `amount()`

```php
public function amount(string $amount): self
```

Set the amount in arktoshi.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | amount | Yes | Amount in arktoshi |

#### Return Value

`TransferBuilder`

### `vendorField()`

```php
public function vendorField(string $vendorField): self
```

Set the vendor field.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | vendorField | Yes | Vendor field |

#### Return Value

`TransferBuilder`

## ArkEcosystem\Crypto\Transactions\Builder\VoteBuilder

### `votes()`

```php
public function votes(array $votes): self
```

Set the votes, each one a delegate public key prefixed with `+` to vote or `-` to unvote.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | votes | Yes | Votes |

#### Return Value

`VoteBuilder`

### `sign()`

```php
public function sign(string $passphrase): AbstractTransactionBuilder
```

Sign the transaction and set the address of the passphrase as recipient.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | passphrase | Yes | Passphrase |

#### Return Value

`AbstractTransactionBuilder`

## ArkEcosystem\Crypto\Transactions\Builder\DelegateRegistrationBuilder

### `username()`

```php
public function username(string $username): self
```

Set the username of the delegate.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | username | Yes | Delegate username |

#### Return Value

`DelegateRegistrationBuilder`

## ArkEcosystem\Crypto\Transactions\Builder\DelegateResignationBuilder

Has no methods besides those of `AbstractTransactionBuilder`.

## ArkEcosystem\Crypto\Transactions\Builder\SecondSignatureRegistrationBuilder

### `signature()`

```php
public function signature(string $secondPassphrase): self
```

Register the public key of the given second passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | secondPassphrase | Yes | Second passphrase |

#### Return Value

`SecondSignatureRegistrationBuilder`

## ArkEcosystem\Crypto\Transactions\Builder\MultiSignatureRegistrationBuilder

Builds a legacy (version 1) multi-signature registration.

### `min()`

```php
public function min(int $min): self
```

Set the minimum number of signatures.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | min | Yes | Minimum number of signatures |

#### Return Value

`MultiSignatureRegistrationBuilder`

### `lifetime()`

```php
public function lifetime(int $lifetime): self
```

Set the lifetime of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | lifetime | Yes | Lifetime |

#### Return Value

`MultiSignatureRegistrationBuilder`

### `keysgroup()`

```php
public function keysgroup(array $keysgroup): self
```

Set the public keys of the participants. The fee is multiplied by the number of keys plus one.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | keysgroup | Yes | Public keys of the participants |

#### Return Value

`MultiSignatureRegistrationBuilder`

## ArkEcosystem\Crypto\Transactions\Builder\MultiPaymentBuilder

### `add()`

```php
public function add(string $recipientId, string $amount): self
```

Add a payment.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | recipientId | Yes | Recipient address |
| string | amount | Yes | Amount in arktoshi |

#### Return Value

`MultiPaymentBuilder`

### `vendorField()`

```php
public function vendorField(string $vendorField): self
```

Set the vendor field.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | vendorField | Yes | Vendor field |

#### Return Value

`MultiPaymentBuilder`

## ArkEcosystem\Crypto\Transactions\Builder\IPFSBuilder

### `ipfsAsset()`

```php
public function ipfsAsset(string $ipfsId): self
```

Set the IPFS hash.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | ipfsId | Yes | IPFS hash |

#### Return Value

`IPFSBuilder`

## ArkEcosystem\Crypto\Transactions\Serializer

### `new()`

```php
public static function new($transaction)
```

Create a new serializer for the given transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Transaction | transaction | Yes | Transaction, such as `$builder->transaction` |

#### Return Value

`Serializer`

### `serialize()`

```php
public function serialize(array $options = []): Bytes
```

Perform AIP11 compliant serialization.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | options | No | Set `skipSignature`, `skipSecondSignature` or `skipMultiSignature` to `true` to leave out signatures |

#### Return Value

`Bytes`

### `getBytes()`

```php
public static function getBytes(Transaction $transaction, array $options = []): Bytes
```

Serialize the given transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Transaction | transaction | Yes | Transaction |
| array | options | No | Set `skipSignature`, `skipSecondSignature` or `skipMultiSignature` to `true` to leave out signatures |

#### Return Value

`Bytes`

## ArkEcosystem\Crypto\Transactions\Deserializer

### `__construct()`

```php
public function __construct(string $serialized)
```

Create a new deserializer for the given hex or binary serialized transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | serialized | Yes | Serialized transaction |

### `new()`

```php
public static function new(string $serialized)
```

Create a new deserializer for the given hex or binary serialized transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | serialized | Yes | Serialized transaction |

#### Return Value

`Deserializer`

### `deserialize()`

```php
public function deserialize(): Transaction
```

Perform AIP11 compliant deserialization. Returns an instance of the transaction type, such as `Types\Transfer`.

#### Return Value

`Transaction`

## ArkEcosystem\Crypto\Transactions\Types\Transaction

All transaction types extend this class: `Transfer`, `SecondSignatureRegistration`, `DelegateRegistration`, `Vote`, `MultiSignatureRegistration`, `IPFS`, `MultiPayment` and `DelegateResignation`. The transaction data is available through the public `$data` array.

### `getId()`

```php
public function getId(): string
```

Get the ID of the transaction.

#### Return Value

`string`

### `getBytes()`

```php
public function getBytes($options = []): Bytes
```

Serialize the transaction, see `Serializer::serialize()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array | options | No | Set `skipSignature`, `skipSecondSignature` or `skipMultiSignature` to `true` to leave out signatures |

#### Return Value

`Bytes`

### `sign()`

```php
public function sign(PrivateKey $keys): self
```

Sign the transaction with the given private key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| PrivateKey | keys | Yes | Private key |

#### Return Value

`Transaction`

### `secondSign()`

```php
public function secondSign(PrivateKey $keys): self
```

Add a second signature with the given private key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| PrivateKey | keys | Yes | Second private key |

#### Return Value

`Transaction`

### `verify()`

```php
public function verify(): bool
```

Verify the signature of the transaction. Both Schnorr and ECDSA signatures are supported.

#### Return Value

`bool`

### `secondVerify()`

```php
public function secondVerify(string $secondPublicKey): bool
```

Verify the second signature of the transaction. Both Schnorr and ECDSA signatures are supported.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | secondPublicKey | Yes | Hex encoded second public key |

#### Return Value

`bool`

### `verifySchnorrOrECDSA()`

```php
public function verifySchnorrOrECDSA(Bytes $bytes, string $publicKey, string $signature): bool
```

Verify a signature over the SHA-256 hash of the given bytes as Schnorr when it is 64 bytes long, and as ECDSA otherwise.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes | bytes | Yes | Serialized transaction, without the signature to verify |
| string | publicKey | Yes | Hex encoded public key |
| string | signature | Yes | Hex encoded signature |

#### Return Value

`bool`

### `verifySchnorr()`

```php
public function verifySchnorr(Bytes $bytes, string $publicKey, string $signature): bool
```

Verify a Schnorr signature over the SHA-256 hash of the given bytes.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes | bytes | Yes | Serialized transaction, without the signature to verify |
| string | publicKey | Yes | Hex encoded public key |
| string | signature | Yes | Hex encoded signature |

#### Return Value

`bool`

### `verifyECDSA()`

```php
public function verifyECDSA(Bytes $bytes, string $publicKey, string $signature): bool
```

Verify an ECDSA signature over the SHA-256 hash of the given bytes.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes | bytes | Yes | Serialized transaction, without the signature to verify |
| string | publicKey | Yes | Hex encoded public key |
| string | signature | Yes | Hex encoded signature |

#### Return Value

`bool`

### `isSchnorr()`

```php
public function isSchnorr(string $signature): bool
```

Determine if the given signature is a 64-byte Schnorr signature.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | signature | Yes | Hex encoded signature |

#### Return Value

`bool`

### `hasVendorField()`

```php
public function hasVendorField(): bool
```

Determine if the transaction type supports a vendor field.

#### Return Value

`bool`

### `toArray()`

```php
public function toArray(): array
```

Convert the transaction to its array representation.

#### Return Value

`array`

### `toJson()`

```php
public function toJson(): string
```

Convert the transaction to its JSON representation.

#### Return Value

`string`

## ArkEcosystem\Crypto\Utils\Base58

### `encode()`

```php
public static function encode(string $binary): string
```

Encode the given binary string.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | binary | Yes | Binary data |

#### Return Value

`string`

### `decode()`

```php
public static function decode(string $encoded): string
```

Decode the given Base58 string to binary. Throws an `InvalidArgumentException` if the value contains invalid characters.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | encoded | Yes | Base58 encoded data |

#### Return Value

`string`

### `encodeCheck()`

```php
public static function encodeCheck(string $binary): string
```

Encode the given binary string with a 4-byte double SHA-256 checksum.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | binary | Yes | Binary data |

#### Return Value

`string`

### `decodeCheck()`

```php
public static function decodeCheck(string $encoded): string
```

Decode the given Base58Check string to binary and verify its checksum. Throws an `InvalidArgumentException` if the checksum is invalid.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | encoded | Yes | Base58Check encoded data |

#### Return Value

`string`

## ArkEcosystem\Crypto\Utils\Hash

### `sha256()`

```php
public static function sha256($data): Bytes
```

Hash the given data with SHA-256.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes\|string | data | Yes | Data to hash |

#### Return Value

`Bytes`

### `sha256d()`

```php
public static function sha256d($data): Bytes
```

Hash the given data with SHA-256 twice.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes\|string | data | Yes | Data to hash |

#### Return Value

`Bytes`

### `ripemd160()`

```php
public static function ripemd160($data): Bytes
```

Hash the given data with RIPEMD-160.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| Bytes\|string | data | Yes | Data to hash |

#### Return Value

`Bytes`

## ArkEcosystem\Crypto\Utils\Message

The public key, signature and message are available through the public `$publicKey`, `$signature` and `$message` properties.

### `__construct()`

```php
public function __construct(object $message)
```

Create a new message instance. The public key is read from the `publickey`, `publicKey` or `signatory` property. Throws an `InvalidArgumentException` if none of them is present.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| object | message | Yes | Object with the public key, `signature` and `message` properties |

### `new()`

```php
public static function new($message): self
```

Create a new message instance from an object, an array or a JSON string.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| array\|object\|string | message | Yes | Message |

#### Return Value

`Message`

### `sign()`

```php
public static function sign(string $message, string $passphrase): self
```

Sign a message using the given passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| string | message | Yes | Message |
| string | passphrase | Yes | Passphrase |

#### Return Value

`Message`

### `verify()`

```php
public function verify(): bool
```

Verify the message signature. Both Schnorr and ECDSA signatures are supported, so messages signed with ARK Vault can be verified as well.

#### Return Value

`bool`

### `toArray()`

```php
public function toArray(): array
```

Convert the message to its array representation, with the `publickey`, `signature` and `message` keys.

#### Return Value

`array`

### `toJson()`

```php
public function toJson(): string
```

Convert the message to its JSON representation.

#### Return Value

`string`

### `__toString()`

```php
public function __toString(): string
```

Convert the message to its JSON representation.

#### Return Value

`string`

## ArkEcosystem\Crypto\Utils\Slot

### `time()`

```php
public static function time(): int
```

Get the number of seconds since the start of the configured network.

#### Return Value

`int`

### `epoch()`

```php
public static function epoch(): int
```

Get the start of the configured network as a Unix timestamp.

#### Return Value

`int`
