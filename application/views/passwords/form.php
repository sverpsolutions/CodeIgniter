<!-- Password Add/Edit Form -->
<div class="max-w-xl mx-auto space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= isset($entry) ? 'Edit Password' : 'Add Password' ?></h1>
        <a href="<?= base_url('passwords') ?>" class="text-sm text-gray-500 hover:text-gray-700">← Back</a>
    </div>
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
        <form method="POST">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Title *</label><input type="text" name="title" required value="<?= isset($entry) ? html_escape($entry->title) : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500" placeholder="e.g. AWS Console"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">URL</label><input type="url" name="url" value="<?= isset($entry) ? html_escape($entry->url) : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500" placeholder="https://..."></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Username</label><input type="text" name="username" value="<?= isset($entry) ? html_escape($entry->username) : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password <?= isset($entry) ? '(leave blank to keep)' : '*' ?></label><input type="password" name="password" <?= isset($entry) ? '' : 'required' ?> class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Category</label><input type="text" name="category" value="<?= isset($entry) ? html_escape($entry->category) : 'general' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500" placeholder="e.g. servers, social, email"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Notes</label><textarea name="notes" rows="2" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm resize-none"><?= isset($entry) ? html_escape($entry->notes) : '' ?></textarea></div>
            </div>
            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-6 py-2.5 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all"><?= isset($entry) ? 'Update' : 'Save' ?> Password</button>
                <a href="<?= base_url('passwords') ?>" class="px-6 py-2.5 text-gray-600 text-sm font-medium hover:text-gray-800">Cancel</a>
            </div>
        </form>
    </div>
</div>
