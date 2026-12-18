---
title: Complementary Examples
---

# Complementary Examples

## Prerequisites

Before we get started we need to make sure that all of the required dependencies are installed. These dependencies are the [Crypto SDK](/docs/sdk/python/crypto/api-documentation) and [Client SDK](/docs/sdk/python/client/api-documentation). You can head on over to their documentations to read more about them but for now we are only concerned with installing them to get up and running.

Open your project and execute the following commands to install both SDKs. Both require Python 3.11 or newer. Make sure that those complete without any errors. If you encounter any errors, please [open an issue](https://github.com/ArkEcosystem/core/issues/new) with as much information as you can provide so that our developers can have a look and get to the bottom of the issue.

```bash
pip install arkecosystem-crypto==3.0.0
pip install arkecosystem-client==3.0.0
```

Now that we're set up and ready to go we'll look into some examples for the most common tasks you'll encounter when wanting to interact with the ARK Blockchain.

Every example below follows the same steps: select the network, connect to a node, retrieve the next nonce of the sender, build and sign the transaction, and broadcast it.

## Creating and Broadcasting a Transfer

```python
from client import ArkClient
from client.exceptions import ArkHTTPException
from crypto.constants import TRANSACTION_TYPE_GROUP
from crypto.configuration.network import set_network
from crypto.networks.devnet import Devnet
from crypto.transactions.builder.transfer import Transfer

# Set your network
set_network(Devnet)

# Configure our API client
client = ArkClient('https://dexplorer.ark.io/api')

# Step 1: Retrieve the sequential nonce of the sender wallet and increment it by one
sender_wallet = client.wallets.get('YOUR_SENDER_WALLET_ADDRESS')
nonce = int(sender_wallet['data']['nonce']) + 1

# Step 2: Create the transaction
transaction = Transfer(
    recipientId='YOUR_RECIPIENT_ADDRESS',
    amount=200000000,
    vendorField="Hello World"
)
transaction.set_type_group(TRANSACTION_TYPE_GROUP.CORE)
transaction.set_nonce(nonce)
transaction.schnorr_sign('this is a top secret passphrase')

# Step 3: Broadcast the transaction and log the response
try:
    broadcast_response = client.transactions.create([transaction.to_dict()])
    print(broadcast_response)
except ArkHTTPException as exception:
    print(exception.response.json() if exception.response is not None else exception)
```

<x-alert type="info">
The vendorField is optional and limited to 255 bytes. It can be a good idea to add a vendor field to your transactions if you want to be able to easily track them in the future.
</x-alert>

## Creating and Broadcasting a Second Signature

```python
from client import ArkClient
from client.exceptions import ArkHTTPException
from crypto.constants import TRANSACTION_TYPE_GROUP
from crypto.configuration.network import set_network
from crypto.networks.devnet import Devnet
from crypto.transactions.builder.second_signature_registration import SecondSignatureRegistration

# Set your network
set_network(Devnet)

# Configure our API client
client = ArkClient('https://dexplorer.ark.io/api')

# Step 1: Retrieve the sequential nonce of the sender wallet and increment it by one
sender_wallet = client.wallets.get('YOUR_SENDER_WALLET_ADDRESS')
nonce = int(sender_wallet['data']['nonce']) + 1

# Step 2: Create the transaction
transaction = SecondSignatureRegistration('this is a top secret second passphrase')

transaction.set_type_group(TRANSACTION_TYPE_GROUP.CORE)
transaction.set_nonce(nonce)
transaction.schnorr_sign('this is a top secret passphrase')

# Step 3: Broadcast the transaction and log the response
try:
    broadcast_response = client.transactions.create([transaction.to_dict()])
    print(broadcast_response)
except ArkHTTPException as exception:
    print(exception.response.json() if exception.response is not None else exception)
```

## Creating and Broadcasting a Delegate Registration

```python
from client import ArkClient
from client.exceptions import ArkHTTPException
from crypto.constants import TRANSACTION_TYPE_GROUP
from crypto.configuration.network import set_network
from crypto.networks.devnet import Devnet
from crypto.transactions.builder.delegate_registration import DelegateRegistration

# Set your network
set_network(Devnet)

# Configure our API client
client = ArkClient('https://dexplorer.ark.io/api')

# Step 1: Retrieve the sequential nonce of the sender wallet and increment it by one
sender_wallet = client.wallets.get('YOUR_SENDER_WALLET_ADDRESS')
nonce = int(sender_wallet['data']['nonce']) + 1

# Step 2: Create the transaction
transaction = DelegateRegistration('johndoe')

transaction.set_type_group(TRANSACTION_TYPE_GROUP.CORE)
transaction.set_nonce(nonce)
transaction.schnorr_sign('this is a top secret passphrase')

# Step 3: Broadcast the transaction and log the response
try:
    broadcast_response = client.transactions.create([transaction.to_dict()])
    print(broadcast_response)
except ArkHTTPException as exception:
    print(exception.response.json() if exception.response is not None else exception)
```

## Creating and Broadcasting a Vote

```python
from client import ArkClient
from client.exceptions import ArkHTTPException
from crypto.constants import TRANSACTION_TYPE_GROUP
from crypto.configuration.network import set_network
from crypto.networks.devnet import Devnet
from crypto.transactions.builder.vote import Vote

# Set your network
set_network(Devnet)

# Configure our API client
client = ArkClient('https://dexplorer.ark.io/api')

# Step 1: Retrieve the sequential nonce of the sender wallet and increment it by one
sender_wallet = client.wallets.get('YOUR_SENDER_WALLET_ADDRESS')
nonce = int(sender_wallet['data']['nonce']) + 1

# Step 2: Create the transaction
transaction = Vote('+0296893488d335ff818391da7c450cfeb7821a4eb535b15b95808ea733915fbfb1')

transaction.set_type_group(TRANSACTION_TYPE_GROUP.CORE)
transaction.set_nonce(nonce)
transaction.schnorr_sign('this is a top secret passphrase')

# Step 3: Broadcast the transaction and log the response
try:
    broadcast_response = client.transactions.create([transaction.to_dict()])
    print(broadcast_response)
except ArkHTTPException as exception:
    print(exception.response.json() if exception.response is not None else exception)
```

<x-alert type="info">
Note the **plus** prefix for the public key that is passed to the **Vote** constructor. This prefix denotes that this is a transaction to add a vote to the given delegate.
</x-alert>

## Creating and Broadcasting an Unvote

```python
from client import ArkClient
from client.exceptions import ArkHTTPException
from crypto.constants import TRANSACTION_TYPE_GROUP
from crypto.configuration.network import set_network
from crypto.networks.devnet import Devnet
from crypto.transactions.builder.vote import Vote

# Set your network
set_network(Devnet)

# Configure our API client
client = ArkClient('https://dexplorer.ark.io/api')

# Step 1: Retrieve the sequential nonce of the sender wallet and increment it by one
sender_wallet = client.wallets.get('YOUR_SENDER_WALLET_ADDRESS')
nonce = int(sender_wallet['data']['nonce']) + 1

# Step 2: Create the transaction
transaction = Vote('-0296893488d335ff818391da7c450cfeb7821a4eb535b15b95808ea733915fbfb1')

transaction.set_type_group(TRANSACTION_TYPE_GROUP.CORE)
transaction.set_nonce(nonce)
transaction.schnorr_sign('this is a top secret passphrase')

# Step 3: Broadcast the transaction and log the response
try:
    broadcast_response = client.transactions.create([transaction.to_dict()])
    print(broadcast_response)
except ArkHTTPException as exception:
    print(exception.response.json() if exception.response is not None else exception)
```

<x-alert type="info">
Note the **minus** prefix for the public key that is passed to the **Vote** constructor. This prefix denotes that this is a transaction to remove a vote from the given delegate.
</x-alert>

## Creating and Broadcasting a Multi Signature

```python
from client import ArkClient
from client.exceptions import ArkHTTPException
from crypto.constants import TRANSACTION_TYPE_GROUP
from crypto.configuration.network import set_network
from crypto.networks.devnet import Devnet
from crypto.transactions.builder.multi_signature_registration import MultiSignatureRegistration

# Set your network
set_network(Devnet)

# Configure our API client
client = ArkClient('https://dexplorer.ark.io/api')

# Step 1: Retrieve the sequential nonce of the sender wallet and increment it by one
sender_wallet = client.wallets.get('YOUR_SENDER_WALLET_ADDRESS')
nonce = int(sender_wallet['data']['nonce']) + 1

# Step 2: Create the transaction
transaction = MultiSignatureRegistration()
transaction.set_type_group(TRANSACTION_TYPE_GROUP.CORE)
transaction.set_nonce(nonce)

transaction.set_sender_public_key('YOUR_SENDER_WALLET_PUBLIC_KEY')
transaction.set_min(2)
transaction.set_public_keys([
    'participant_1_pk',
    'participant_2_pk'
])
transaction.multi_sign('participant_1_passphrase', 0)
transaction.multi_sign('participant_2_passphrase', 1)

transaction.schnorr_sign('this is a top secret passphrase')

# Step 3: Broadcast the transaction and log the response
try:
    broadcast_response = client.transactions.create([transaction.to_dict()])
    print(broadcast_response)
except ArkHTTPException as exception:
    print(exception.response.json() if exception.response is not None else exception)
```

## Creating and Broadcasting an IPFS

```python
from client import ArkClient
from client.exceptions import ArkHTTPException
from crypto.constants import TRANSACTION_TYPE_GROUP
from crypto.configuration.network import set_network
from crypto.networks.devnet import Devnet
from crypto.transactions.builder.ipfs import IPFS

# Set your network
set_network(Devnet)

# Configure our API client
client = ArkClient('https://dexplorer.ark.io/api')

# Step 1: Retrieve the sequential nonce of the sender wallet and increment it by one
sender_wallet = client.wallets.get('YOUR_SENDER_WALLET_ADDRESS')
nonce = int(sender_wallet['data']['nonce']) + 1

# Step 2: Create the transaction
transaction = IPFS('QmYSK2JyM3RyDyB52caZCTKFR3HKniEcMnNJYdk8DQ6KKB')

transaction.set_type_group(TRANSACTION_TYPE_GROUP.CORE)
transaction.set_nonce(nonce)
transaction.schnorr_sign('this is a top secret passphrase')

# Step 3: Broadcast the transaction and log the response
try:
    broadcast_response = client.transactions.create([transaction.to_dict()])
    print(broadcast_response)
except ArkHTTPException as exception:
    print(exception.response.json() if exception.response is not None else exception)
```

## Creating and Broadcasting a Multi Payment

```python
from client import ArkClient
from client.exceptions import ArkHTTPException
from crypto.constants import TRANSACTION_TYPE_GROUP
from crypto.configuration.network import set_network
from crypto.networks.devnet import Devnet
from crypto.transactions.builder.multi_payment import MultiPayment

# Set your network
set_network(Devnet)

# Configure our API client
client = ArkClient('https://dexplorer.ark.io/api')

# Step 1: Retrieve the sequential nonce of the sender wallet and increment it by one
sender_wallet = client.wallets.get('YOUR_SENDER_WALLET_ADDRESS')
nonce = int(sender_wallet['data']['nonce']) + 1

# Step 2: Create the transaction
transaction = MultiPayment()

transaction.set_type_group(TRANSACTION_TYPE_GROUP.CORE)
transaction.set_nonce(nonce)
transaction.add_payment(1, 'D6Z26L69gdk9qYmTv5uzk3uGepigtHY4ax')
transaction.add_payment(2, 'DNjuJEDQkhrJ7cA9FZ2iVXt5anYiM8Jtc9')
transaction.schnorr_sign('this is a top secret passphrase')

# Step 3: Broadcast the transaction and log the response
try:
    broadcast_response = client.transactions.create([transaction.to_dict()])
    print(broadcast_response)
except ArkHTTPException as exception:
    print(exception.response.json() if exception.response is not None else exception)
```

## Creating and Broadcasting a Delegate Resignation

```python
from client import ArkClient
from client.exceptions import ArkHTTPException
from crypto.constants import TRANSACTION_TYPE_GROUP
from crypto.configuration.network import set_network
from crypto.networks.devnet import Devnet
from crypto.transactions.builder.delegate_resignation import DelegateResignation

# Set your network
set_network(Devnet)

# Configure our API client
client = ArkClient('https://dexplorer.ark.io/api')

# Step 1: Retrieve the sequential nonce of the sender wallet and increment it by one
sender_wallet = client.wallets.get('YOUR_SENDER_WALLET_ADDRESS')
nonce = int(sender_wallet['data']['nonce']) + 1

# Step 2: Create the transaction
transaction = DelegateResignation()

transaction.set_type_group(TRANSACTION_TYPE_GROUP.CORE)
transaction.set_nonce(nonce)
transaction.schnorr_sign('this is a top secret passphrase')

# Step 3: Broadcast the transaction and log the response
try:
    broadcast_response = client.transactions.create([transaction.to_dict()])
    print(broadcast_response)
except ArkHTTPException as exception:
    print(exception.response.json() if exception.response is not None else exception)
```

<x-alert type="info">
A delegate resignation has to be sent from the delegate wallet itself to verify its identity.
</x-alert>
