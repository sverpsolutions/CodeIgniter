<!-- Deals Pipeline View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Sales Pipeline</h1>
            <p class="text-sm text-gray-500 mt-1">Weighted pipeline value: <span class="font-semibold text-emerald-600">₹<?= number_format($total_value ?? 0) ?></span></p>
        </div>
        <a href="<?= base_url('deals/create') ?>" class="inline-flex items-center gap-2 px-4 py-2 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all">+ New Deal</a>
    </div>
    <?php if ($this->session->flashdata('success')): ?><div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-xl text-sm"><?= $this->session->flashdata('success') ?></div><?php endif; ?>
    
    <div class="flex gap-4 overflow-x-auto pb-4">
        <?php
        $stage_colors = ['prospect'=>'border-blue-500','qualification'=>'border-yellow-500','proposal'=>'border-purple-500','negotiation'=>'border-indigo-500','closed_won'=>'border-green-500','closed_lost'=>'border-red-500'];
        $stage_labels = ['prospect'=>'Prospect','qualification'=>'Qualification','proposal'=>'Proposal','negotiation'=>'Negotiation','closed_won'=>'Closed Won','closed_lost'=>'Closed Lost'];
        foreach ($pipeline as $stage => $deals):
        ?>
        <div class="flex-shrink-0 w-72">
            <div class="bg-gray-100 dark:bg-dark-800 rounded-2xl p-3 border-t-4 <?= $stage_colors[$stage] ?? 'border-gray-400' ?>">
                <div class="flex items-center justify-between mb-3 px-1">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300"><?= $stage_labels[$stage] ?></h3>
                    <span class="text-xs text-gray-400 bg-white dark:bg-dark-700 px-2 py-0.5 rounded-full"><?= count($deals) ?></span>
                </div>
                <div class="kanban-column space-y-2" data-stage="<?= $stage ?>" id="deal-<?= $stage ?>">
                    <?php foreach ($deals as $deal): ?>
                    <div class="kanban-card bg-white dark:bg-dark-900 rounded-xl p-3 border border-gray-200 dark:border-dark-600 shadow-sm cursor-grab" data-id="<?= $deal->id ?>">
                        <a href="<?= base_url('deals/edit/'.$deal->id) ?>" class="text-sm font-medium text-gray-900 dark:text-white hover:text-indigo-500"><?= html_escape($deal->title) ?></a>
                        <p class="text-xs text-gray-500 mt-1"><?= html_escape($deal->client_name ?: 'No client') ?></p>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-xs text-emerald-600 font-medium">₹<?= number_format($deal->expected_revenue) ?></span>
                            <span class="text-xs text-gray-400"><?= $deal->probability ?>%</span>
                        </div>
                        <?php if ($deal->close_date): ?><p class="text-[11px] text-gray-400 mt-1">Close: <?= date('M d', strtotime($deal->close_date)) ?></p><?php endif; ?>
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
            group: 'deals', animation: 200, ghostClass: 'sortable-ghost',
            onEnd: function(evt) {
                const id = evt.item.dataset.id;
                const stage = evt.to.dataset.stage;
                fetch('<?= base_url("api/deals/update_stage") ?>', {
                    method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'},
                    body:'id='+id+'&stage='+stage
                }).then(r=>r.json()).then(d=>{ if(d.success) showToast('Deal moved to '+stage.replace('_',' ')); });
            }
        });
    });
});
</script>
