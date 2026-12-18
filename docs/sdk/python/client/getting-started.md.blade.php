---
title: Getting Started
---

## Python installation

The client requires **Python 3.11 or newer**. Python can be downloaded [here](https://www.python.org/downloads/).

For further information on how to install Python on your operating system:

[Windows guide](https://docs.python.org/3/using/windows.html)

[Unix guide](https://docs.python.org/3/using/unix.html)

[macOS guide](https://docs.python.org/3/using/mac.html)

On macOS you can also install Python through [Homebrew](https://brew.sh/) by running `brew install python`.

## pip

> pip is the standard package manager for Python. It allows you to install and manage additional packages that are not
> part of the Python standard library.

### Install `pip`

The installers from [python.org](https://www.python.org/downloads/) and Homebrew already include pip. On Linux, pip is usually packaged separately from Python:

*Debian / Ubuntu*:

```bash
sudo apt install python3-pip python3-venv
```

*Fedora / CentOS / RHEL*:

```bash
sudo dnf install python3-pip
```

*Arch Linux*:

```bash
sudo pacman -S python-pip
```

*openSUSE*:

```bash
sudo zypper install python3-pip
```

If pip is still missing, you can install it with `python3 -m ensurepip --upgrade`.

> You can verify that `pip` was installed properly by running `python3 -m pip --version` in your terminal, which
> should return the version of the installed `pip` program and the Python version it belongs to.

### Install package with `pip`

```bash
pip install arkecosystem-client==3.0.0
```

## Development

1. Fork the [package](https://github.com/ArkEcosystem/python-client).

2. Clone the forked repository.

```bash
git clone https://github.com/<githubusername>/python-client
```

<!-- markdownlint-disable MD029 -->
3. Next, move into the freshly cloned directory.
<!-- markdownlint-enable MD029 -->

```bash
cd python-client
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
5. Install the dependencies listed in `requirements.txt` and install the package in development mode.
<!-- markdownlint-enable MD029 -->

```bash
pip install --upgrade pip setuptools
pip install -r requirements.txt
pip install -e .
```

<!-- markdownlint-disable MD029 -->
6. Run the tests to see if everything is running as it should.
<!-- markdownlint-enable MD029 -->

```bash
pytest
```
