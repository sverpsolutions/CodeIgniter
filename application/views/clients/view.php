<!-- Client Profile View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= html_escape($client->name) ?></h1><p class="text-sm text-gray-500 mt-1"><?= html_escape($client->company) ?></p></div>
        <a href="<?= base_url('clients/edit/'.$client->id) ?>" class="px-4 py-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 text-sm rounded-xl hover:bg-gray-50 transition-all">Edit Client</a>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Contact Info</h3>
            <div class="space-y-3 text-sm">
                <div><span class="text-gray-500">Email:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= html_escape($client->email ?: '-') ?></span></div>
                <div><span class="text-gray-500">Phone:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= html_escape($client->phone ?: '-') ?></span></div>
                <div><span class="text-gray-500">GST/Tax:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= html_escape($client->tax_id ?: '-') ?></span></div>
                <div><span class="text-gray-500">Website:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= $client->website ? '<a href="'.html_escape($client->website).'" target="_blank" class="text-indigo-500 hover:underline">'.html_escape($client->website).'</a>' : '-' ?></span></div>
                <div><span class="text-gray-500">Address:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= html_escape($client->address ?: '-') ?></span></div>
                <?php if ($client->tags): ?><div class="pt-2"><?php foreach(explode(',',$client->tags) as $tag): ?><span class="inline-flex px-2 py-0.5 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 rounded-md text-xs mr-1 mb-1"><?= trim($tag) ?></span><?php endforeach; ?></div><?php endif; ?>
            </div>
        </div>
        <div class="lg:col-span-2 space-y-6">
            <!-- Projects -->
            <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
                <div class="p-5 border-b border-gray-100 dark:border-dark-700"><h3 class="text-sm font-semibold text-gray-900 dark:text-white">Projects</h3></div>
                <div class="divide-y divide-gray-50 dark:divide-dark-700">
                    <?php if (!empty($projects)): foreach ($projects as $p): ?>
                    <a href="<?= base_url('projects/view/'.$p->id) ?>" class="block px-5 py-3 hover:bg-gray-50 dark:hover:bg-dark-700 transition-colors">
                        <div class="flex justify-between items-center"><span class="text-sm font-medium text-gray-800 dark:text-gray-200"><?= html_escape($p->name) ?></span><span class="text-xs px-2 py-0.5 bg-gray-100 dark:bg-dark-700 rounded-md"><?= ucwords(str_replace('_',' ',$p->status)) ?></span></div>
                    </a>
                    <?php endforeach; else: ?><div class="p-5 text-center text-sm text-gray-400">No projects</div><?php endif; ?>
                </div>
            </div>
            <!-- Invoices -->
            <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
                <div class="p-5 border-b border-gray-100 dark:border-dark-700"><h3 class="text-sm font-semibold text-gray-900 dark:text-white">Invoices</h3></div>
                <div class="divide-y divide-gray-50 dark:divide-dark-700">
                    <?php if (!empty($invoices)): foreach ($invoices as $inv): ?>
                    <a href="<?= base_url('invoices/view/'.$inv->id) ?>" class="block px-5 py-3 hover:bg-gray-50 dark:hover:bg-dark-700 transition-colors">
                        <div class="flex justify-between items-center"><span class="text-sm font-medium text-gray-800 dark:text-gray-200"><?= html_escape($inv->invoice_number) ?></span><span class="text-sm text-emerald-600 font-medium">₹<?= number_format($inv->total) ?></span></div>
                    </a>
                    <?php endforeach; else: ?><div class="p-5 text-center text-sm text-gray-400">No invoices</div><?php endif; ?>
                </div>
            </div>
            <!-- Activity -->
            <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Activity</h3>
                <div class="space-y-3">
                    <?php if (!empty($activities)): foreach ($activities as $act): ?>
                    <div class="flex gap-3"><div class="w-2 h-2 rounded-full bg-indigo-500 mt-1.5 flex-shrink-0"></div><div><p class="text-sm text-gray-700 dark:text-gray-300"><?= html_escape($act->description) ?></p><p class="text-xs text-gray-400"><?= date('M d, H:i', strtotime($act->created_at)) ?></p></div></div>
                    <?php endforeach; else: ?><p class="text-sm text-gray-400">No activity</p><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
