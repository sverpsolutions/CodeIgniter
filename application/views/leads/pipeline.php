<!-- Lead Pipeline (Kanban) View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Lead Pipeline</h1>
            <p class="text-sm text-gray-500 mt-1">Drag and drop leads between stages</p>
        </div>
        <div class="flex gap-2">
            <a href="<?= base_url('leads') ?>" class="px-4 py-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 text-sm font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-dark-700 transition-all">List View</a>
            <a href="<?= base_url('leads/create') ?>" class="px-4 py-2 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all">+ Add Lead</a>
        </div>
    </div>

    <div class="flex gap-4 overflow-x-auto pb-4">
        <?php
        $stage_colors = ['new'=>'border-blue-500','contacted'=>'border-yellow-500','qualified'=>'border-purple-500','proposal_sent'=>'border-indigo-500','won'=>'border-green-500','lost'=>'border-red-500'];
        $stage_labels = ['new'=>'New','contacted'=>'Contacted','qualified'=>'Qualified','proposal_sent'=>'Proposal Sent','won'=>'Won','lost'=>'Lost'];
        foreach ($pipeline as $stage => $leads):
        ?>
        <div class="flex-shrink-0 w-72">
            <div class="bg-gray-100 dark:bg-dark-800 rounded-2xl p-3 border-t-4 <?= $stage_colors[$stage] ?? 'border-gray-400' ?>">
                <div class="flex items-center justify-between mb-3 px-1">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300"><?= $stage_labels[$stage] ?></h3>
                    <span class="text-xs text-gray-400 bg-white dark:bg-dark-700 px-2 py-0.5 rounded-full"><?= count($leads) ?></span>
                </div>
                <div class="kanban-column space-y-2" data-stage="<?= $stage ?>" id="kanban-<?= $stage ?>">
                    <?php foreach ($leads as $lead): ?>
                    <div class="kanban-card bg-white dark:bg-dark-900 rounded-xl p-3 border border-gray-200 dark:border-dark-600 shadow-sm cursor-grab" data-id="<?= $lead->id ?>">
                        <a href="<?= base_url('leads/view/'.$lead->id) ?>" class="text-sm font-medium text-gray-900 dark:text-white hover:text-indigo-500"><?= html_escape($lead->name) ?></a>
                        <p class="text-xs text-gray-500 mt-1"><?= html_escape($lead->company ?: 'No company') ?></p>
                        <?php if ($lead->value > 0): ?>
                        <p class="text-xs text-emerald-600 font-medium mt-1">₹<?= number_format($lead->value) ?></p>
                        <?php endif; ?>
                        <?php if ($lead->owner_name): ?>
                        <div class="flex items-center gap-1.5 mt-2">
                            <div class="w-5 h-5 rounded-full gradient-brand flex items-center justify-center text-white text-[9px] font-bold"><?= strtoupper(substr($lead->owner_name,0,1)) ?></div>
                            <span class="text-[11px] text-gray-400"><?= html_escape($lead->owner_name) ?></span>
                        </div>
                        <?php endif; ?>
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
            group: 'leads',
            animation: 200,
            ghostClass: 'sortable-ghost',
            onEnd: function(evt) {
                const id = evt.item.dataset.id;
                const newStage = evt.to.dataset.stage;
                fetch('<?= base_url("api/leads/update_status") ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + id + '&status=' + newStage
                }).then(r => r.json()).then(d => {
                    if (d.success) showToast('Lead moved to ' + newStage.replace('_',' '));
                });
            }
        });
    });
});
</script>
