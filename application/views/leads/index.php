<!-- Leads List View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Leads</h1>
            <p class="text-sm text-gray-500 mt-1">Manage and track your sales leads</p>
        </div>
        <div class="flex gap-2">
            <a href="<?= base_url('leads/pipeline') ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 text-sm font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-dark-700 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/></svg>
                Pipeline View
            </a>
            <a href="<?= base_url('leads/create') ?>" class="inline-flex items-center gap-2 px-4 py-2 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/40 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Lead
            </a>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
    <div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-xl text-sm"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <!-- Filters -->
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select name="status" class="px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm">
                    <option value="">All Status</option>
                    <?php foreach (['new','contacted','qualified','proposal_sent','won','lost'] as $s): ?>
                    <option value="<?= $s ?>" <?= (isset($filters['status']) && $filters['status']==$s) ? 'selected' : '' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Search</label>
                <input type="text" name="search" value="<?= isset($filters['search']) ? html_escape($filters['search']) : '' ?>" placeholder="Search leads..." class="px-3 py-2 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-lg text-sm w-full sm:w-48">
            </div>
            <button type="submit" class="px-4 py-2 bg-indigo-500 text-white text-sm rounded-lg hover:bg-indigo-600 transition-colors">Filter</button>
            <a href="<?= base_url('leads') ?>" class="px-4 py-2 text-gray-500 text-sm hover:text-gray-700 transition-colors">Reset</a>
        </form>
    </div>

    <!-- Leads Table -->
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-dark-700">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="hidden sm:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Company</th>
                        <th class="hidden md:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="hidden lg:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Source</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="hidden md:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Owner</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-dark-700">
                    <?php if (!empty($leads)): foreach ($leads as $lead): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-dark-700/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <a href="<?= base_url('leads/view/'.$lead->id) ?>" class="text-sm font-medium text-gray-900 dark:text-white hover:text-indigo-500"><?= html_escape($lead->name) ?></a>
                            <p class="sm:hidden text-xs text-gray-500 mt-0.5"><?= html_escape($lead->company) ?></p>
                        </td>
                        <td class="hidden sm:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($lead->company) ?></td>
                        <td class="hidden md:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($lead->email) ?></td>
                        <td class="hidden lg:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($lead->source) ?></td>
                        <td class="px-5 py-3.5">
                            <?php
                            $sc = ['new'=>'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400','contacted'=>'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400','qualified'=>'bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400','proposal_sent'=>'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-400','won'=>'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400','lost'=>'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400'];
                            ?>
                            <span class="inline-flex px-2.5 py-0.5 rounded-lg text-[11px] font-semibold <?= $sc[$lead->status] ?? '' ?>"><?= ucwords(str_replace('_',' ',$lead->status)) ?></span>
                        </td>
                        <td class="hidden md:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($lead->owner_name ?? '-') ?></td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="<?= base_url('leads/edit/'.$lead->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-indigo-500 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <?php if ($lead->status !== 'won'): ?>
                                <a href="<?= base_url('leads/convert/'.$lead->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-green-500 transition-colors" title="Convert to Client" onclick="return confirm('Convert this lead to a client?')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </a>
                                <?php endif; ?>
                                <a href="<?= base_url('leads/delete/'.$lead->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-red-500 transition-colors" title="Delete" onclick="return confirm('Delete this lead?')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">No leads found. <a href="<?= base_url('leads/create') ?>" class="text-indigo-500 hover:underline">Add your first lead</a></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
