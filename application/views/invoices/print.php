<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice <?= html_escape($invoice->invoice_number) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; color:#1e293b; padding:40px; }
        .invoice-header { display:flex; justify-content:space-between; margin-bottom:40px; }
        .brand { font-size:24px; font-weight:800; color:#4f46e5; }
        .brand-sub { font-size:12px; color:#64748b; }
        .inv-meta { text-align:right; font-size:13px; color:#64748b; }
        .inv-number { font-size:20px; font-weight:700; color:#1e293b; margin-bottom:8px; }
        .bill-to { background:#f8fafc; border-radius:12px; padding:16px; margin-bottom:30px; }
        .bill-to h4 { font-size:10px; text-transform:uppercase; color:#94a3b8; margin-bottom:6px; letter-spacing:1px; }
        .bill-to p { font-size:13px; margin:2px 0; }
        table { width:100%; border-collapse:collapse; margin-bottom:30px; }
        thead th { font-size:11px; font-weight:600; text-transform:uppercase; color:#64748b; border-bottom:2px solid #e2e8f0; padding:10px 8px; text-align:left; }
        thead th:last-child, thead th:nth-child(3), thead th:nth-child(4) { text-align:right; }
        tbody td { padding:10px 8px; font-size:13px; border-bottom:1px solid #f1f5f9; }
        tbody td:last-child, tbody td:nth-child(3), tbody td:nth-child(4) { text-align:right; }
        .totals { display:flex; justify-content:flex-end; }
        .totals-box { width:260px; }
        .totals-row { display:flex; justify-content:space-between; padding:6px 0; font-size:13px; }
        .totals-row.grand { border-top:2px solid #cbd5e1; padding-top:12px; margin-top:6px; }
        .totals-row.grand span:last-child { font-size:18px; font-weight:700; color:#4f46e5; }
        .footer { margin-top:60px; text-align:center; font-size:11px; color:#94a3b8; }
        @media print { body { padding:20px; } .no-print { display:none; } }
    </style>
</head>
<body>
    <div class="no-print" style="text-align:right;margin-bottom:20px;">
        <button onclick="window.print()" style="padding:8px 20px;background:#4f46e5;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:13px;">🖨 Print / Save as PDF</button>
    </div>

    <div class="invoice-header">
        <div><div class="brand">SVERP CRM</div><div class="brand-sub">Enterprise Solutions</div></div>
        <div class="inv-meta">
            <div class="inv-number"><?= html_escape($invoice->invoice_number) ?></div>
            <div>Date: <?= date('M d, Y', strtotime($invoice->issue_date)) ?></div>
            <div>Due: <?= date('M d, Y', strtotime($invoice->due_date)) ?></div>
        </div>
    </div>

    <div class="bill-to">
        <h4>Bill To</h4>
        <p style="font-weight:600;"><?= html_escape($invoice->client_name) ?></p>
        <p><?= html_escape($invoice->company) ?></p>
        <p><?= html_escape($invoice->client_email) ?></p>
        <?php if ($invoice->client_address): ?><p><?= html_escape($invoice->client_address) ?></p><?php endif; ?>
        <?php if ($invoice->client_tax_id): ?><p>GST: <?= html_escape($invoice->client_tax_id) ?></p><?php endif; ?>
    </div>

    <table>
        <thead><tr><th>#</th><th>Service</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
        <tbody>
            <?php $i=1; foreach ($items as $item): ?>
            <tr><td><?= $i++ ?></td><td><?= html_escape($item->service) ?></td><td style="text-align:right"><?= $item->quantity ?></td><td style="text-align:right">₹<?= number_format($item->price, 2) ?></td><td style="text-align:right">₹<?= number_format($item->total, 2) ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-box">
            <div class="totals-row"><span>Subtotal:</span><span>₹<?= number_format($invoice->subtotal, 2) ?></span></div>
            <div class="totals-row"><span>Tax (<?= $invoice->tax_rate ?>%):</span><span>₹<?= number_format($invoice->tax_amount, 2) ?></span></div>
            <?php if ($invoice->discount > 0): ?><div class="totals-row"><span>Discount:</span><span style="color:#ef4444">-₹<?= number_format($invoice->discount, 2) ?></span></div><?php endif; ?>
            <div class="totals-row grand"><span>Grand Total:</span><span>₹<?= number_format($invoice->total, 2) ?></span></div>
        </div>
    </div>

    <?php if ($invoice->notes): ?>
    <div style="margin-top:30px;padding:16px;background:#f8fafc;border-radius:12px;font-size:13px;">
        <strong style="font-size:11px;text-transform:uppercase;color:#94a3b8;">Notes</strong><br>
        <p style="margin-top:6px;"><?= nl2br(html_escape($invoice->notes)) ?></p>
    </div>
    <?php endif; ?>

    <div class="footer"><p>Thank you for your business!</p><p>SVERP CRM &copy; <?= date('Y') ?></p></div>
</body>
</html>
