<!-- Project Detail View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= html_escape($project->name) ?></h1><p class="text-sm text-gray-500 mt-1">Client: <?= html_escape($project->client_name ?: 'N/A') ?></p></div>
        <a href="<?= base_url('projects/edit/'.$project->id) ?>" class="px-4 py-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 text-sm rounded-xl hover:bg-gray-50 transition-all">Edit</a>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Details</h3>
            <div class="space-y-3 text-sm">
                <div><span class="text-gray-500">Budget:</span> <span class="ml-2 font-medium">₹<?= number_format($project->budget) ?></span></div>
                <div><span class="text-gray-500">Start:</span> <span class="ml-2"><?= $project->start_date ? date('M d, Y', strtotime($project->start_date)) : '-' ?></span></div>
                <div><span class="text-gray-500">End:</span> <span class="ml-2"><?= $project->end_date ? date('M d, Y', strtotime($project->end_date)) : '-' ?></span></div>
                <div><span class="text-gray-500">Status:</span> <span class="ml-2"><?= ucwords(str_replace('_',' ',$project->status)) ?></span></div>
                <div class="pt-2"><div class="flex justify-between text-xs mb-1"><span>Progress</span><span><?= $project->progress ?>%</span></div><div class="w-full bg-gray-200 dark:bg-dark-700 rounded-full h-2"><div class="gradient-brand h-2 rounded-full" style="width:<?= $project->progress ?>%"></div></div></div>
            </div>
        </div>
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
                <div class="p-5 border-b border-gray-100 dark:border-dark-700 flex justify-between items-center"><h3 class="text-sm font-semibold text-gray-900 dark:text-white">Tasks</h3><a href="<?= base_url('tasks/create?project_id='.$project->id) ?>" class="text-xs text-indigo-500 hover:underline">+ Add Task</a></div>
                <div class="divide-y divide-gray-50 dark:divide-dark-700">
                    <?php if (!empty($tasks)): foreach ($tasks as $t):
                    $pc = ['low'=>'bg-gray-100 text-gray-600','medium'=>'bg-blue-100 text-blue-700','high'=>'bg-orange-100 text-orange-700','urgent'=>'bg-red-100 text-red-700'];
                    ?>
                    <div class="px-5 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3"><span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold <?= $pc[$t->priority] ?? '' ?>"><?= $t->priority ?></span><span class="text-sm text-gray-800 dark:text-gray-200"><?= html_escape($t->title) ?></span></div>
                        <span class="text-xs text-gray-400"><?= ucwords(str_replace('_',' ',$t->status)) ?></span>
                    </div>
                    <?php endforeach; else: ?><div class="p-5 text-center text-sm text-gray-400">No tasks</div><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
