---
title: Installation - Using the Install Script
---

# Using the Install Script

A step-by-step guide on how to prepare a fully-functional **Development** environment using the install script.

---

<x-alert type="success">
If you don't have access to a Linux box you can quickly setup one on [DigitalOcean](https://cloud.digitalocean.com) and other cloud providers.
</x-alert>

<x-alert type="info">
The install script targets **Ubuntu 24.04 LTS** and **Ubuntu 26.04 LTS**. Ubuntu 22.04 LTS works as well, but its standard support ends in May 2027. The script runs on Debian and Ubuntu only, and stops on other distributions, including those based on them. See the [Server Requirements](/docs/core/installation/requirements) for details.

Upgrading an existing Core 3.13.0 node? Follow the [upgrade guide](/docs/core/releases/upgrade/node-24) instead.
</x-alert>

## Getting Started

The instructions on this page will guide you through creating a new user account with the correct privileges, installing and configuring ARK Core, then starting a relay instance and logging the output using the installation script.

Directly below is a quick summary of these install commands:

```bash
sudo adduser ark
sudo usermod -a -G sudo ark
sudo su - ark

bash <(curl -fsSL https://raw.githubusercontent.com/ArkEcosystem/core/master/install.sh)
source ~/.bashrc

pm2 install pm2-logrotate

ark relay:start

pm2 logs
```

<x-alert type="info">
The script asks whether to install **mainnet** or **devnet**. Choosing devnet installs the `rc` release and its configuration, so no further steps are needed.
</x-alert>

## Step-by-Step Installation via the Script

If you are planning to setup a new server you can execute the following steps.

### Step 1: Create a New Account

Create a new dedicated user account to manage ARK-related software.

We’ll illustrate this command as **`sudo adduser ark`** to create a user by the name of **‘ark’**, but you can chose something else, if preferred.

On your server, type the following into the command line:

```bash
sudo adduser ark
```

You'll be asked to create and confirm a new user password, and be prompted to enter the user’s full name and some other information. (_Feel free to leave them blank by pressing ‘enter’, they are all optional fields._)

When prompted to confirm, type ‘Y’ and press ‘enter’ to finish.

```bash
Adding user 'ark' ...
Adding new group 'ark' (1000) ...
Adding new user 'ark' (1000) with group 'ark' ...
Creating home directory '/home/ark' ...
Copying files from '/etc/skel' ...
Enter new UNIX password:
Retype new UNIX password:
passwd: password updated successfully
Changing the user information for ark
Enter the new value, or press ENTER for the default
    Full Name []:
    Room Number []:
    Work Phone []:
    Home Phone []:
    Other []:
Is the information correct? [Y/n] Y
```

---

### Step 2: Grant Sudo Privileges

Next, we need to make sure that our user account has all of the necessary privileges to run ARK Core properly. This will give our user account `sudo` privileges.

Type or copy-paste the following command into your terminal:

```bash
sudo usermod -a -G sudo ark
```

<x-alert type="info">
In this example we use **'ark'** for the name of the new user account, but you should use whatever username was set in previous steps above.
</x-alert>

---

### Step 3: Login as the New User

We now should switch to the user account created above, this will also land us in the user's base directory (`~/`).

Type or copy-paste the following command into your terminal:

```bash
sudo su - ark
```

---

### Step 4: Run the Installation Script

Here, we will use the `install.sh` script. This installs ARK Core and all of its dependencies onto your server, then publishes the configuration files for it.

Run the install script by copying and pasting this one line command into your terminal:

```bash
bash <(curl -fsSL https://raw.githubusercontent.com/ArkEcosystem/core/master/install.sh)
```

If you prefer to read the script before running it, download it first:

```bash
curl -fsSLO https://raw.githubusercontent.com/ArkEcosystem/core/master/install.sh
less install.sh
bash install.sh
```

You will be asked to input your user password to grant sudo privileges:

```bash
[sudo] password for ark: <input your password for user you created>
```

The script first checks that it runs in an interactive terminal on Debian or Ubuntu, and that no ARK Core is installed yet. It is meant for a clean server: if it finds an existing `ark` command or Core package, it stops without changing anything.

### Step 5: Select the Core network

Before it installs anything, the script asks which network you want to run:

```bash
Select the network:
  1) mainnet
  2) devnet
Choose mainnet or devnet:
```

Type `1` or `mainnet` for the public network, or `2` or `devnet` for the development network, and press `enter`. Your answer decides which Core release is installed:

| Network | Package |
| :------ | :------ |
| **mainnet** | `@arkecosystem/core@latest-node24` |
| **devnet** | `@arkecosystem/core@rc`, the release candidate. The devnet configuration is published automatically |

