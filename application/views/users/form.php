<!-- User Add/Edit Form -->
<div class="max-w-xl mx-auto space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= isset($user) ? 'Edit User' : 'Add User' ?></h1>
        <a href="<?= base_url('users') ?>" class="text-sm text-gray-500 hover:text-gray-700">← Back</a>
    </div>
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
        <form method="POST">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Full Name *</label><input type="text" name="name" required value="<?= isset($user) ? html_escape($user->name) : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email *</label><input type="email" name="email" required value="<?= isset($user) ? html_escape($user->email) : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password <?= isset($user) ? '(leave blank to keep)' : '*' ?></label><input type="password" name="password" <?= isset($user) ? '' : 'required' ?> class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Phone</label><input type="text" name="phone" value="<?= isset($user) ? html_escape($user->phone) : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Role</label><select name="role" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach(['admin'=>'Admin','manager'=>'Manager','staff'=>'Staff'] as $k=>$v): ?><option value="<?=$k?>" <?=(isset($user)&&$user->role==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <?php if (isset($user)): ?>
                <div class="flex items-center gap-3"><input type="checkbox" name="is_active" value="1" id="isActive" <?= $user->is_active ? 'checked' : '' ?> class="w-4 h-4 text-indigo-600 rounded"><label for="isActive" class="text-sm text-gray-700 dark:text-gray-300">Active</label></div>
                <?php endif; ?>
            </div>
            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-6 py-2.5 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all"><?= isset($user) ? 'Update' : 'Create' ?> User</button>
                <a href="<?= base_url('users') ?>" class="px-6 py-2.5 text-gray-600 text-sm font-medium hover:text-gray-800">Cancel</a>
            </div>
        </form>
    </div>
</div>
