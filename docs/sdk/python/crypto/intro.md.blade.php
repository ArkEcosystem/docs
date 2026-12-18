---
title: Getting Started
---

# Crypto

## Install package with `pip`

The package is published on [PyPI](https://pypi.org/project/arkecosystem-crypto/) as `arkecosystem-crypto` and requires Python 3.11 or newer.

```bash
pip install arkecosystem-crypto==3.0.0
```

<x-alert type="info">
The crypto package depends on `base58` 2.1.1 or newer, `binary-helpers` 0.0.4 or newer and `coincurve` 21.0.0 or newer. If your project pins an older version of one of these packages, upgrade it to avoid version conflicts.
</x-alert>

## Upgrading from 2.x

Version 3.0.0 contains the following breaking changes:

- Python 3.11 or newer is now required, and `base58`, `binary-helpers` and `coincurve` now have minimum versions, see the note above.
- The HTLC Lock, Claim and Refund transaction types were removed, as HTLC only exists on devnet. This includes the `HtlcLock`, `HtlcClaim` and `HtlcRefund` builders, their serializers and deserializers, and the `TRANSACTION_HTLC_LOCK`, `TRANSACTION_HTLC_CLAIM` and `TRANSACTION_HTLC_REFUND` constants. Serialized HTLC transactions can no longer be deserialized.
- `HTLC_LOCK_EXPIRATION_TYPE` was removed from `crypto.constants`. `set_expiration()` now only accepts an integer.
- The `sign()` methods of the `Vote` and `DelegateRegistration` builders were removed, as they did not work. Use `schnorr_sign()` instead, like for every other transaction type.
- The internal `_handle_transaction_type()` and `_handle_signature()` methods of `Transaction` were removed. Use `serialize()` or `to_bytes()` instead.
- Deserializing a transaction with a vendor field now correctly sets `vendorFieldHex` to the hex encoded vendor field, which also fixes the id of these transactions. `vendorField` is not set on deserialized transactions, so decode `vendorFieldHex` to get the text:

```python
from binascii import unhexlify

from crypto.transactions.deserializer import Deserializer

transaction = Deserializer(serialized).deserialize()
vendor_field = unhexlify(transaction.vendorFieldHex).decode()
```

- Deserializing an unsigned transaction now leaves `signature` set to `None` instead of an empty string.
- `verify_schnorr_secondsig()` of `Transaction` and `schnorr_verify_second()` of the builders now return `True` when the second signature is valid, like the other verify methods. Before, they returned `None`. All verify methods raise an `ArkInvalidTransaction` exception when the signature is invalid.

Version 3.0.0 also fixes serializing transactions that only have a `vendorFieldHex`, and writes the length of the vendor field in bytes, so vendor fields with non-ASCII characters now serialize correctly.

## Development

1. Fork the [package](https://github.com/ArkEcosystem/python-crypto).
2. Clone the forked repository.

```bash
git clone https://github.com/<githubusername>/python-crypto
```

<!-- markdownlint-disable MD029 -->
3. Next, move into the freshly cloned directory.
<!-- markdownlint-enable MD029 -->

```bash
cd python-crypto
```

<!-- markdownlint-disable MD029 -->
4. Create and activate a [virtual environment](https://docs.python.org/3/library/venv.html) to keep the dependencies of the package separate from other projects.
<!-- markdownlint-enable MD029 -->

```bash
python3 -m venv venv

# On Linux and macOS
source venv/bin/activate

# On Windows
.\venv\Scripts\activate
```

<!-- markdownlint-disable MD029 -->
5. Install the package in development mode, together with its test dependencies listed in `setup.py`.
<!-- markdownlint-enable MD029 -->

```bash
pip install --upgrade pip setuptools
pip install -e ".[test]"
```

<!-- markdownlint-disable MD029 -->
6. Run the tests to see if everything is running as it should.
<!-- markdownlint-enable MD029 -->

```bash
pytest
```
