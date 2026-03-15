<!-- Lead Add/Edit Form -->
<div class="max-w-3xl mx-auto space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= isset($lead) ? 'Edit Lead' : 'Add New Lead' ?></h1>
            <p class="text-sm text-gray-500 mt-1"><?= isset($lead) ? 'Update lead information' : 'Create a new sales lead' ?></p>
        </div>
        <a href="<?= base_url('leads') ?>" class="text-sm text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">← Back to Leads</a>
    </div>

    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
        <form method="POST">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Lead Name *</label>
                    <input type="text" name="name" required value="<?= isset($lead) ? html_escape($lead->name) : set_value('name') ?>"
                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Company</label>
                    <input type="text" name="company" value="<?= isset($lead) ? html_escape($lead->company) : set_value('company') ?>"
                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Phone</label>
                    <input type="text" name="phone" value="<?= isset($lead) ? html_escape($lead->phone) : set_value('phone') ?>"
                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email</label>
                    <input type="email" name="email" value="<?= isset($lead) ? html_escape($lead->email) : set_value('email') ?>"
                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Source</label>
                    <select name="source" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
                        <option value="">Select Source</option>
                        <?php foreach (['Website','Referral','Social Media','Cold Call','Email Campaign','Advertisement','Trade Show','Other'] as $src): ?>
                        <option value="<?= $src ?>" <?= (isset($lead) && $lead->source==$src) ? 'selected' : '' ?>><?= $src ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Industry</label>
                    <input type="text" name="industry" value="<?= isset($lead) ? html_escape($lead->industry) : set_value('industry') ?>"
                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Status</label>
                    <select name="status" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
                        <?php foreach (['new'=>'New','contacted'=>'Contacted','qualified'=>'Qualified','proposal_sent'=>'Proposal Sent','won'=>'Won','lost'=>'Lost'] as $k=>$v): ?>
                        <option value="<?= $k ?>" <?= (isset($lead) && $lead->status==$k) ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Lead Owner</label>
                    <select name="owner_id" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
                        <option value="">Select Owner</option>
                        <?php if (isset($users)): foreach ($users as $u): ?>
                        <option value="<?= $u->id ?>" <?= (isset($lead) && $lead->owner_id==$u->id) ? 'selected' : '' ?>><?= html_escape($u->name) ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Expected Value (₹)</label>
                    <input type="number" name="value" step="0.01" value="<?= isset($lead) ? $lead->value : set_value('value', '0') ?>"
                        class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
                </div>
            </div>

            <div class="mt-5">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Notes</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all resize-none"><?= isset($lead) ? html_escape($lead->notes) : set_value('notes') ?></textarea>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/40 transition-all">
                    <?= isset($lead) ? 'Update Lead' : 'Create Lead' ?>
                </button>
                <a href="<?= base_url('leads') ?>" class="px-6 py-2.5 text-gray-600 dark:text-gray-400 text-sm font-medium hover:text-gray-800 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
