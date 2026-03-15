<!-- Deal Add/Edit Form -->
<div class="max-w-3xl mx-auto space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= isset($deal) ? 'Edit Deal' : 'Create New Deal' ?></h1>
        <a href="<?= base_url('deals') ?>" class="text-sm text-gray-500 hover:text-gray-700">← Back</a>
    </div>
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
        <form method="POST">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Deal Title *</label><input type="text" name="title" required value="<?= isset($deal) ? html_escape($deal->title) : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Client</label><select name="client_id" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach($clients as $k=>$v): ?><option value="<?=$k?>" <?=(isset($deal)&&$deal->client_id==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Stage</label><select name="stage" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach(['prospect'=>'Prospect','qualification'=>'Qualification','proposal'=>'Proposal','negotiation'=>'Negotiation','closed_won'=>'Closed Won','closed_lost'=>'Closed Lost'] as $k=>$v): ?><option value="<?=$k?>" <?=(isset($deal)&&$deal->stage==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Expected Revenue (₹)</label><input type="number" name="expected_revenue" step="0.01" value="<?= isset($deal) ? $deal->expected_revenue : '0' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Probability (%)</label><input type="number" name="probability" min="0" max="100" value="<?= isset($deal) ? $deal->probability : '50' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Close Date</label><input type="date" name="close_date" value="<?= isset($deal) ? $deal->close_date : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Owner</label><select name="owner_id" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><option value="">Self</option><?php if(isset($users)):foreach($users as $u): ?><option value="<?=$u->id?>" <?=(isset($deal)&&$deal->owner_id==$u->id)?'selected':''?>><?=html_escape($u->name)?></option><?php endforeach;endif; ?></select></div>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Notes</label><textarea name="notes" rows="3" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 resize-none"><?= isset($deal) ? html_escape($deal->notes) : '' ?></textarea></div>
            </div>
            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-6 py-2.5 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all"><?= isset($deal) ? 'Update Deal' : 'Create Deal' ?></button>
                <a href="<?= base_url('deals') ?>" class="px-6 py-2.5 text-gray-600 text-sm font-medium hover:text-gray-800 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
