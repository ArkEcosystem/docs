---
title: Complementary Examples
---

# Complementary Examples

## Prerequisites

Before we get started we need to make sure that all of the required dependencies are installed. These dependencies are the [Crypto SDK](/docs/sdk/java/crypto/api-documentation) and [Client SDK](/docs/sdk/java/client/api-documentation). You can head on over to their documentations to read more about them but for now we are only concerned with installing them to get up and running.

Open your project and include the following dependencies for both SDKs. Both require Java 8 or newer. If you encounter any errors, please [open an issue](https://github.com/ArkEcosystem/core/issues/new) with as much information as you can provide so that our developers can have a look and get to the bottom of the issue.

### Gradle

```java
implementation 'org.arkecosystem:crypto:3.0.0'
```

```java
implementation 'org.arkecosystem:client:3.0.0'
```

### Maven

```markup
<dependency>
  <groupId>org.arkecosystem</groupId>
  <artifactId>crypto</artifactId>
  <version>3.0.0</version>
</dependency>
```

```markup
<dependency>
  <groupId>org.arkecosystem</groupId>
  <artifactId>client</artifactId>
  <version>3.0.0</version>
</dependency>
```

## Complementary Examples

Every example below follows the same steps: select the network, connect to a node, retrieve the next nonce of the sender, build and sign the transaction, and broadcast it.

### Transfer - Creating and Broadcasting

```java
import org.arkecosystem.client.Connection;
import org.arkecosystem.crypto.configuration.Network;
import org.arkecosystem.crypto.networks.Devnet;
import org.arkecosystem.crypto.transactions.builder.TransferBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class Transfer {
    public static void main(String[] args) throws IOException {
        // Set the network
        Network.set(new Devnet());

        // Make configurations and connect to the node
        Map<String, Object> configurations = new HashMap<>();
        configurations.put("host", "https://dexplorer.ark.io/api/");
        Connection connection = new Connection(configurations);

        // Retrieve the sequential nonce and increment it by one
        Map<String, Object> wallet = (Map<String, Object>) connection.api()
                .wallets
                .show("YOUR_SENDER_WALLET_ADDRESS")
                .get("data");
        long nonce = Long.parseLong(wallet.get("nonce").toString()) + 1;

        // Create the transaction
        Transaction transaction = new TransferBuilder()
                .recipient("Address of Recipient")
                .amount(100_000_000L)
                .vendorField("This is a transaction from Java")
                .nonce(nonce)
                .sign("this is a top secret passphrase")
                .transaction;

        // Add transaction to payload
        List<Map<String, ?>> payload = new ArrayList<>();
        payload.add(transaction.toHashMap());

        // Broadcast the transaction
        Map<String, Object> broadcastResponse = connection.api().transactions.create(payload);

        // Log the response
        System.out.println(broadcastResponse);
    }
}
```

<x-alert type="info">
The vendorField is optional and limited to 255 bytes. It can be a good idea to add a vendor field to your transactions if you want to be able to easily track them in the future.
</x-alert>

### Second Signature - Creating and Broadcasting

```java
import org.arkecosystem.client.Connection;
import org.arkecosystem.crypto.configuration.Network;
import org.arkecosystem.crypto.networks.Devnet;
import org.arkecosystem.crypto.transactions.builder.SecondSignatureRegistrationBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class SecondSignature {
    public static void main(String[] args) throws IOException {
        // Set the network
        Network.set(new Devnet());

        // Make configurations and connect to the node
        Map<String, Object> configurations = new HashMap<>();
        configurations.put("host", "https://dexplorer.ark.io/api/");
        Connection connection = new Connection(configurations);

        // Retrieve the sequential nonce and increment it by one
        Map<String, Object> wallet = (Map<String, Object>) connection.api()
                .wallets
                .show("YOUR_SENDER_WALLET_ADDRESS")
                .get("data");
        long nonce = Long.parseLong(wallet.get("nonce").toString()) + 1;

        // Create the transaction
        Transaction transaction = new SecondSignatureRegistrationBuilder()
                .signature("this is a top secret second passphrase")
                .nonce(nonce)
                .sign("this is a top secret passphrase")
                .transaction;

        // Add transaction to payload
        List<Map<String, ?>> payload = new ArrayList<>();
        payload.add(transaction.toHashMap());

        // Broadcast the transaction
        Map<String, Object> broadcastResponse = connection.api().transactions.create(payload);

        // Log the response
        System.out.println(broadcastResponse);
    }
}
```

### Delegate Registration - Creating and Broadcasting

```java
import org.arkecosystem.client.Connection;
import org.arkecosystem.crypto.configuration.Network;
import org.arkecosystem.crypto.networks.Devnet;
import org.arkecosystem.crypto.transactions.builder.DelegateRegistrationBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class DelegateRegistration {
    public static void main(String[] args) throws IOException {
        // Set the network
        Network.set(new Devnet());

        // Make configurations and connect to the node
        Map<String, Object> configurations = new HashMap<>();
        configurations.put("host", "https://dexplorer.ark.io/api/");
        Connection connection = new Connection(configurations);

        // Retrieve the sequential nonce and increment it by one
        Map<String, Object> wallet = (Map<String, Object>) connection.api()
                .wallets
                .show("YOUR_SENDER_WALLET_ADDRESS")
                .get("data");
        long nonce = Long.parseLong(wallet.get("nonce").toString()) + 1;

        // Create the transaction
        Transaction transaction = new DelegateRegistrationBuilder()
                .username("johndoe")
                .nonce(nonce)
                .sign("this is a top secret passphrase")
                .transaction;

        // Add transaction to payload
        List<Map<String, ?>> payload = new ArrayList<>();
        payload.add(transaction.toHashMap());

        // Broadcast the transaction
        Map<String, Object> broadcastResponse = connection.api().transactions.create(payload);

        // Log the response
        System.out.println(broadcastResponse);
    }
}
```

### Vote - Creating and Broadcasting

```java
import org.arkecosystem.client.Connection;
import org.arkecosystem.crypto.configuration.Network;
import org.arkecosystem.crypto.networks.Devnet;
import org.arkecosystem.crypto.transactions.builder.VoteBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class Vote {
    public static void main(String[] args) throws IOException {
        // Set the network
        Network.set(new Devnet());

        // Make configurations and connect to the node
        Map<String, Object> configurations = new HashMap<>();
        configurations.put("host", "https://dexplorer.ark.io/api/");
        Connection connection = new Connection(configurations);

        // Retrieve the sequential nonce and increment it by one
        Map<String, Object> wallet = (Map<String, Object>) connection.api()
                .wallets
                .show("YOUR_SENDER_WALLET_ADDRESS")
                .get("data");
        long nonce = Long.parseLong(wallet.get("nonce").toString()) + 1;

        // Create the transaction
        Transaction transaction = new VoteBuilder()
                .addVote("+public_key_of_a_delegate_wallet")
                .nonce(nonce)
                .sign("this is a top secret passphrase")
                .transaction;

        // Add transaction to payload
        List<Map<String, ?>> payload = new ArrayList<>();
        payload.add(transaction.toHashMap());

        // Broadcast the transaction
        Map<String, Object> broadcastResponse = connection.api().transactions.create(payload);

        // Log the response
        System.out.println(broadcastResponse);
    }
}
```

<x-alert type="info">
Note the **plus** prefix for the public key that is passed to the **addVote** function. This prefix denotes that this is a transaction to add a vote to the given delegate.
</x-alert>

### Unvote - Creating and Broadcasting

```java
import org.arkecosystem.client.Connection;
import org.arkecosystem.crypto.configuration.Network;
import org.arkecosystem.crypto.networks.Devnet;
import org.arkecosystem.crypto.transactions.builder.VoteBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class Unvote {
    public static void main(String[] args) throws IOException {
        // Set the network
        Network.set(new Devnet());

        // Make configurations and connect to the node
        Map<String, Object> configurations = new HashMap<>();
        configurations.put("host", "https://dexplorer.ark.io/api/");
        Connection connection = new Connection(configurations);

        // Retrieve the sequential nonce and increment it by one
        Map<String, Object> wallet = (Map<String, Object>) connection.api()
                .wallets
                .show("YOUR_SENDER_WALLET_ADDRESS")
                .get("data");
        long nonce = Long.parseLong(wallet.get("nonce").toString()) + 1;

        // Create the transaction
        Transaction transaction = new VoteBuilder()
                .addVote("-public_key_of_a_delegate_wallet")
                .nonce(nonce)
                .sign("this is a top secret passphrase")
                .transaction;

        // Add transaction to payload
        List<Map<String, ?>> payload = new ArrayList<>();
        payload.add(transaction.toHashMap());

        // Broadcast the transaction
        Map<String, Object> broadcastResponse = connection.api().transactions.create(payload);

        // Log the response
        System.out.println(broadcastResponse);
    }
}
```

<x-alert type="info">
Note the **minus** prefix for the public key that is passed to the **addVote** function. This prefix denotes that this is a transaction to remove a vote from the given delegate.
</x-alert>

### IPFS - Creating and Broadcasting

```java
import org.arkecosystem.client.Connection;
import org.arkecosystem.crypto.configuration.Network;
import org.arkecosystem.crypto.networks.Devnet;
import org.arkecosystem.crypto.transactions.builder.IpfsBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class Ipfs {
    public static void main(String[] args) throws IOException {
        // Set the network
        Network.set(new Devnet());

        // Make configurations and connect to the node
        Map<String, Object> configurations = new HashMap<>();
        configurations.put("host", "https://dexplorer.ark.io/api/");
        Connection connection = new Connection(configurations);

        // Retrieve the sequential nonce and increment it by one
        Map<String, Object> wallet = (Map<String, Object>) connection.api()
                .wallets
                .show("YOUR_SENDER_WALLET_ADDRESS")
                .get("data");
        long nonce = Long.parseLong(wallet.get("nonce").toString()) + 1;

        // Create the transaction
        Transaction transaction = new IpfsBuilder()
                .ipfsAsset("QmR45FmbVVrixReBwJkhEKde2qwHYaQzGxu4ZoDeswuF9c")
                .nonce(nonce)
                .sign("this is a top secret passphrase")
                .transaction;

        // Add transaction to payload
        List<Map<String, ?>> payload = new ArrayList<>();
        payload.add(transaction.toHashMap());

        // Broadcast the transaction
        Map<String, Object> broadcastResponse = connection.api().transactions.create(payload);

        // Log the response
        System.out.println(broadcastResponse);
    }
}
```

### Multi Payment - Creating and Broadcasting

```java
import org.arkecosystem.client.Connection;
import org.arkecosystem.crypto.configuration.Network;
import org.arkecosystem.crypto.networks.Devnet;
import org.arkecosystem.crypto.transactions.builder.MultiPaymentBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class MultiPayment {
    public static void main(String[] args) throws IOException {
        // Set the network
        Network.set(new Devnet());

        // Make configurations and connect to the node
        Map<String, Object> configurations = new HashMap<>();
        configurations.put("host", "https://dexplorer.ark.io/api/");
        Connection connection = new Connection(configurations);

        // Retrieve the sequential nonce and increment it by one
        Map<String, Object> wallet = (Map<String, Object>) connection.api()
                .wallets
                .show("YOUR_SENDER_WALLET_ADDRESS")
                .get("data");
        long nonce = Long.parseLong(wallet.get("nonce").toString()) + 1;

        // Create the transaction
        Transaction transaction = new MultiPaymentBuilder()
                .addPayment("Address of Recipient Wallet 1", 100_000_000L)
                .addPayment("Address of Recipient Wallet 2", 100_000_000L)
                .addPayment("Address of Recipient Wallet 3", 100_000_000L)
                .nonce(nonce)
                .sign("this is a top secret passphrase")
                .transaction;

        // Add transaction to payload
        List<Map<String, ?>> payload = new ArrayList<>();
        payload.add(transaction.toHashMap());

        // Broadcast the transaction
        Map<String, Object> broadcastResponse = connection.api().transactions.create(payload);

        // Log the response
        System.out.println(broadcastResponse);
    }
}
```

<x-alert type="info">
A multi payment holds at most 64 payments.
</x-alert>

### Delegate Resignation - Creating and Broadcasting

```java
import org.arkecosystem.client.Connection;
import org.arkecosystem.crypto.configuration.Network;
import org.arkecosystem.crypto.networks.Devnet;
import org.arkecosystem.crypto.transactions.builder.DelegateResignationBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class DelegateResignation {
    public static void main(String[] args) throws IOException {
        // Set the network
        Network.set(new Devnet());

        // Make configurations and connect to the node
        Map<String, Object> configurations = new HashMap<>();
        configurations.put("host", "https://dexplorer.ark.io/api/");
        Connection connection = new Connection(configurations);

        // Retrieve the sequential nonce and increment it by one
        Map<String, Object> wallet = (Map<String, Object>) connection.api()
                .wallets
                .show("YOUR_SENDER_WALLET_ADDRESS")
                .get("data");
        long nonce = Long.parseLong(wallet.get("nonce").toString()) + 1;

        // Create the transaction
        Transaction transaction = new DelegateResignationBuilder()
                .nonce(nonce)
                .sign("this is a top secret passphrase")
                .transaction;

        // Add transaction to payload
        List<Map<String, ?>> payload = new ArrayList<>();
        payload.add(transaction.toHashMap());

        // Broadcast the transaction
        Map<String, Object> broadcastResponse = connection.api().transactions.create(payload);

        // Log the response
        System.out.println(broadcastResponse);
    }
}
```

<x-alert type="info">
A delegate resignation has to be sent from the delegate wallet itself to verify its identity.
</x-alert>

### BLS Public Key Registration - Creating and Broadcasting

```java
import org.arkecosystem.client.Connection;
import org.arkecosystem.crypto.configuration.Network;
import org.arkecosystem.crypto.networks.Devnet;
import org.arkecosystem.crypto.transactions.builder.BlsPublicKeyRegistrationBuilder;
import org.arkecosystem.crypto.transactions.types.Transaction;

import java.io.IOException;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class BlsPublicKeyRegistration {
    public static void main(String[] args) throws IOException {
        // Set the network
        Network.set(new Devnet());

        // Make configurations and connect to the node
        Map<String, Object> configurations = new HashMap<>();
        configurations.put("host", "https://dexplorer.ark.io/api/");
        Connection connection = new Connection(configurations);

        // Retrieve the sequential nonce and increment it by one
        Map<String, Object> wallet = (Map<String, Object>) connection.api()
                .wallets
                .show("YOUR_SENDER_WALLET_ADDRESS")
                .get("data");
        long nonce = Long.parseLong(wallet.get("nonce").toString()) + 1;

        // Create the transaction
        Transaction transaction = new BlsPublicKeyRegistrationBuilder()
                .newBlsPublicKey("96 character hex BLS public key of the validator")
                .nonce(nonce)
                .sign("this is a top secret passphrase")
                .transaction;

        // Add transaction to payload
        List<Map<String, ?>> payload = new ArrayList<>();
        payload.add(transaction.toHashMap());

        // Broadcast the transaction
        Map<String, Object> broadcastResponse = connection.api().transactions.create(payload);

        // Log the response
        System.out.println(broadcastResponse);
    }
}
```

<x-alert type="info">
Instead of passing the BLS public key, you can derive it from the validator passphrase with **newBlsPassphrase**, which requires Java 11 or newer and the optional `foundation.icon:blst-java` dependency. When replacing a registered key, also pass the current key with **oldBlsPublicKey** or **oldBlsPassphrase**.
</x-alert>
