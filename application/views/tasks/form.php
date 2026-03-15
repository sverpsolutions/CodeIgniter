<!-- Task Add/Edit Form -->
<div class="max-w-3xl mx-auto space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= isset($task) ? 'Edit Task' : 'Create Task' ?></h1>
        <a href="<?= base_url('tasks') ?>" class="text-sm text-gray-500 hover:text-gray-700">← Back</a>
    </div>
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
        <form method="POST">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Task Title *</label><input type="text" name="title" required value="<?= isset($task) ? html_escape($task->title) : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Project</label><select name="project_id" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach($projects as $k=>$v): ?><option value="<?=$k?>" <?=(isset($task)&&$task->project_id==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Assigned To</label><select name="assigned_to" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><option value="">Unassigned</option><?php if(isset($users)):foreach($users as $u): ?><option value="<?=$u->id?>" <?=(isset($task)&&$task->assigned_to==$u->id)?'selected':''?>><?=html_escape($u->name)?></option><?php endforeach;endif; ?></select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Priority</label><select name="priority" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach(['low'=>'Low','medium'=>'Medium','high'=>'High','urgent'=>'Urgent'] as $k=>$v): ?><option value="<?=$k?>" <?=(isset($task)&&$task->priority==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <?php if (isset($task)): ?>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Status</label><select name="status" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"><?php foreach(['todo'=>'To Do','in_progress'=>'In Progress','review'=>'Review','done'=>'Done'] as $k=>$v): ?><option value="<?=$k?>" <?=($task->status==$k)?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
                <?php endif; ?>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Due Date</label><input type="date" name="due_date" value="<?= isset($task) ? $task->due_date : '' ?>" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"></div>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Description</label><textarea name="description" rows="3" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 resize-none"><?= isset($task) ? html_escape($task->description) : '' ?></textarea></div>
            </div>
            <div class="mt-6 flex gap-3">
                <button type="submit" class="px-6 py-2.5 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all"><?= isset($task) ? 'Update' : 'Create' ?> Task</button>
                <a href="<?= base_url('tasks') ?>" class="px-6 py-2.5 text-gray-600 text-sm font-medium hover:text-gray-800">Cancel</a>
            </div>
        </form>
    </div>
</div>
