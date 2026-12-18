---
title: Installation
---

# Installation

The Python SDKs run on **Python 3.11 or newer**. Python can be downloaded [here](https://www.python.org/downloads/).

| Package | PyPI name | Minimum Python version |
| :--- | :--- | :--- |
| Crypto SDK 3.0.0 | [`arkecosystem-crypto`](https://pypi.org/project/arkecosystem-crypto/) | Python 3.11 |
| Client SDK 3.0.0 | [`arkecosystem-client`](https://pypi.org/project/arkecosystem-client/) | Python 3.11 |

For further information on how to install Python on your operating system:

[Windows guide](https://docs.python.org/3/using/windows.html)

[Unix guide](https://docs.python.org/3/using/unix.html)

[macOS guide](https://docs.python.org/3/using/mac.html)

On macOS you can also install Python through [Homebrew](https://brew.sh/) by running `brew install python`.

## Install `pip`

> pip is the standard package manager for Python. It allows you to install and manage additional packages that are not part of the Python standard library.

The installers from [python.org](https://www.python.org/downloads/) and Homebrew already include pip. On Linux, pip is usually packaged separately from Python:

_Debian / Ubuntu_:

```bash
sudo apt install python3-pip python3-venv
```

_Fedora / CentOS / RHEL_:

```bash
sudo dnf install python3-pip
```

_Arch Linux_:

```bash
sudo pacman -S python-pip
```

_openSUSE_:

```bash
sudo zypper install python3-pip
```

If pip is still missing, you can install it with `python3 -m ensurepip --upgrade`.

> You can verify that `pip` was installed properly by running `python3 -m pip --version` in your terminal, which should return the version of the installed `pip` program and the Python version it belongs to.

Once Python and pip are installed, add the SDKs to your project as described in the [Crypto](/docs/sdk/python/crypto/intro) and [Client](/docs/sdk/python/client/intro) getting started guides.
