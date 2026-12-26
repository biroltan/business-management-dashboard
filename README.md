# Business Operations Dashboard

Local PHP and SQLite RFQ dashboard with prepared statements, quote transitions and synthetic records.

Version **0.1.0**. A new portfolio demo by Birol Tan, informed by source-reviewed business workflows. This repository contains a deliberately smaller, newly authored implementation; it is not a production-system export. All bundled records and examples are synthetic.

## Business problem

Teams need reviewable operational workflows with clear state, repeatable validation and safe failure behavior. This demo makes the relevant decisions inspectable before connecting real systems.

## Working features

- Synthetic RFQ pipeline and customer overview
- Integer-cent quotation calculation and validated state transitions
- PDO prepared statements and transaction-based quote creation
- Read-only local dashboard with escaped output

## Quick start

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

## Architecture and usage

See [architecture](docs/ARCHITECTURE.md), [installation](docs/INSTALLATION.md), [configuration](docs/CONFIGURATION.md), [user guide](docs/USER_GUIDE.md), [API](docs/API.md) and [security notes](SECURITY.md). The screenshot below was captured from the running synthetic PHP demo.

![Synthetic local dashboard](screenshots/demo.jpg)

## Verification

The test command exercises real implementation paths with synthetic data and local temporary databases. A local verification record accompanies this release preparation. GitHub CI is a manually triggered [verification workflow](https://github.com/biroltan/business-management-dashboard/actions/workflows/ci.yml); inspect the workflow page for its latest result. There is no production deployment step or production secret.

## Known limitations

- Single-user local demonstration; no login or remote deployment is included.
- The web UI is read-only; mutation workflows are exercised through the service API and CLI tests.
- SQLite demonstrates the data layer; it is not a copy of a production MySQL database.
- No invoices, payments, customer messages or external services are connected.

## Roadmap

Evaluate authenticated multi-user review, deployment hardening and real service adapters under a separate scope. These are planned capabilities.

## License

Licensed under the [MIT License](LICENSE). Copyright (c) 2026 Birol Tan. The license covers this newly authored demo; original commercial applications, private data and third-party assets are not included.

## Author and commercial support

Birol Tan builds custom business automation, integrations and operational tools. Implementation, adaptation and technical consulting are available with an agreed scope.

- Website: [biroltan.com](https://biroltan.com)
- Professional email: [biroltan@biroltan.com](mailto:biroltan@biroltan.com)
