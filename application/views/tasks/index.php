<!-- Tasks List View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tasks</h1><p class="text-sm text-gray-500 mt-1">Manage all team tasks</p></div>
        <div class="flex gap-2">
            <a href="<?= base_url('tasks/board') ?>" class="px-4 py-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 text-sm font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-dark-700 transition-all">Board View</a>
            <a href="<?= base_url('tasks/create') ?>" class="px-4 py-2 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all">+ New Task</a>
        </div>
    </div>
    <?php if ($this->session->flashdata('success')): ?><div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-xl text-sm"><?= $this->session->flashdata('success') ?></div><?php endif; ?>

    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead><tr class="border-b border-gray-100 dark:border-dark-700">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Task</th>
                    <th class="hidden sm:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Project</th>
                    <th class="hidden md:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Assigned</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Priority</th>
                    <th class="hidden sm:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="hidden md:table-cell text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Due</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50 dark:divide-dark-700">
                    <?php if (!empty($tasks)): foreach ($tasks as $task):
                    $pc = ['low'=>'bg-gray-100 text-gray-600 dark:bg-gray-500/20 dark:text-gray-400','medium'=>'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400','high'=>'bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-400','urgent'=>'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400'];
                    $tc = ['todo'=>'bg-gray-100 text-gray-700','in_progress'=>'bg-blue-100 text-blue-700','review'=>'bg-yellow-100 text-yellow-700','done'=>'bg-green-100 text-green-700'];
                    ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-dark-700/50 transition-colors">
                        <td class="px-5 py-3.5">
                            <p class="text-sm font-medium text-gray-900 dark:text-white"><?= html_escape($task->title) ?></p>
                            <p class="sm:hidden text-xs text-gray-500 mt-0.5"><?= html_escape($task->project_name ?: '-') ?></p>
                        </td>
                        <td class="hidden sm:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($task->project_name ?: '-') ?></td>
                        <td class="hidden md:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= html_escape($task->assigned_name ?: '-') ?></td>
                        <td class="px-5 py-3.5"><span class="inline-flex px-2.5 py-0.5 rounded-lg text-[11px] font-semibold <?= $pc[$task->priority] ?? '' ?>"><?= ucfirst($task->priority) ?></span></td>
                        <td class="hidden sm:table-cell px-5 py-3.5"><span class="inline-flex px-2.5 py-0.5 rounded-lg text-[11px] font-semibold <?= $tc[$task->status] ?? '' ?>"><?= ucwords(str_replace('_',' ',$task->status)) ?></span></td>
                        <td class="hidden md:table-cell px-5 py-3.5 text-sm text-gray-600 dark:text-gray-400"><?= $task->due_date ? date('M d', strtotime($task->due_date)) : '-' ?></td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="<?= base_url('tasks/edit/'.$task->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-indigo-500 inline-block"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            <a href="<?= base_url('tasks/delete/'.$task->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-600 text-gray-400 hover:text-red-500 inline-block" onclick="return confirm('Delete?')"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">No tasks. <a href="<?= base_url('tasks/create') ?>" class="text-indigo-500 hover:underline">Create one</a></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
