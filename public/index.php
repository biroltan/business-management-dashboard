<?php
declare(strict_types=1);
require dirname(__DIR__) . '/src/Operations.php';
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; script-src 'unsafe-inline'; base-uri 'none'; frame-ancestors 'none'; form-action 'none'");
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); header('Allow: GET'); exit('Read-only local demonstration');
}
$app = Portfolio\demo(); $summary = $app->summary();
use function Portfolio\escape as e;
use function Portfolio\money;
?>
<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Business Operations Dashboard</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f2f5f9;color:#182b44;font:15px/1.6 system-ui,sans-serif}header{background:#13263f;color:#fff;padding:32px max(24px,calc((100vw - 1120px)/2))}small{letter-spacing:.15em;color:#6ee7c2}h1{font-size:34px;line-height:1.2;margin:12px 0}header p{color:#c1cfdf;margin:8px 0 18px}.badge{font-size:12px;color:#a3ffe3;background:#23504d;border-radius:20px;padding:5px 12px}main{max-width:1168px;margin:28px auto;padding:0 24px}.cards{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}.card,section{background:white;border:1px solid #dbe3ed;border-radius:12px;padding:22px}.card strong{display:block;font-size:29px}.card span{font-size:13px;color:#52637a}section{margin-top:24px}h2{font-size:20px;margin:0 0 12px}.toolbar{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:18px}input{padding:10px 14px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;width:280px}table{width:100%;border-collapse:collapse}th{text-align:left;font-weight:500;color:#68768a;font-size:12px;text-transform:uppercase;letter-spacing:.04em}td,th{padding:15px 12px;border-bottom:1px solid #e6ecf3}td small{display:block;color:#69798e;font-size:12px;letter-spacing:0}.state{border-radius:20px;padding:5px 12px;font-size:12px;background:#e8eef6;color:#314b71}.approved{background:#dbf4e9;color:#166c4d}.quoted{background:#fff0cc;color:#886116}.note{font-size:13px;color:#66788f;margin:18px 0 0}footer{font-size:13px;color:#758398;padding:20px 0}.scroll{overflow-x:auto}@media(max-width:750px){.cards{grid-template-columns:repeat(2,1fr)}.toolbar{display:block}input{width:100%}h1{font-size:27px}td,th{padding:12px 9px}}
</style>
<header><small>BIROL TAN / BUSINESS SOFTWARE</small><h1>Business Operations Dashboard</h1><p>Track synthetic enquiries, quotations and review states in a portable PHP demonstration.</p><span class="badge">SYNTHETIC DATA · LOCAL SQLITE · v0.1.0</span></header>
<main><div class="cards"><div class="card"><strong><?= e((string)$summary['rfqs']) ?></strong><span>RFQs in pipeline</span></div><div class="card"><strong><?= e((string)$summary['customers']) ?></strong><span>Synthetic customers</span></div><div class="card"><strong><?= e(money($summary['quoted_cents'])) ?></strong><span>Demo quotation value</span></div><div class="card"><strong><?= e((string)$summary['approved']) ?></strong><span>Locally approved</span></div></div>
<section><div class="toolbar"><h2>Enquiry pipeline</h2><input id="search" type="search" placeholder="Filter customer, product or status" aria-label="Filter enquiries"></div><div class="scroll"><table><thead><tr><th>Customer</th><th>Product</th><th>Qty</th><th>Quotation</th><th>State</th></tr></thead><tbody>
<?php foreach ($app->rows() as $row): ?>
<tr><td><?= e($row['customer']) ?><small><?= e($row['email']) ?></small></td><td><?= e($row['product']) ?></td><td><?= e((string)$row['quantity']) ?></td><td><?= $row['total_cents'] === null ? 'Pending' : e(money((int)$row['total_cents'])) ?></td><td><span class="state <?= e($row['state']) ?>"><?= e(ucfirst($row['state'])) ?></span></td></tr>
<?php endforeach; ?>
</tbody></table></div><p class="note">This dashboard is read-only. Quotation creation, idempotency and approval transitions are verified through the PHP service tests. The in-memory database resets on every request.</p></section>
<section><h2>Operational boundaries</h2><p>Prepared statements · Integer-cent pricing · Validated state transitions · No email delivery, payments or external API connections</p><p class="note">Single-user local demo. Authentication, persistent audit controls and production deployment require a separate implementation.</p></section><footer>Birol Tan · Custom CRM, business automation &amp; integrations</footer></main>
<script>document.getElementById('search').addEventListener('input',function(){const term=this.value.toLocaleLowerCase();document.querySelectorAll('tbody tr').forEach(row=>{row.hidden=!row.textContent.toLocaleLowerCase().includes(term);});});</script></html>
