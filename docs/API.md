# Implementation API

`Portfolio\Operations::memory()` creates a local in-memory SQLite store. The constructor also accepts an explicitly supplied PDO SQLite connection for isolated tests or adaptation.

`customer(name, email) -> int` validates a bounded name and email before inserting with parameters. `rfq(customerId, product, quantity) -> int` requires an existing customer, bounded product and quantity 1 to 10000.

`quote(rfqId, unitCents) -> array` creates a quotation and changes state in one transaction. Repeating the same RFQ and price returns the existing quotation; a different price is rejected. Prices use integer cents; no foreign exchange or tax calculation is implemented.

`approve(rfqId)` permits only quoted RFQs to transition to approved. `rows()` and `summary()` expose read-only pipeline records. `Portfolio\escape()` protects HTML output. `Portfolio\demo()` creates fictional records in memory.

The web entry point supports GET only. It has no mutation forms, session, authentication or HTTP service API. Browser filtering operates on already-rendered synthetic rows using text content.
