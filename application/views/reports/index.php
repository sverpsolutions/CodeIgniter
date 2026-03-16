<!-- Reports & Analytics View -->
<div class="space-y-6 animate-slide-in">
    <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white">Reports & Analytics</h1><p class="text-sm text-gray-500 mt-1">Business performance overview</p></div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-5">
            <p class="text-xs text-gray-500 mb-1">Total Revenue</p>
            <p class="text-2xl font-bold text-emerald-600">₹<?= number_format($total_revenue) ?></p>
        </div>
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-5">
            <p class="text-xs text-gray-500 mb-1">Total Invoices</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= number_format($total_invoices) ?></p>
        </div>
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-5">
            <p class="text-xs text-gray-500 mb-1">Total Leads</p>
            <p class="text-2xl font-bold text-blue-600"><?= number_format($total_leads) ?></p>
        </div>
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-5">
            <p class="text-xs text-gray-500 mb-1">Pipeline Value</p>
            <p class="text-2xl font-bold text-violet-600">₹<?= number_format($pipeline_value) ?></p>
        </div>
    </div>

    <!-- Revenue Chart -->
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Monthly Revenue Trend</h3>
        <canvas id="revenueReportChart" height="250"></canvas>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Lead Status Breakdown -->
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Lead Status Breakdown</h3>
            <canvas id="leadStatusChart" height="250"></canvas>
        </div>
        <!-- Deal Stage Breakdown -->
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-6">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Deal Stage Breakdown</h3>
            <canvas id="dealStageChart" height="250"></canvas>
        </div>
    </div>

    <!-- Lead Status Table -->
    <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
        <div class="p-5 border-b border-gray-100 dark:border-dark-700"><h3 class="text-sm font-semibold text-gray-900 dark:text-white">Lead Conversion Metrics</h3></div>
        <div class="overflow-x-auto"><table class="w-full"><thead><tr class="border-b border-gray-100 dark:border-dark-700"><th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th><th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Count</th><th class="hidden sm:table-cell text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">% of Total</th></tr></thead>
        <tbody class="divide-y divide-gray-50 dark:divide-dark-700">
            <?php if (!empty($lead_statuses)): foreach ($lead_statuses as $ls): ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700/50"><td class="px-5 py-3 text-sm font-medium"><?= ucwords(str_replace('_',' ',$ls->status)) ?></td><td class="px-5 py-3 text-sm text-right"><?= $ls->count ?></td><td class="hidden sm:table-cell px-5 py-3 text-sm text-right"><?= $total_leads > 0 ? round(($ls->count/$total_leads)*100,1) : 0 ?>%</td></tr>
            <?php endforeach; endif; ?>
        </tbody></table></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';

    // Revenue
    new Chart(document.getElementById('revenueReportChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($monthly_revenue, 'month')) ?>,
            datasets: [{
                label: 'Revenue (₹)',
                data: <?= json_encode(array_column($monthly_revenue, 'revenue')) ?>,
                borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.1)',
                tension: 0.4, fill: true, borderWidth: 2, pointRadius: 4, pointBackgroundColor: '#6366f1'
            }]
        },
        options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,grid:{color:gridColor}},x:{grid:{display:false}}} }
    });

    // Lead Status
    <?php $ls_labels=[]; $ls_data=[];
    if(!empty($lead_statuses)):foreach($lead_statuses as $s){$ls_labels[]=ucwords(str_replace('_',' ',$s->status));$ls_data[]=$s->count;}endif;
    if(empty($ls_labels)){$ls_labels=['No Data'];$ls_data=[1];}?>
    new Chart(document.getElementById('leadStatusChart'), {
        type: 'doughnut',
        data: { labels:<?= json_encode($ls_labels) ?>, datasets:[{data:<?= json_encode($ls_data) ?>,backgroundColor:['#3b82f6','#f59e0b','#8b5cf6','#6366f1','#10b981','#ef4444'],borderWidth:0,hoverOffset:10}] },
        options: { responsive:true, plugins:{legend:{position:'bottom',labels:{padding:15,usePointStyle:true,pointStyle:'circle'}}}, cutout:'60%' }
    });

    // Deal Stages
    <?php $ds_labels=[]; $ds_data=[];
    if(!empty($deal_stages)):foreach($deal_stages as $s){$ds_labels[]=ucwords(str_replace('_',' ',$s->stage));$ds_data[]=$s->count;}endif;
    if(empty($ds_labels)){$ds_labels=['No Data'];$ds_data=[1];}?>
    new Chart(document.getElementById('dealStageChart'), {
        type: 'bar',
        data: { labels:<?= json_encode($ds_labels) ?>, datasets:[{data:<?= json_encode($ds_data) ?>,backgroundColor:['rgba(59,130,246,0.6)','rgba(245,158,11,0.6)','rgba(139,92,246,0.6)','rgba(99,102,241,0.6)','rgba(16,185,129,0.6)','rgba(239,68,68,0.6)'],borderRadius:8,borderSkipped:false}] },
        options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,grid:{color:gridColor}},x:{grid:{display:false}}} }
    });
});
</script>
