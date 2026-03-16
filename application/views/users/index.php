<!-- Users Management View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white">User Management</h1><p class="text-sm text-gray-500 mt-1">Manage system users and roles</p></div>
        <a href="<?= base_url('users/create') ?>" class="inline-flex items-center gap-2 px-4 py-2 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all">+ Add User</a>
    </div>
    <?php if ($this->session->flashdata('success')): ?><div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-xl text-sm"><?= $this->session->flashdata('success') ?></div><?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?><div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 text-red-700 dark:text-red-400 px-4 py-3 rounded-xl text-sm"><?= $this->session->flashdata('error') ?></div><?php endif; ?>

    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
        <div class="overflow-x-auto"><table class="w-full">
        <thead><tr class="border-b border-gray-100 dark:border-dark-700">
            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">User</th>
            <th class="hidden sm:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Email</th>
            <th class="hidden md:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Phone</th>
            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Role</th>
            <th class="hidden sm:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
            <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-50 dark:divide-dark-700">
            <?php foreach ($users as $user):
            $role_colors = ['admin'=>'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400','manager'=>'bg-violet-100 text-violet-700 dark:bg-violet-500/20 dark:text-violet-400','staff'=>'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400'];
            ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700/50 transition-colors">
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full gradient-brand flex items-center justify-center text-white text-xs font-bold flex-shrink-0"><?= strtoupper(substr($user->name,0,1)) ?></div>
                        <div>
                            <span class="text-sm font-medium text-gray-900 dark:text-white"><?= html_escape($user->name) ?></span>
                            <p class="sm:hidden text-xs text-gray-500 mt-0.5"><?= html_escape($user->email) ?></p>
                        </div>
                    </div>
                </td>
                <td class="hidden sm:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($user->email) ?></td>
                <td class="hidden md:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($user->phone) ?></td>
                <td class="px-5 py-3.5"><span class="inline-flex px-2.5 py-0.5 rounded-lg text-[11px] font-semibold <?= $role_colors[$user->role] ?? '' ?>"><?= ucfirst($user->role) ?></span></td>
                <td class="hidden sm:table-cell px-5 py-3.5"><span class="inline-flex px-2 py-0.5 rounded-lg text-[11px] font-semibold <?= $user->is_active ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400' : 'bg-gray-100 text-gray-500' ?>"><?= $user->is_active ? 'Active' : 'Inactive' ?></span></td>
                <td class="px-5 py-3.5 text-right">
                    <a href="<?= base_url('users/edit/'.$user->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-indigo-500 inline-block"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                    <?php if ($user->id != $this->session->userdata('user_id')): ?>
                    <a href="<?= base_url('users/delete/'.$user->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-red-500 inline-block" onclick="return confirm('Delete this user?')"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table></div>
    </div>
</div>
