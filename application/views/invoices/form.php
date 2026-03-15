<!-- Invoice Create/Edit Form -->
<div class="max-w-4xl mx-auto space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= isset($invoice) ? 'Edit Invoice: '.$invoice->invoice_number : 'Create Invoice' ?></h1>
        <a href="<?= base_url('invoices') ?>" class="text-sm text-gray-500 hover:text-gray-700">← Back</a>
    </div>
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
        <form method="POST" id="invoiceForm">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Client *</label><select name="client_id" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach($clients as $k=>$v): ?><option value="<?=$k?>" <?=(isset($invoice)&&$invoice->client_id==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Project</label><select name="project_id" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach($projects as $k=>$v): ?><option value="<?=$k?>" <?=(isset($invoice)&&$invoice->project_id==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <?php if (isset($invoice)): ?>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Status</label><select name="status" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach(['draft'=>'Draft','sent'=>'Sent','paid'=>'Paid','overdue'=>'Overdue','cancelled'=>'Cancelled'] as $k=>$v): ?><option value="<?=$k?>" <?=($invoice->status==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <?php endif; ?>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Issue Date</label><input type="date" name="issue_date" value="<?= isset($invoice) ? $invoice->issue_date : date('Y-m-d') ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Due Date</label><input type="date" name="due_date" value="<?= isset($invoice) ? $invoice->due_date : date('Y-m-d', strtotime('+30 days')) ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Tax Rate (%)</label><input type="number" name="tax_rate" step="0.01" value="<?= isset($invoice) ? $invoice->tax_rate : '18' ?>" id="taxRate" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500" onchange="recalc()"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Discount (₹)</label><input type="number" name="discount" step="0.01" value="<?= isset($invoice) ? $invoice->discount : '0' ?>" id="discountAmt" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500" onchange="recalc()"></div>
            </div>

            <!-- Items Table -->
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Line Items</h3>
            <div class="overflow-x-auto mb-4">
                <table class="w-full" id="itemsTable">
                    <thead><tr class="border-b border-gray-200 dark:border-dark-600">
                        <th class="text-left py-2 px-2 text-xs font-semibold text-gray-500 w-2/5">Service</th>
                        <th class="text-left py-2 px-2 text-xs font-semibold text-gray-500 w-1/6">Qty</th>
                        <th class="text-left py-2 px-2 text-xs font-semibold text-gray-500 w-1/5">Price (₹)</th>
                        <th class="text-right py-2 px-2 text-xs font-semibold text-gray-500 w-1/5">Total</th>
                        <th class="w-10"></th>
                    </tr></thead>
                    <tbody id="itemsBody">
                        <?php if (isset($items) && !empty($items)): foreach ($items as $item): ?>
                        <tr class="item-row">
                            <td class="py-1.5 px-2"><input type="text" name="service[]" value="<?= html_escape($item->service) ?>" class="w-full px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm" required></td>
                            <td class="py-1.5 px-2"><input type="number" name="quantity[]" value="<?= $item->quantity ?>" step="0.01" min="0" class="w-full px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm item-qty" onchange="recalc()"></td>
                            <td class="py-1.5 px-2"><input type="number" name="price[]" value="<?= $item->price ?>" step="0.01" min="0" class="w-full px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm item-price" onchange="recalc()"></td>
                            <td class="py-1.5 px-2 text-right text-sm font-medium item-total">₹<?= number_format($item->total, 2) ?></td>
                            <td class="py-1.5 px-2"><button type="button" onclick="this.closest('tr').remove();recalc()" class="text-red-400 hover:text-red-600">×</button></td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr class="item-row">
                            <td class="py-1.5 px-2"><input type="text" name="service[]" class="w-full px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm" required></td>
                            <td class="py-1.5 px-2"><input type="number" name="quantity[]" value="1" step="0.01" min="0" class="w-full px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm item-qty" onchange="recalc()"></td>
                            <td class="py-1.5 px-2"><input type="number" name="price[]" value="0" step="0.01" min="0" class="w-full px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm item-price" onchange="recalc()"></td>
                            <td class="py-1.5 px-2 text-right text-sm font-medium item-total">₹0.00</td>
                            <td class="py-1.5 px-2"><button type="button" onclick="this.closest('tr').remove();recalc()" class="text-red-400 hover:text-red-600">×</button></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <button type="button" onclick="addRow()" class="text-sm text-indigo-500 hover:text-indigo-700 font-medium mb-6">+ Add Line Item</button>

            <!-- Totals -->
            <div class="flex justify-end">
                <div class="w-64 space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Subtotal:</span><span id="subtotalDisplay" class="font-medium">₹0.00</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Tax:</span><span id="taxDisplay" class="font-medium">₹0.00</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Discount:</span><span id="discountDisplay" class="font-medium text-red-500">-₹0.00</span></div>
                    <div class="flex justify-between pt-2 border-t border-gray-200 dark:border-dark-600"><span class="font-semibold text-gray-900 dark:text-white">Grand Total:</span><span id="grandTotalDisplay" class="font-bold text-lg text-indigo-600">₹0.00</span></div>
                </div>
            </div>

            <div class="mt-4"><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Notes</label><textarea name="notes" rows="2" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm resize-none"><?= isset($invoice) ? html_escape($invoice->notes) : '' ?></textarea></div>

            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-6 py-2.5 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all"><?= isset($invoice) ? 'Update Invoice' : 'Create Invoice' ?></button>
                <a href="<?= base_url('invoices') ?>" class="px-6 py-2.5 text-gray-600 text-sm font-medium hover:text-gray-800">Cancel</a>
            </div>
        </form>
    </div>
</div>
<script>
function addRow() {
    const row = `<tr class="item-row"><td class="py-1.5 px-2"><input type="text" name="service[]" class="w-full px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm" required></td><td class="py-1.5 px-2"><input type="number" name="quantity[]" value="1" step="0.01" min="0" class="w-full px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm item-qty" onchange="recalc()"></td><td class="py-1.5 px-2"><input type="number" name="price[]" value="0" step="0.01" min="0" class="w-full px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm item-price" onchange="recalc()"></td><td class="py-1.5 px-2 text-right text-sm font-medium item-total">₹0.00</td><td class="py-1.5 px-2"><button type="button" onclick="this.closest('tr').remove();recalc()" class="text-red-400 hover:text-red-600">×</button></td></tr>`;
    document.getElementById('itemsBody').insertAdjacentHTML('beforeend', row);
}

function recalc() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty = parseFloat(row.querySelector('.item-qty')?.value || 0);
        const price = parseFloat(row.querySelector('.item-price')?.value || 0);
        const total = qty * price;
        subtotal += total;
        const totalEl = row.querySelector('.item-total');
        if (totalEl) totalEl.textContent = '₹' + total.toFixed(2);
    });
    const taxRate = parseFloat(document.getElementById('taxRate')?.value || 0);
    const discount = parseFloat(document.getElementById('discountAmt')?.value || 0);
    const taxAmt = subtotal * (taxRate / 100);
    const grand = subtotal + taxAmt - discount;
    document.getElementById('subtotalDisplay').textContent = '₹' + subtotal.toFixed(2);
    document.getElementById('taxDisplay').textContent = '₹' + taxAmt.toFixed(2);
    document.getElementById('discountDisplay').textContent = '-₹' + discount.toFixed(2);
    document.getElementById('grandTotalDisplay').textContent = '₹' + grand.toFixed(2);
}
document.addEventListener('DOMContentLoaded', recalc);
</script>
