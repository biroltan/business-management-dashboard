# Installation

Requirements: PHP 8.3+ with PDO and pdo_sqlite. No package installation or credentials are required.

```sh
php -d xdebug.mode=off demo.php
php -d xdebug.mode=off tests/run.php
```

Run commands from the repository root. The demo produces synthetic results and uses an in-memory SQLite database. Optional local viewing:

```sh
php -d xdebug.mode=off -S 127.0.0.1:8767 -t public
```

Open http://127.0.0.1:8767/. Bind only to loopback. Stop the demonstration server when finished.
