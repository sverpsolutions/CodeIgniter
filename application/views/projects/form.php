<!-- Project Add/Edit Form -->
<div class="max-w-3xl mx-auto space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= isset($project) ? 'Edit Project' : 'Create Project' ?></h1>
        <a href="<?= base_url('projects') ?>" class="text-sm text-gray-500 hover:text-gray-700">← Back</a>
    </div>
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
        <form method="POST">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Project Name *</label><input type="text" name="name" required value="<?= isset($project) ? html_escape($project->name) : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Client</label><select name="client_id" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach($clients as $k=>$v): ?><option value="<?=$k?>" <?=(isset($project)&&$project->client_id==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Budget (₹)</label><input type="number" name="budget" step="0.01" value="<?= isset($project) ? $project->budget : '0' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Start Date</label><input type="date" name="start_date" value="<?= isset($project) ? $project->start_date : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">End Date</label><input type="date" name="end_date" value="<?= isset($project) ? $project->end_date : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Status</label><select name="status" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach(['not_started'=>'Not Started','in_progress'=>'In Progress','on_hold'=>'On Hold','completed'=>'Completed','cancelled'=>'Cancelled'] as $k=>$v): ?><option value="<?=$k?>" <?=(isset($project)&&$project->status==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <?php if (isset($project)): ?>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Progress (%)</label><input type="number" name="progress" min="0" max="100" value="<?= $project->progress ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <?php endif; ?>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Description</label><textarea name="description" rows="3" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 resize-none"><?= isset($project) ? html_escape($project->description) : '' ?></textarea></div>
            </div>
            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-6 py-2.5 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all"><?= isset($project) ? 'Update' : 'Create' ?> Project</button>
                <a href="<?= base_url('projects') ?>" class="px-6 py-2.5 text-gray-600 text-sm font-medium hover:text-gray-800">Cancel</a>
            </div>
        </form>
    </div>
</div>
