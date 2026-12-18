---
title: Examples
---

# Examples

## Initialization

The crypto SDK uses Devnet by default, which the examples below use as well. To use another network, select it before building transactions or deriving addresses:

```php
use ArkEcosystem\Crypto\Configuration\Network;
use ArkEcosystem\Crypto\Networks\Mainnet;

Network::set(Mainnet::new());
```

## Transactions

A transaction is an object specifying the transfer of funds from the sender's wallet to the recipient's. Each transaction must be signed by the sender's private key to prove authenticity and origin. After broadcasting through the [client SDK](/docs/sdk/php/client/examples), a transaction is permanently incorporated in the blockchain by a Delegate Node.

### Sign

The crypto SDK can sign a transaction using your passphrase, from which the private key is derived. Ensure you are familiar with [digital signatures](https://en.wikipedia.org/wiki/Digital_signature) before using the crypto SDKs. Amounts and fees are strings in arktoshi, and the nonce must be the nonce of the sender wallet plus one.

```php
use ArkEcosystem\Crypto\Transactions\Builder\TransferBuilder;

$transaction = TransferBuilder::new()
    ->recipient('D61mfSggzbvQgTUe6JhYKH2doHaqJ3Dyib')
    ->amount('100000000')
    ->vendorField('This is a transaction from PHP')
    ->withNonce('1')
    ->sign('this is a top secret passphrase');

echo get_class($transaction);

>>> ArkEcosystem\Crypto\Transactions\Builder\TransferBuilder
```

### Verify

```php
echo $transaction->verify() ? 'Valid' : 'Invalid';

>>> Valid
```

### Serialize (AIP11)

> Serialization of a transaction object ensures it is compact and properly formatted to be incorporated in the ARK blockchain. If you are using the crypto SDK in combination with the public API SDK, you should not need to serialize manually.

```php
use ArkEcosystem\Crypto\Transactions\Serializer;

$serialized = Serializer::new($transaction->transaction)->serialize()->getHex();

echo gettype($serialized);

>>> string
```

### Deserialize (AIP11)

> A serialized transaction may be deserialized for inspection purposes. The public API does not return serialized transactions, so you should only need to deserialize in exceptional circumstances.

```php
use ArkEcosystem\Crypto\Transactions\Deserializer;

$transaction = Deserializer::new($serialized)->deserialize();

echo get_class($transaction);

>>> ArkEcosystem\Crypto\Transactions\Types\Transfer
```

## Message

The crypto SDK not only supports transactions but can also work with other arbitrary data (expressed as strings).

### Sign

> Signing a string works much like signing a transaction: in most implementations, the message is hashed, and the resulting hash is signed using the `private key` or `passphrase`.

```php
use ArkEcosystem\Crypto\Utils\Message;

$message = Message::sign('Hello World', 'this is a top secret passphrase');

echo get_class($message);

>>> ArkEcosystem\Crypto\Utils\Message
```

### Verify

> A message's signature can easily be verified by hash, without the private key that signed the message, by using the `verify` method. Both ECDSA and Schnorr signatures are supported, so messages signed with ARK Vault can be verified as well.

```php
use ArkEcosystem\Crypto\Utils\Message;

$message = Message::new([
    'publicKey' => 'validPublicKey',
    'signature' => 'validSignature',
    'message'   => 'Hello World',
]);

echo $message->verify() ? 'Valid' : 'Invalid';

>>> 'Valid' | 'Invalid'
```

## Identities

> The identities classes allow for the creation and inspection of key pairs from `passphrases`. Here you find vital functions when creating transactions and managing wallets.

### Derive the Address from a Passphrase

```php
use ArkEcosystem\Crypto\Identities\Address;

$address = Address::fromPassphrase('this is a top secret passphrase');

echo $address;

>>> D61mfSggzbvQgTUe6JhYKH2doHaqJ3Dyib
```

### Derive the Address from a Public Key

```php
use ArkEcosystem\Crypto\Identities\Address;

$address = Address::fromPublicKey('validPublicKey');

echo gettype($address);

>>> string
```

### Derive the Address from a Private Key

```php
use ArkEcosystem\Crypto\Identities\Address;
use ArkEcosystem\Crypto\Identities\PrivateKey;

$address = Address::fromPrivateKey(PrivateKey::fromHex('validPrivateKey'));

echo gettype($address);

>>> string
```

### Validate an Address

```php
use ArkEcosystem\Crypto\Identities\Address;

$isValid = Address::validate('validAddress');

echo gettype($isValid);

>>> boolean
```

## Private Key

> As the name implies, private keys and passphrases are to remain private. Never store these unencrypted and minimize access to these secrets.

### Derive the Private Key from a Passphrase

```php
use ArkEcosystem\Crypto\Identities\PrivateKey;

$privateKey = PrivateKey::fromPassphrase('this is a top secret passphrase');

echo get_class($privateKey);

>>> ArkEcosystem\Crypto\Identities\PrivateKey
```

### Derive the Private Key from a Hexadecimal Encoded String

```php
use ArkEcosystem\Crypto\Identities\PrivateKey;

$privateKey = PrivateKey::fromHex('validHexString');

echo get_class($privateKey);

>>> ArkEcosystem\Crypto\Identities\PrivateKey
```

### Derive the Private Key from a WIF

```php
use ArkEcosystem\Crypto\Identities\PrivateKey;

$privateKey = PrivateKey::fromWif('validWif');

echo get_class($privateKey);

>>> ArkEcosystem\Crypto\Identities\PrivateKey
```

## Public Key

> Public Keys may be freely shared, and are included in transaction objects to validate the authenticity.

### Derive the Public Key from a Passphrase

```php
use ArkEcosystem\Crypto\Identities\PublicKey;

$publicKey = PublicKey::fromPassphrase('this is a top secret passphrase');

echo $publicKey->getHex();

>>> 034151a3ec46b5670a682b0a63394f863587d1bc97483b1b6c70eb58e7f0aed192
```

### Derive the Public Key from a Hexadecimal Encoded String

```php
use ArkEcosystem\Crypto\Identities\PublicKey;

$publicKey = PublicKey::fromHex('validHexString');

echo get_class($publicKey);

>>> ArkEcosystem\Crypto\Identities\PublicKey
```

### Verify a Schnorr Signature

`verifySchnorr()` verifies a 64-byte Schnorr signature over a 32-byte hash. Use `verifySchnorrOrECDSA()` to accept both Schnorr and ECDSA signatures.

```php
use ArkEcosystem\Crypto\Identities\PublicKey;
use ArkEcosystem\Crypto\Utils\Hash;

$publicKey = PublicKey::fromHex('034151a3ec46b5670a682b0a63394f863587d1bc97483b1b6c70eb58e7f0aed192');
$signature = '2521d2ebe067546920bec3becc581d4d8186d4d2431980b34834ad3d3945be6ed32d10b6499307ba499b72448c971516a9e2be96c79cbf2ad5948b06c1ab242a';

echo $publicKey->verifySchnorr(Hash::sha256('Hello World'), $signature) ? 'Valid' : 'Invalid';

>>> Valid
```

## WIF

> The WIF should remain secret, just like your `passphrase` and `private key`.

### Derive the WIF from a Passphrase

```php
use ArkEcosystem\Crypto\Identities\WIF;

$wif = WIF::fromPassphrase('this is a top secret passphrase');

echo gettype($wif);

>>> string
```
