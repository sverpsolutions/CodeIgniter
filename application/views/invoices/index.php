<!-- Invoices List View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white">Invoices</h1><p class="text-sm text-gray-500 mt-1">Create and track all invoices</p></div>
        <a href="<?= base_url('invoices/create') ?>" class="inline-flex items-center gap-2 px-4 py-2 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all">+ New Invoice</a>
    </div>
    <?php if ($this->session->flashdata('success')): ?><div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-xl text-sm"><?= $this->session->flashdata('success') ?></div><?php endif; ?>

    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
        <div class="overflow-x-auto"><table class="w-full">
        <thead><tr class="border-b border-gray-100 dark:border-dark-700">
            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Invoice #</th>
            <th class="hidden sm:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Client</th>
            <th class="hidden md:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Date</th>
            <th class="hidden md:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Due</th>
            <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
            <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-50 dark:divide-dark-700">
            <?php if (!empty($invoices)): foreach ($invoices as $inv):
            $isc = ['draft'=>'bg-gray-100 text-gray-700','sent'=>'bg-blue-100 text-blue-700','paid'=>'bg-green-100 text-green-700','partially_paid'=>'bg-yellow-100 text-yellow-700','overdue'=>'bg-red-100 text-red-700','cancelled'=>'bg-red-100 text-red-600'];
            ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700/50 transition-colors">
                <td class="px-5 py-3.5">
                    <a href="<?= base_url('invoices/view/'.$inv->id) ?>" class="text-sm font-medium text-indigo-600 hover:text-indigo-800"><?= html_escape($inv->invoice_number) ?></a>
                    <p class="sm:hidden text-xs text-gray-500 mt-0.5"><?= html_escape($inv->client_name ?: '-') ?></p>
                </td>
                <td class="hidden sm:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($inv->client_name ?: '-') ?></td>
                <td class="hidden md:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= date('M d, Y', strtotime($inv->issue_date)) ?></td>
                <td class="hidden md:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= date('M d, Y', strtotime($inv->due_date)) ?></td>
                <td class="px-5 py-3.5 text-sm font-medium text-gray-900 dark:text-white text-right">₹<?= number_format($inv->total, 2) ?></td>
                <td class="px-5 py-3.5"><span class="inline-flex px-2.5 py-0.5 rounded-lg text-[11px] font-semibold <?= $isc[$inv->status] ?? '' ?>"><?= ucwords(str_replace('_',' ',$inv->status)) ?></span></td>
                <td class="px-5 py-3.5 text-right">
                    <a href="<?= base_url('invoices/view/'.$inv->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-indigo-500 inline-block" title="View"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                    <a href="<?= base_url('invoices/edit/'.$inv->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-indigo-500 inline-block"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                    <a href="<?= base_url('invoices/print_invoice/'.$inv->id) ?>" target="_blank" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-green-500 inline-block" title="Print"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg></a>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">No invoices. <a href="<?= base_url('invoices/create') ?>" class="text-indigo-500 hover:underline">Create one</a></td></tr>
            <?php endif; ?>
        </tbody>
        </table></div>
    </div>
</div>
