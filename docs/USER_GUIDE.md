# User guide

Run `php demo.php` for synthetic JSON or serve `public/` on a loopback address using the README command. Search by customer, product or state in the dashboard. Each HTTP request rebuilds the in-memory fixture; changes through the PHP service API do not persist between web requests.

Use the test command in the README for failure paths and regression checks. Keep generated local output out of Git.
