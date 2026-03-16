<!-- Task Kanban Board -->
<div class="space-y-6 animate-slide-in">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white">Task Board</h1><p class="text-sm text-gray-500 mt-1">Drag tasks between columns</p></div>
        <div class="flex gap-2">
            <a href="<?= base_url('tasks') ?>" class="px-4 py-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 text-sm rounded-xl hover:bg-gray-50 transition-all">List View</a>
            <a href="<?= base_url('tasks/create') ?>" class="px-4 py-2 gradient-brand text-white text-sm rounded-xl shadow-lg shadow-indigo-500/20 transition-all">+ New Task</a>
        </div>
    </div>
    <div class="flex gap-4 overflow-x-auto pb-4">
        <?php
        $col_colors = ['todo'=>'border-gray-400','in_progress'=>'border-blue-500','review'=>'border-yellow-500','done'=>'border-green-500'];
        $col_labels = ['todo'=>'To Do','in_progress'=>'In Progress','review'=>'Review','done'=>'Done'];
        foreach ($board as $status => $tasks):
        ?>
        <div class="flex-shrink-0 w-72">
            <div class="bg-gray-100 dark:bg-dark-800 rounded-2xl p-3 border-t-4 <?= $col_colors[$status] ?>">
                <div class="flex items-center justify-between mb-3 px-1">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300"><?= $col_labels[$status] ?></h3>
                    <span class="text-xs text-gray-400 bg-white dark:bg-dark-700 px-2 py-0.5 rounded-full"><?= count($tasks) ?></span>
                </div>
                <div class="kanban-column space-y-2" data-stage="<?= $status ?>" id="task-<?= $status ?>">
                    <?php foreach ($tasks as $task):
                    $pc = ['low'=>'bg-gray-200 text-gray-600','medium'=>'bg-blue-200 text-blue-700','high'=>'bg-orange-200 text-orange-700','urgent'=>'bg-red-200 text-red-700'];
                    ?>
                    <div class="kanban-card bg-white dark:bg-dark-900 rounded-xl p-3 border border-gray-200 dark:border-dark-600 shadow-sm cursor-grab" data-id="<?= $task->id ?>">
                        <p class="text-sm font-medium text-gray-900 dark:text-white"><?= html_escape($task->title) ?></p>
                        <p class="text-xs text-gray-500 mt-1"><?= html_escape($task->project_name ?: 'No project') ?></p>
                        <div class="flex items-center justify-between mt-2">
                            <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-semibold <?= $pc[$task->priority] ?? '' ?>"><?= ucfirst($task->priority) ?></span>
                            <?php if ($task->due_date): ?><span class="text-[11px] text-gray-400"><?= date('M d', strtotime($task->due_date)) ?></span><?php endif; ?>
                        </div>
                        <?php if ($task->assigned_name): ?><div class="flex items-center gap-1.5 mt-2"><div class="w-5 h-5 rounded-full gradient-brand flex items-center justify-center text-white text-[9px] font-bold"><?= strtoupper(substr($task->assigned_name,0,1)) ?></div><span class="text-[11px] text-gray-400"><?= html_escape($task->assigned_name) ?></span></div><?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.kanban-column').forEach(col => {
        new Sortable(col, {
            group: 'tasks', animation: 200, ghostClass: 'sortable-ghost',
            onEnd: function(evt) {
                const id = evt.item.dataset.id;
                const status = evt.to.dataset.stage;
                fetch('<?= base_url("tasks/update_status") ?>', {
                    method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'},
                    body:'id='+id+'&status='+status
                }).then(r=>r.json()).then(d=>{ if(d.success) showToast('Task moved to '+status.replace('_',' ')); });
            }
        });
    });
});
</script>