<x-alert type="warning">
The install process might take a while, don’t interrupt it, wait for it to finish.
</x-alert>

After your choice the script runs without further questions until Core is installed. Along the way it sets up the following:

| Component | Details |
| :-------- | :------ |
| **Previous Node.js** | Removes `~/.nvm`, the Ubuntu `nodejs` and `npm` packages and Node.js files under `/usr/local`, so they can't shadow the new version |
| **Node.js 24** | Installed from the NodeSource repository. The script checks afterwards that `node` reports version 24 |
| **Yarn** | Installed from the Yarn apt repository |
| **PostgreSQL 18** | Installed from the official PostgreSQL apt repository |
| **Build tools** | `build-essential`, `python-is-python3`, `libpq-dev`, `jq`, `libjemalloc-dev` and other packages needed to compile native modules |
| **Locale** | Generates `en_US.UTF-8` if it is missing and sets it system-wide with `update-locale` |
| **Time sync** | Turns on NTP with `timedatectl set-ntp true`, which keeps the server clock in sync. An accurate clock is required for forging in the correct slot |
| **PM2 7** | Installed globally with npm. See [Step 7](#step-7-set-up-log-rotation) for log rotation |
| **ARK Core** | Installed globally with Yarn. The script adds `$(yarn global bin)` to your `PATH` in `~/.bashrc` |

#### Mainnet: Confirm the Network Again

On mainnet, Core then asks for the network a second time. Select `mainnet` with the `up` or `down` arrow keys and press `enter`:

```bash
? What network do you want to operate on? › - Use arrow-keys. Return to submit.
    devnet
❯   mainnet
    testnet
```

<x-alert type="warning">
Always pick `mainnet` here. Picking another network would combine the mainnet release with that network's configuration.
</x-alert>

Then confirm by pressing `y` and `enter`:

```bash
? Can you confirm? › (y/N)
```

On devnet this prompt doesn't appear.

<x-alert type="info">
**Tinkering with 'Devnet'?** Create an Address using the [ARK Desktop Wallet](https://ark.io/download#desktop-wallet), then head over to the [ACF's](https://arkcommunity.fund) [Community Discord](https://discord.gg/arkecosystem) and visit the **`#community_bots`** channel. (_Use the **`!faucet`** command to receive DARK tokens_)
</x-alert>

### Step 6: Configuring the Core Database

The last question sets up the database:

```bash
Would you like to configure a PostgreSQL user and database now? [y/N]:
```

Press `y` and confirm with `enter`, then input the database credentials of your choosing. The password is not shown while you type it.

<x-alert type="warning">
Replace `<network_name>` with the appropriate network name (e.g. '**ark_mainnet**' or '**ark_devnet**').
</x-alert>

```bash
Database username: ark
Database password:
Database name: <network_name>
```

The script prints the username and database name, and asks you to confirm them:

```bash
Create/update these database settings? [y/N]:
```

Press `y` and `enter`. This creates a PostgreSQL role with the `CREATEDB` privilege and a database owned by it, and stores the credentials in Core's `.env` file (`CORE_DB_USERNAME`, `CORE_DB_PASSWORD` and `CORE_DB_DATABASE`).

<x-alert type="info">
If the role already exists, it gets the new password and the `CREATEDB` privilege. If the database already exists, it is kept and handed to the Core user, so Core can create its tables on PostgreSQL 15 and newer.
</x-alert>

If you skipped this step, configure the database later with `ark config:database`.

When the script is done, it prints:

```bash
Open a new shell (or run: source ~/.bashrc) to load PATH and locale changes.
```

The `ark` command is not available until you do. Load the changes in your current shell:

```bash
source ~/.bashrc
```

### Step 7: Set Up Log Rotation

The script installs `pm2-logrotate` with `sudo`, which sets it up for the `root` user instead of the PM2 that runs Core. Install it again as your Core user, so Core's logs don't grow without limit:

```bash
pm2 install pm2-logrotate
pm2 set pm2-logrotate:max_size 500M
pm2 set pm2-logrotate:compress true
pm2 set pm2-logrotate:retain 7
```

## Success

That’s it, your installation is all set! 🎉

<x-alert type="success">
**Hint:** start a relay instance and log its output by entering the following command into your terminal: **`ark relay:start && pm2 logs`**
</x-alert>

## Next Steps

* [Secure your server](/docs/core/security/intro) before you expose it to the internet, especially when running a forger.
* Syncing from scratch can take a long time. If you or someone you trust already runs a synced node, [copy their database](/docs/core/deployment/snapshots#sharing-a-database-between-servers) instead.
