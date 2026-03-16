<!-- Clients List View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white">Clients</h1><p class="text-sm text-gray-500 mt-1">Manage your client database</p></div>
        <a href="<?= base_url('clients/create') ?>" class="inline-flex items-center gap-2 px-4 py-2 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Client
        </a>
    </div>
    <?php if ($this->session->flashdata('success')): ?><div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-xl text-sm"><?= $this->session->flashdata('success') ?></div><?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?><div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 text-red-700 dark:text-red-400 px-4 py-3 rounded-xl text-sm"><?= $this->session->flashdata('error') ?></div><?php endif; ?>
    
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead><tr class="border-b border-gray-100 dark:border-dark-700">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Name</th>
                    <th class="hidden sm:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Company</th>
                    <th class="hidden md:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Email</th>
                    <th class="hidden sm:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Phone</th>
                    <th class="hidden lg:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Tags</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50 dark:divide-dark-700">
                    <?php if (!empty($clients)): foreach ($clients as $client): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-dark-700/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <a href="<?= base_url('clients/view/'.$client->id) ?>" class="text-sm font-medium text-gray-900 dark:text-white hover:text-indigo-500"><?= html_escape($client->name) ?></a>
                            <p class="sm:hidden text-xs text-gray-500 mt-0.5"><?= html_escape($client->phone) ?></p>
                        </td>
                        <td class="hidden sm:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($client->company) ?></td>
                        <td class="hidden md:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($client->email) ?></td>
                        <td class="hidden sm:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($client->phone) ?></td>
                        <td class="hidden lg:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($client->tags) ?></td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="<?= base_url('clients/view/'.$client->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-indigo-500 transition-colors inline-block"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                            <a href="<?= base_url('clients/edit/'.$client->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-indigo-500 transition-colors inline-block"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            <a href="<?= base_url('clients/delete/'.$client->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-red-500 transition-colors inline-block" onclick="return confirm('Delete?')"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No clients yet. <a href="<?= base_url('clients/create') ?>" class="text-indigo-500 hover:underline">Add your first client</a></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
