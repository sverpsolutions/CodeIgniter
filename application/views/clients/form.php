<!-- Client Add/Edit Form -->
<div class="max-w-3xl mx-auto space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= isset($client) ? 'Edit Client' : 'Add New Client' ?></h1></div>
        <a href="<?= base_url('clients') ?>" class="text-sm text-gray-500 hover:text-gray-700">← Back</a>
    </div>
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
        <form method="POST">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <?php
                $fields = [
                    ['name','Client Name *','text',true],['company','Company','text',false],
                    ['phone','Phone','text',false],['email','Email','email',false],
                    ['tax_id','GST / Tax ID','text',false],['website','Website','url',false],
                    ['city','City','text',false],['state','State','text',false],
                    ['country','Country','text',false],['zip','ZIP Code','text',false],
                ];
                foreach ($fields as $f):
                ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"><?= $f[1] ?></label>
                    <input type="<?= $f[2] ?>" name="<?= $f[0] ?>" <?= $f[3] ? 'required' : '' ?> value="<?= isset($client) ? html_escape($client->{$f[0]}) : set_value($f[0]) ?>"
                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
                </div>
                <?php endforeach; ?>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Address</label>
                    <textarea name="address" rows="2" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all resize-none"><?= isset($client) ? html_escape($client->address) : set_value('address') ?></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Tags (comma separated)</label>
                    <input type="text" name="tags" value="<?= isset($client) ? html_escape($client->tags) : set_value('tags') ?>"
                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all" placeholder="e.g. VIP, Enterprise, Monthly">
                </div>
            </div>
            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-6 py-2.5 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all"><?= isset($client) ? 'Update Client' : 'Create Client' ?></button>
                <a href="<?= base_url('clients') ?>" class="px-6 py-2.5 text-gray-600 text-sm font-medium hover:text-gray-800 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
