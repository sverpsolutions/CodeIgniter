<!-- Lead Detail View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= html_escape($lead->name) ?></h1>
            <p class="text-sm text-gray-500 mt-1"><?= html_escape($lead->company) ?> &bull; <?= html_escape($lead->email) ?></p>
        </div>
        <div class="flex gap-2">
            <a href="<?= base_url('leads/edit/'.$lead->id) ?>" class="px-4 py-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 text-sm rounded-xl hover:bg-gray-50 transition-all">Edit</a>
            <?php if ($lead->status !== 'won'): ?>
            <a href="<?= base_url('leads/convert/'.$lead->id) ?>" class="px-4 py-2 gradient-success text-white text-sm rounded-xl shadow-lg" onclick="return confirm('Convert to client?')">Convert to Client</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Lead Info Card -->
        <div class="lg:col-span-2 bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Lead Information</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">Phone:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= html_escape($lead->phone ?: '-') ?></span></div>
                <div><span class="text-gray-500">Email:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= html_escape($lead->email ?: '-') ?></span></div>
                <div><span class="text-gray-500">Source:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= html_escape($lead->source ?: '-') ?></span></div>
                <div><span class="text-gray-500">Industry:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= html_escape($lead->industry ?: '-') ?></span></div>
                <div><span class="text-gray-500">Owner:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= html_escape($lead->owner_name ?: '-') ?></span></div>
                <div><span class="text-gray-500">Value:</span> <span class="ml-2 text-gray-900 dark:text-white">₹<?= number_format($lead->value) ?></span></div>
                <div><span class="text-gray-500">Created:</span> <span class="ml-2 text-gray-900 dark:text-white"><?= date('M d, Y', strtotime($lead->created_at)) ?></span></div>
                <?php
                $sc = ['new'=>'bg-blue-100 text-blue-700','contacted'=>'bg-yellow-100 text-yellow-700','qualified'=>'bg-purple-100 text-purple-700','proposal_sent'=>'bg-indigo-100 text-indigo-700','won'=>'bg-green-100 text-green-700','lost'=>'bg-red-100 text-red-700'];
                ?>
                <div><span class="text-gray-500">Status:</span> <span class="ml-2 inline-flex px-2.5 py-0.5 rounded-lg text-[11px] font-semibold <?= $sc[$lead->status] ?? '' ?>"><?= ucwords(str_replace('_',' ',$lead->status)) ?></span></div>
            </div>
            <?php if ($lead->notes): ?>
            <div class="mt-4 pt-4 border-t border-gray-100 dark:border-dark-700">
                <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400"><?= nl2br(html_escape($lead->notes)) ?></p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Activity Timeline -->
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Activity Timeline</h3>
            <div class="space-y-4">
                <?php if (!empty($activities)): foreach ($activities as $act): ?>
                <div class="flex gap-3">
                    <div class="w-2 h-2 rounded-full bg-indigo-500 mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="text-sm text-gray-700 dark:text-gray-300"><?= html_escape($act->description) ?></p>
                        <p class="text-xs text-gray-400"><?= date('M d, H:i', strtotime($act->created_at)) ?></p>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <p class="text-sm text-gray-400">No activity yet</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
