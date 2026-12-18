---
title: API Documentation
---

# API Documentation

## crypto.configuration.fee

### `get_fee()`

```python
def get_fee(transaction_type):
```

Get the fee of a transaction type. Defaults to the fees in `crypto.constants.TRANSACTION_FEES`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | transaction_type | Yes | Transaction type for which we wish to get a fee |

#### Return Value

`<class 'int'>`

### `set_fee()`

```python
def set_fee(transaction_type, value):
```

Set the fee of a transaction type. Builders created afterwards use this fee by default.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | transaction_type | Yes | Transaction type for which we wish to set a fee |
| int | value | Yes | Fee for the transaction type |

#### Return Value

`<class 'NoneType'>`

## crypto.configuration.network

### `set_network()`

```python
def set_network(network_object):
```

Set the network to use in the crypto library.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| class | network_object | Yes | `Devnet`, `Mainnet` or `Testnet`, see [crypto.networks](#cryptonetworks) |

#### Return Value

`<class 'NoneType'>`

### `get_network()`

```python
def get_network():
```

Get the settings of the selected network as a `dict` with the `epoch`, `version` and `wif` keys. The default network is Devnet.

#### Return Value

`<class 'dict'>`

### `set_custom_network()`

```python
def set_custom_network(epoch, version, wif):
```

Set a custom network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| datetime | epoch | Yes | Network epoch time, as a naive UTC `datetime` |
| int | version | Yes | Network version |
| int | wif | Yes | Network WIF |

#### Return Value

`<class 'NoneType'>`

## crypto.constants

### Transaction Types

| Name | Value |
| :--- | :--- |
| `TRANSACTION_TRANSFER` | `0` |
| `TRANSACTION_SECOND_SIGNATURE_REGISTRATION` | `1` |
| `TRANSACTION_DELEGATE_REGISTRATION` | `2` |
| `TRANSACTION_VOTE` | `3` |
| `TRANSACTION_MULTI_SIGNATURE_REGISTRATION` | `4` |
| `TRANSACTION_IPFS` | `5` |
| `TRANSACTION_MULTI_PAYMENT` | `6` |
| `TRANSACTION_DELEGATE_RESIGNATION` | `7` |

`TRANSACTION_TYPES` maps each transaction type to its name, such as `'transfer'`, and `TRANSACTION_FEES` maps each transaction type to its default fee.

### `TRANSACTION_TYPE_GROUP`

```python
class TRANSACTION_TYPE_GROUP(Enum):
```

Type groups of transactions, which can be passed to `set_type_group()`.

| Name | Value |
| :--- | :--- |
| `TEST` | `0` |
| `CORE` | `1` |
| `RESERVED` | `1000` |

## crypto.exceptions

### `ArkCryptoException`

```python
class ArkCryptoException(Exception):
```

Base class of all exceptions raised by the crypto library.

### `ArkSerializerException`

```python
class ArkSerializerException(ArkCryptoException):
```

Raised when a transaction cannot be serialized, such as when no transaction data is provided.

### `ArkInvalidTransaction`

```python
class ArkInvalidTransaction(ArkCryptoException):
```

Raised when the signature of a transaction is invalid.

## crypto.identity.address

### `address_from_public_key()`

```python
def address_from_public_key(public_key, network_version=None):
```

Get an address from a public key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | public_key | Yes | Public key in hex format |
| int | network_version | No | Version of the network, defaults to the version of the selected network |

#### Return Value

`<class 'str'>`

### `address_from_private_key()`

```python
def address_from_private_key(private_key, network_version=None):
```

Get an address from a private key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | private_key | Yes | Private key in hex format |
| int | network_version | No | Version of the network, defaults to the version of the selected network |

#### Return Value

`<class 'str'>`

### `address_from_passphrase()`

```python
def address_from_passphrase(passphrase, network_version=None):
```

Get an address from a passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | passphrase | Yes | Passphrase |
| int | network_version | No | Version of the network, defaults to the version of the selected network |

#### Return Value

`<class 'str'>`

### `validate_address()`

```python
def validate_address(address, network_version=None):
```

Validate that an address belongs to a network.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | address | Yes | Address to validate |
| int | network_version | No | Version of the network, defaults to the version of the selected network |

#### Return Value

`<class 'bool'>`

## crypto.identity.private_key.PrivateKey

### `__init__()`

```python
def __init__(self, private_key):
```

Create a new private key. The `public_key` attribute holds the matching compressed public key in hex format.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | private_key | Yes | Private key in hex format |

#### Return Value

`<class 'crypto.identity.private_key.PrivateKey'>`

### `sign()`

```python
def sign(self, message):
```

Sign a message with this private key, using ECDSA.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| bytes | message | Yes | Data you want to sign |

#### Return Value

`<class 'str'>`

### `to_hex()`

```python
def to_hex(self):
```

Get the private key in hex format.

#### Return Value

`<class 'str'>`

### `from_passphrase()`

```python
@classmethod
def from_passphrase(cls, passphrase):
```

Create a private key from a passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | passphrase | Yes | Passphrase |

#### Return Value

`<class 'crypto.identity.private_key.PrivateKey'>`

### `from_hex()`

```python
@classmethod
def from_hex(cls, private_key):
```

Create a private key from a private key in hex format.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | private_key | Yes | Private key in hex format |

#### Return Value

`<class 'crypto.identity.private_key.PrivateKey'>`

## crypto.identity.public_key.PublicKey

### `__init__()`

```python
def __init__(self, public_key):
```

Create a new public key.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | public_key | Yes | Public key in hex format |

#### Return Value

`<class 'crypto.identity.public_key.PublicKey'>`

### `to_hex()`

```python
def to_hex(self):
```

Get the compressed public key in hex format.

#### Return Value

`<class 'str'>`

### `from_passphrase()`

```python
@classmethod
def from_passphrase(cls, passphrase):
```

Get the compressed public key of a passphrase in hex format. Unlike `from_hex()`, this returns a string and not a `PublicKey` instance.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | passphrase | Yes | Passphrase |

#### Return Value

`<class 'str'>`

### `from_hex()`

```python
@classmethod
def from_hex(cls, public_key):
```

Create a public key from a public key in hex format.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | public_key | Yes | Public key in hex format |

#### Return Value

`<class 'crypto.identity.public_key.PublicKey'>`

## crypto.identity.wif

### `wif_from_passphrase()`

```python
def wif_from_passphrase(passphrase, network_wif=None):
```

Get the WIF of a passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | passphrase | Yes | Passphrase |
| int | network_wif | No | WIF of the network, defaults to the WIF of the selected network |

#### Return Value

`<class 'str'>`

## crypto.networks

The networks that can be passed to `set_network()`. Each network is a class with the `epoch`, `version` and `wif` attributes.

| Class | Version | WIF |
| :--- | :--- | :--- |
| `crypto.networks.devnet.Devnet` | `30` | `170` |
| `crypto.networks.mainnet.Mainnet` | `23` | `170` |
| `crypto.networks.testnet.Testnet` | `23` | `186` |

## crypto.transactions.builder.base.BaseTransactionBuilder

All transaction builders extend this class. The transaction that is being built is available as the `transaction` attribute, which is a `crypto.transactions.transaction.Transaction`.

### `to_dict()`

```python
def to_dict(self):
```

Convert the transaction to its dictionary representation. Only attributes that are set are included.

#### Return Value

`<class 'dict'>`

### `to_json()`

```python
def to_json(self):
```

Convert the transaction to its JSON representation.

#### Return Value

`<class 'str'>`

### `schnorr_sign()`

```python
def schnorr_sign(self, passphrase):
```

Sign the transaction with a Schnorr signature. This also sets the sender public key and the id of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | passphrase | Yes | Passphrase associated with the account sending this transaction |

#### Return Value

`<class 'NoneType'>`

### `second_sign()`

```python
def second_sign(self, passphrase):
```

Add a second signature to the transaction, after it was signed with `schnorr_sign()`. This also updates the id of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | passphrase | Yes | Second passphrase associated with the account sending this transaction |

#### Return Value

`<class 'NoneType'>`

### `multi_sign()`

```python
def multi_sign(self, passphrase, index):
```

Add a signature of a participant to the `signatures` list of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | passphrase | Yes | Passphrase of the participant |
| int | index | Yes | Index of the participant, starting at 0. Pass `-1` to use the number of signatures that were already added |

#### Return Value

`<class 'NoneType'>`

### `schnorr_verify()`

```python
def schnorr_verify(self):
```

Verify the signature of the transaction. Raises an `ArkInvalidTransaction` exception if the signature is invalid.

#### Return Value

`<class 'bool'>`

### `schnorr_verify_second()`

```python
def schnorr_verify_second(self, secondPublicKey):
```

Verify the second signature of the transaction. Raises an `ArkInvalidTransaction` exception if the second signature is invalid.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | secondPublicKey | Yes | Second public key of the sender in hex format |

#### Return Value

`<class 'bool'>`

### `schnorr_verify_multisig()`

```python
def schnorr_verify_multisig(self):
```

Verify the signature of a transaction that includes multi signatures. Raises an `ArkInvalidTransaction` exception if the signature is invalid.

#### Return Value

`<class 'bool'>`

### `set_nonce()`

```python
def set_nonce(self, nonce):
```

Set the nonce of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | nonce | Yes | Sequential nonce of the transaction |

#### Return Value

`<class 'NoneType'>`

### `set_amount()`

```python
def set_amount(self, amount):
```

Set the amount of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | amount | Yes | Amount of the transaction |

#### Return Value

`<class 'NoneType'>`

### `set_sender_public_key()`

```python
def set_sender_public_key(self, public_key):
```

Set the sender public key of the transaction. `schnorr_sign()` overwrites it with the public key of the passphrase.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | public_key | Yes | Public key of the sender in hex format |

#### Return Value

`<class 'NoneType'>`

### `set_expiration()`

```python
def set_expiration(self, expiration):
```

Set the expiration of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | expiration | Yes | Expiration of the transaction |

#### Return Value

`<class 'NoneType'>`

### `set_type_group()`

```python
def set_type_group(self, type_group):
```

Set the type group of the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int, TRANSACTION_TYPE_GROUP | type_group | Yes | Type group of the transaction |

#### Return Value

`<class 'NoneType'>`

## crypto.transactions.builder.delegate_registration.DelegateRegistration

### `__init__()`

```python
def __init__(self, username, fee=None):
```

Create a new delegate registration transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | username | Yes | Delegate username |
| int | fee | No | Transaction fee |

#### Return Value

`<class 'crypto.transactions.builder.delegate_registration.DelegateRegistration'>`

## crypto.transactions.builder.delegate_resignation.DelegateResignation

### `__init__()`

```python
def __init__(self, fee=None):
```

Create a new delegate resignation transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | fee | No | Transaction fee |

#### Return Value

`<class 'crypto.transactions.builder.delegate_resignation.DelegateResignation'>`

### `get_type_group()`

```python
def get_type_group(self):
```

Get the type group of the transaction.

#### Return Value

`<class 'int'>`

## crypto.transactions.builder.ipfs.IPFS

### `__init__()`

```python
def __init__(self, ipfs_id, fee=None):
```

Create a new IPFS transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | ipfs_id | Yes | IPFS hash |
| int | fee | No | Transaction fee |

#### Return Value

`<class 'crypto.transactions.builder.ipfs.IPFS'>`

### `get_type_group()`

```python
def get_type_group(self):
```

Get the type group of the transaction.

#### Return Value

`<class 'int'>`

## crypto.transactions.builder.multi_payment.MultiPayment

### `__init__()`

```python
def __init__(self, vendorField=None, fee=None):
```

Create a new multi payment transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | vendorField | No | Vendor field, at most 255 bytes |
| int | fee | No | Transaction fee |

#### Return Value

`<class 'crypto.transactions.builder.multi_payment.MultiPayment'>`

### `get_type_group()`

```python
def get_type_group(self):
```

Get the type group of the transaction.

#### Return Value

`<class 'int'>`

### `add_payment()`

```python
def add_payment(self, amount, recipient_id):
```

Add a payment to the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | amount | Yes | Amount of the payment |
| str | recipient_id | Yes | Address of the recipient |

#### Return Value

`<class 'NoneType'>`

## crypto.transactions.builder.multi_signature_registration.MultiSignatureRegistration

### `__init__()`

```python
def __init__(self, fee=None):
```

Create a new multi signature registration transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | fee | No | Transaction fee, which `set_public_keys()` multiplies by the number of participants plus one |

#### Return Value

`<class 'crypto.transactions.builder.multi_signature_registration.MultiSignatureRegistration'>`

### `set_min()`

```python
def set_min(self, minimum_participants):
```

Set the minimum number of participants that have to sign a transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| int | minimum_participants | Yes | Minimum number of participants |

#### Return Value

`<class 'NoneType'>`

### `set_public_keys()`

```python
def set_public_keys(self, public_keys):
```

Set the public keys of the participants. The fee of the transaction is multiplied by the number of public keys plus one.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| list | public_keys | Yes | Public keys of the participants in hex format |

#### Return Value

`<class 'NoneType'>`

### `add_participant()`

```python
def add_participant(self, public_key):
```

Add the public key of a participant. The fee of the transaction is set to the default multi signature registration fee multiplied by the number of public keys plus one.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | public_key | Yes | Public key of the participant in hex format |

#### Return Value

`<class 'NoneType'>`

## crypto.transactions.builder.second_signature_registration.SecondSignatureRegistration

### `__init__()`

```python
def __init__(self, second_passphrase, fee=None):
```

Create a new second signature registration transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | second_passphrase | Yes | Second passphrase to register |
| int | fee | No | Transaction fee |

#### Return Value

`<class 'crypto.transactions.builder.second_signature_registration.SecondSignatureRegistration'>`

## crypto.transactions.builder.transfer.Transfer

### `__init__()`

```python
def __init__(self, recipientId, amount, vendorField=None, fee=None):
```

Create a new transfer transaction. Raises a `ValueError` if the amount is not a positive integer.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | recipientId | Yes | Address of the recipient |
| int | amount | Yes | Amount of the transaction |
| str | vendorField | No | Vendor field, at most 255 bytes |
| int | fee | No | Transaction fee |

#### Return Value

`<class 'crypto.transactions.builder.transfer.Transfer'>`

## crypto.transactions.builder.vote.Vote

### `__init__()`

```python
def __init__(self, vote, fee=None):
```

Create a new vote transaction. Sign it with `schnorr_sign()`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | vote | Yes | Public key of the delegate, prefixed with `+` to vote or `-` to unvote |
| int | fee | No | Transaction fee |

#### Return Value

`<class 'crypto.transactions.builder.vote.Vote'>`

## crypto.transactions.deserializer.Deserializer

### `__init__()`

```python
def __init__(self, serialized):
```

Create a new deserializer.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | serialized | Yes | Serialized transaction in hex format |

#### Return Value

`<class 'crypto.transactions.deserializer.Deserializer'>`

### `deserialize()`

```python
def deserialize(self):
```

Perform AIP11 compliant deserialization. A vendor field is set as `vendorFieldHex`, and `signature` is left unset when the transaction is not signed.

#### Return Value

`<class 'crypto.transactions.transaction.Transaction'>`

## crypto.transactions.deserializers

Each transaction type has its own deserializer, which `Deserializer` uses to read the type specific data of a transaction. Each deserializer extends `crypto.transactions.deserializers.base.BaseDeserializer` and implements `deserialize()`, which returns the `Transaction` that was passed to it with the deserialized data added.

```python
def __init__(self, serialized, asset_offset, transaction):
```

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| bytes | serialized | Yes | Serialized transaction |
| int | asset_offset | Yes | Offset of the type specific data, in hex characters |
| Transaction | transaction | Yes | Transaction to add the deserialized data to |

| Transaction type | Deserializer |
| :--- | :--- |
| Transfer | `crypto.transactions.deserializers.transfer.TransferDeserializer` |
| Second Signature Registration | `crypto.transactions.deserializers.second_signature_registration.SecondSignatureRegistrationDeserializer` |
| Delegate Registration | `crypto.transactions.deserializers.delegate_registration.DelegateRegistrationDeserializer` |
| Vote | `crypto.transactions.deserializers.vote.VoteDeserializer` |
| Multi Signature Registration | `crypto.transactions.deserializers.multi_signature_registration.MultiSignatureRegistrationDeserializer` |
| IPFS | `crypto.transactions.deserializers.ipfs.IPFSDeserializer` |
| Multi Payment | `crypto.transactions.deserializers.multi_payment.MultiPaymentDeserializer` |
| Delegate Resignation | `crypto.transactions.deserializers.delegate_resignation.DelegateResignationDeserializer` |

## crypto.transactions.serializer.Serializer

### `__init__()`

```python
def __init__(self, transaction):
```

Create a new serializer. Raises an `ArkSerializerException` if no transaction data is provided.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| dict | transaction | Yes | Transaction data, such as the result of `to_dict()` |

#### Return Value

`<class 'crypto.transactions.serializer.Serializer'>`

### `serialize()`

```python
def serialize(
    self,
    skip_signature=True,
    skip_second_signature=True,
    skip_multi_signature=True,
    raw=False,
):
```

Perform AIP11 compliant serialization. The vendor field is taken from `vendorField`, or from `vendorFieldHex` when `vendorField` is not set.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| bool | skip_signature | No | Skip the signature |
| bool | skip_second_signature | No | Skip the second signature |
| bool | skip_multi_signature | No | Skip the multi signatures |
| bool | raw | No | Return the serialized transaction as `bytes` instead of a hex string |

#### Return Value

`<class 'str'>`, or `<class 'bytes'>` when `raw` is `True`

## crypto.transactions.serializers

Each transaction type has its own serializer, which `Serializer` uses to write the type specific data of a transaction. Each serializer extends `crypto.transactions.serializers.base.BaseSerializer` and implements `serialize()`, which returns the bytes that were passed to it with the serialized data appended.

```python
def __init__(self, transaction, bytes_data=bytes()):
```

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| dict | transaction | Yes | Transaction data |
| bytes | bytes_data | No | Bytes that were already serialized |

| Transaction type | Serializer |
| :--- | :--- |
| Transfer | `crypto.transactions.serializers.transfer.TransferSerializer` |
| Second Signature Registration | `crypto.transactions.serializers.second_signature_registration.SecondSignatureRegistrationSerializer` |
| Delegate Registration | `crypto.transactions.serializers.delegate_registration.DelegateRegistrationSerializer` |
| Vote | `crypto.transactions.serializers.vote.VoteSerializer` |
| Multi Signature Registration | `crypto.transactions.serializers.multi_signature_registration.MultiSignatureSerializer` |
| IPFS | `crypto.transactions.serializers.ipfs.IPFSSerializer` |
| Multi Payment | `crypto.transactions.serializers.multi_payment.MultiPaymentSerializer` |
| Delegate Resignation | `crypto.transactions.serializers.delegate_resignation.DelegateResignationSerializer` |

## crypto.transactions.transaction.Transaction

### `__init__()`

```python
def __init__(self, *args, **kwargs):
```

Create a new transaction. Keyword arguments set the matching attributes of the transaction, such as `type`, `amount`, `fee`, `nonce`, `recipientId`, `senderPublicKey`, `signature`, `vendorField` or `vendorFieldHex`. Other attributes default to `None`.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| any | \*\*kwargs | No | Transaction attributes |

#### Return Value

`<class 'crypto.transactions.transaction.Transaction'>`

### `get_id()`

```python
def get_id(self):
```

Get the id of the transaction, which is the SHA256 hash of the transaction including all of its signatures.

#### Return Value

`<class 'str'>`

### `to_dict()`

```python
def to_dict(self):
```

Convert the transaction to its dictionary representation. Only attributes that are set are included.

#### Return Value

`<class 'dict'>`

### `to_json()`

```python
def to_json(self):
```

Convert the transaction to its JSON representation.

#### Return Value

`<class 'str'>`

### `to_bytes()`

```python
def to_bytes(self, skip_signature=True, skip_second_signature=True, skip_multi_signature=True):
```

Convert the transaction to its byte representation.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| bool | skip_signature | No | Skip the signature |
| bool | skip_second_signature | No | Skip the second signature |
| bool | skip_multi_signature | No | Skip the multi signatures |

#### Return Value

`<class 'bytes'>`

### `parse_signatures()`

```python
def parse_signatures(self, serialized, start_offset):
```

Parse the signature, second signature and multi signatures of a serialized transaction and set them on the transaction.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | serialized | Yes | Serialized transaction in hex format |
| int | start_offset | Yes | Offset of the signature, in hex characters |

#### Return Value

`<class 'NoneType'>`

### `serialize()`

```python
def serialize(self, skip_signature=True, skip_second_signature=True, skip_multi_signature=True):
```

Perform AIP11 compliant serialization.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| bool | skip_signature | No | Skip the signature |
| bool | skip_second_signature | No | Skip the second signature |
| bool | skip_multi_signature | No | Skip the multi signatures |

#### Return Value

`<class 'str'>`

### `deserialize()`

```python
def deserialize(self, serialized):
```

Perform AIP11 compliant deserialization. Returns a new transaction and does not change the transaction it is called on.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | serialized | Yes | Serialized transaction in hex format |

#### Return Value

`<class 'crypto.transactions.transaction.Transaction'>`

### `verify_schnorr()`

```python
def verify_schnorr(self):
```

Verify the signature of the transaction. Raises an `ArkInvalidTransaction` exception if the signature is invalid.

#### Return Value

`<class 'bool'>`

### `verify_schnorr_secondsig()`

```python
def verify_schnorr_secondsig(self, secondPublicKey):
```

Verify the second signature of the transaction. Raises an `ArkInvalidTransaction` exception if the second signature is invalid.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | secondPublicKey | Yes | Second public key of the sender in hex format |

#### Return Value

`<class 'bool'>`

### `verify_schnorr_multisig()`

```python
def verify_schnorr_multisig(self):
```

Verify the signature of a transaction that includes multi signatures. Raises an `ArkInvalidTransaction` exception if the signature is invalid.

#### Return Value

`<class 'bool'>`

## crypto.utils.message.Message

### `__init__()`

```python
def __init__(self, **kwargs):
```

Create a new message. Raises a `TypeError` for any other keyword argument.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str | message | Yes | Message |
| str | signature | Yes | Signature in hex format |
| str | publicKey | Yes | Public key of the signer in hex format. `publickey` is accepted as well |

#### Return Value

`<class 'crypto.utils.message.Message'>`

### `sign()`

```python
@classmethod
def sign(cls, message, passphrase):
```

Sign a message with the private key of a passphrase, using ECDSA.

#### Parameters

| Type | Name | Required | Description |
| :--- | :--- | :--- | :--- |
| str, bytes | message | Yes | Message |
| str, bytes | passphrase | Yes | Passphrase |

#### Return Value

`<class 'crypto.utils.message.Message'>`

### `verify()`

```python
def verify(self):
```

Verify the signature of the message.

#### Return Value

`<class 'bool'>`

### `to_dict()`

```python
def to_dict(self):
```

Convert the message to its dictionary representation, with the `publicKey` (or `publickey`), `signature` and `message` keys.

#### Return Value

`<class 'dict'>`

### `to_json()`

```python
def to_json(self):
```

Convert the message to its JSON representation.

#### Return Value

`<class 'str'>`

## crypto.utils.slot

### `get_time()`

```python
def get_time():
```

Get the number of seconds between the epoch of the selected network and now.

#### Return Value

`<class 'int'>`

### `get_epoch()`

```python
def get_epoch():
```

Get the epoch of the selected network.

#### Return Value

`<class 'datetime.datetime'>`
