<!-- Invoice Detail View -->
<div class="max-w-4xl mx-auto space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white">Invoice <?= html_escape($invoice->invoice_number) ?></h1>
        <?php
        $isc = ['draft'=>'bg-gray-100 text-gray-700','sent'=>'bg-blue-100 text-blue-700','paid'=>'bg-green-100 text-green-700','partially_paid'=>'bg-yellow-100 text-yellow-700','overdue'=>'bg-red-100 text-red-700','cancelled'=>'bg-red-100 text-red-600'];
        ?>
        <span class="inline-flex px-2.5 py-0.5 rounded-lg text-xs font-semibold mt-1 <?= $isc[$invoice->status] ?? '' ?>"><?= ucwords(str_replace('_',' ',$invoice->status)) ?></span></div>
        <div class="flex gap-2">
            <a href="<?= base_url('invoices/edit/'.$invoice->id) ?>" class="px-4 py-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 text-sm rounded-xl hover:bg-gray-50 transition-all">Edit</a>
            <a href="<?= base_url('invoices/print_invoice/'.$invoice->id) ?>" target="_blank" class="px-4 py-2 gradient-brand text-white text-sm rounded-xl shadow-lg shadow-indigo-500/20 transition-all">Print / PDF</a>
        </div>
    </div>

    <!-- Invoice Content -->
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-8">
        <div class="flex justify-between mb-8">
            <div><h2 class="text-xl font-bold text-indigo-600">SVERP CRM</h2><p class="text-sm text-gray-500 mt-1">Enterprise Solutions</p></div>
            <div class="text-right text-sm">
                <p class="text-gray-500">Invoice Date: <span class="text-gray-800 dark:text-gray-200"><?= date('M d, Y', strtotime($invoice->issue_date)) ?></span></p>
                <p class="text-gray-500">Due Date: <span class="text-gray-800 dark:text-gray-200"><?= date('M d, Y', strtotime($invoice->due_date)) ?></span></p>
            </div>
        </div>

        <div class="mb-8 p-4 bg-gray-50 dark:bg-dark-900 rounded-xl">
            <p class="text-xs text-gray-500 uppercase mb-1">Bill To</p>
            <p class="text-sm font-semibold text-gray-900 dark:text-white"><?= html_escape($invoice->client_name) ?></p>
            <p class="text-sm text-gray-600"><?= html_escape($invoice->company) ?></p>
            <p class="text-sm text-gray-600"><?= html_escape($invoice->client_email) ?></p>
            <?php if ($invoice->client_address): ?><p class="text-sm text-gray-600"><?= html_escape($invoice->client_address) ?></p><?php endif; ?>
            <?php if ($invoice->client_tax_id): ?><p class="text-sm text-gray-600">GST: <?= html_escape($invoice->client_tax_id) ?></p><?php endif; ?>
        </div>

        <!-- Items -->
        <table class="w-full mb-6">
            <thead><tr class="border-b-2 border-gray-200 dark:border-dark-600"><th class="text-left py-2 text-xs font-semibold text-gray-500 uppercase">#</th><th class="text-left py-2 text-xs font-semibold text-gray-500 uppercase">Service</th><th class="text-right py-2 text-xs font-semibold text-gray-500 uppercase">Qty</th><th class="text-right py-2 text-xs font-semibold text-gray-500 uppercase">Price</th><th class="text-right py-2 text-xs font-semibold text-gray-500 uppercase">Total</th></tr></thead>
            <tbody class="divide-y divide-gray-100 dark:divide-dark-700">
                <?php $i=1; foreach ($items as $item): ?>
                <tr><td class="py-3 text-sm text-gray-500"><?= $i++ ?></td><td class="py-3 text-sm text-gray-800 dark:text-gray-200"><?= html_escape($item->service) ?></td><td class="py-3 text-sm text-right"><?= $item->quantity ?></td><td class="py-3 text-sm text-right">₹<?= number_format($item->price, 2) ?></td><td class="py-3 text-sm text-right font-medium">₹<?= number_format($item->total, 2) ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="flex justify-end">
            <div class="w-72 space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Subtotal:</span><span class="font-medium">₹<?= number_format($invoice->subtotal, 2) ?></span></div>
                <div class="flex justify-between"><span class="text-gray-500">Tax (<?= $invoice->tax_rate ?>%):</span><span class="font-medium">₹<?= number_format($invoice->tax_amount, 2) ?></span></div>
                <?php if ($invoice->discount > 0): ?><div class="flex justify-between"><span class="text-gray-500">Discount:</span><span class="font-medium text-red-500">-₹<?= number_format($invoice->discount, 2) ?></span></div><?php endif; ?>
                <div class="flex justify-between pt-2 border-t-2 border-gray-300 dark:border-dark-500"><span class="font-bold text-gray-900 dark:text-white">Grand Total:</span><span class="font-bold text-xl text-indigo-600">₹<?= number_format($invoice->total, 2) ?></span></div>
            </div>
        </div>
    </div>

    <!-- Payments -->
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Payments</h3>
        <?php if (!empty($payments)): ?>
        <table class="w-full mb-4"><thead><tr class="border-b border-gray-100 dark:border-dark-700"><th class="text-left py-2 text-xs font-semibold text-gray-500">Date</th><th class="text-right py-2 text-xs font-semibold text-gray-500">Amount</th><th class="text-left py-2 text-xs font-semibold text-gray-500">Method</th><th class="text-left py-2 text-xs font-semibold text-gray-500">Reference</th></tr></thead>
        <tbody class="divide-y divide-gray-50 dark:divide-dark-700"><?php foreach ($payments as $p): ?>
        <tr><td class="py-2 text-sm"><?= date('M d, Y', strtotime($p->payment_date)) ?></td><td class="py-2 text-sm text-right font-medium text-emerald-600">₹<?= number_format($p->amount, 2) ?></td><td class="py-2 text-sm"><?= ucwords(str_replace('_',' ',$p->method)) ?></td><td class="py-2 text-sm text-gray-500"><?= html_escape($p->reference) ?></td></tr>
        <?php endforeach; ?></tbody></table>
        <?php else: ?><p class="text-sm text-gray-400 mb-4">No payments recorded</p><?php endif; ?>

        <!-- Add Payment Form -->
        <?php if ($invoice->status !== 'paid'): ?>
        <div class="pt-4 border-t border-gray-100 dark:border-dark-700">
            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Record Payment</h4>
            <form method="POST" action="<?= base_url('invoices/add_payment/'.$invoice->id) ?>" class="flex flex-wrap gap-3 items-end">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <div><label class="text-xs text-gray-500 mb-1 block">Amount (₹)</label><input type="number" name="amount" step="0.01" required class="px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm w-32"></div>
                <div><label class="text-xs text-gray-500 mb-1 block">Date</label><input type="date" name="payment_date" value="<?= date('Y-m-d') ?>" class="px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm"></div>
                <div><label class="text-xs text-gray-500 mb-1 block">Method</label><select name="method" class="px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm"><option value="bank_transfer">Bank Transfer</option><option value="cash">Cash</option><option value="cheque">Cheque</option><option value="online">Online</option><option value="other">Other</option></select></div>
                <div><label class="text-xs text-gray-500 mb-1 block">Reference</label><input type="text" name="reference" class="px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm w-32"></div>
                <button type="submit" class="px-4 py-2 bg-emerald-500 text-white text-sm rounded-lg hover:bg-emerald-600 transition-colors">Add Payment</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>
