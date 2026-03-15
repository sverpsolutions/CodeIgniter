<!-- Dashboard View -->
<div class="space-y-6 animate-slide-in">
    
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Welcome back, <?= html_escape($current_user->name) ?>! Here's your business overview.</p>
        </div>
        <div class="flex gap-2">
            <a href="<?= base_url('leads/create') ?>" class="inline-flex items-center gap-2 px-4 py-2 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/40 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Lead
            </a>
            <a href="<?= base_url('invoices/create') ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-dark-700 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                Create Invoice
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <!-- Total Leads -->
        <div class="card-hover bg-white dark:bg-dark-800 rounded-2xl p-5 border border-gray-100 dark:border-dark-700">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= number_format($total_leads) ?></p>
            <p class="text-xs text-gray-500 mt-1">Total Leads</p>
        </div>

        <!-- Total Clients -->
        <div class="card-hover bg-white dark:bg-dark-800 rounded-2xl p-5 border border-gray-100 dark:border-dark-700">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= number_format($total_clients) ?></p>
            <p class="text-xs text-gray-500 mt-1">Total Clients</p>
        </div>

        <!-- Active Deals -->
        <div class="card-hover bg-white dark:bg-dark-800 rounded-2xl p-5 border border-gray-100 dark:border-dark-700">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-violet-50 dark:bg-violet-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= number_format($active_deals) ?></p>
            <p class="text-xs text-gray-500 mt-1">Active Deals</p>
        </div>

        <!-- Revenue This Month -->
        <div class="card-hover bg-white dark:bg-dark-800 rounded-2xl p-5 border border-gray-100 dark:border-dark-700">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">₹<?= number_format($revenue_month) ?></p>
            <p class="text-xs text-gray-500 mt-1">Revenue This Month</p>
        </div>

        <!-- Pending Tasks -->
        <div class="card-hover bg-white dark:bg-dark-800 rounded-2xl p-5 border border-gray-100 dark:border-dark-700">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= number_format($pending_tasks) ?></p>
            <p class="text-xs text-gray-500 mt-1">Pending Tasks</p>
        </div>

        <!-- Total Projects -->
        <div class="card-hover bg-white dark:bg-dark-800 rounded-2xl p-5 border border-gray-100 dark:border-dark-700">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-cyan-50 dark:bg-cyan-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= number_format($total_projects) ?></p>
            <p class="text-xs text-gray-500 mt-1">Total Projects</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Revenue Chart -->
        <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 border border-gray-100 dark:border-dark-700">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Monthly Revenue</h3>
            <canvas id="revenueChart" height="200"></canvas>
        </div>

        <!-- Lead Pipeline / Sales Funnel -->
        <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 border border-gray-100 dark:border-dark-700">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Sales Funnel</h3>
            <canvas id="funnelChart" height="200"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Lead Conversion / Sources Chart -->
        <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 border border-gray-100 dark:border-dark-700">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Lead Sources</h3>
            <canvas id="sourceChart" height="200"></canvas>
        </div>

        <!-- Deal Stages Chart -->
        <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 border border-gray-100 dark:border-dark-700">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Deal Stages</h3>
            <canvas id="dealChart" height="200"></canvas>
        </div>
    </div>

    <!-- Bottom Row: Recent Leads + Upcoming Tasks + Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Leads -->
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
            <div class="p-5 border-b border-gray-100 dark:border-dark-700 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Recent Leads</h3>
                <a href="<?= base_url('leads') ?>" class="text-xs text-indigo-500 hover:underline">View All</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-dark-700">
                <?php if (!empty($recent_leads)): foreach ($recent_leads as $lead): ?>
                <a href="<?= base_url('leads/view/' . $lead->id) ?>" class="block px-5 py-3 hover:bg-gray-50 dark:hover:bg-dark-700 transition-colors">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200"><?= html_escape($lead->name) ?></p>
                            <p class="text-xs text-gray-500"><?= html_escape($lead->company) ?></p>
                        </div>
                        <?php
                        $status_colors = ['new'=>'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400','contacted'=>'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400','qualified'=>'bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400','proposal_sent'=>'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-400','won'=>'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400','lost'=>'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400'];
                        $sc = $status_colors[$lead->status] ?? 'bg-gray-100 text-gray-700';
                        ?>
                        <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold uppercase <?= $sc ?>"><?= str_replace('_',' ',$lead->status) ?></span>
                    </div>
                </a>
                <?php endforeach; else: ?>
                <div class="p-6 text-center text-gray-400 text-sm">No leads yet</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Upcoming Tasks -->
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
            <div class="p-5 border-b border-gray-100 dark:border-dark-700 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Upcoming Tasks</h3>
                <a href="<?= base_url('tasks') ?>" class="text-xs text-indigo-500 hover:underline">View All</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-dark-700">
                <?php if (!empty($upcoming_tasks)): foreach ($upcoming_tasks as $task): ?>
                <div class="px-5 py-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200"><?= html_escape($task->title) ?></p>
                            <p class="text-xs text-gray-500"><?= $task->project_name ? html_escape($task->project_name) : 'No project' ?></p>
                        </div>
                        <?php
                        $priority_colors = ['low'=>'bg-gray-100 text-gray-600','medium'=>'bg-blue-100 text-blue-700','high'=>'bg-orange-100 text-orange-700','urgent'=>'bg-red-100 text-red-700'];
                        $pc = $priority_colors[$task->priority] ?? 'bg-gray-100 text-gray-600';
                        ?>
                        <div class="text-right">
                            <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold uppercase <?= $pc ?>"><?= $task->priority ?></span>
                            <p class="text-xs text-gray-400 mt-1"><?= $task->due_date ? date('M d', strtotime($task->due_date)) : '' ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <div class="p-6 text-center text-gray-400 text-sm">No upcoming tasks</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 overflow-hidden">
            <div class="p-5 border-b border-gray-100 dark:border-dark-700">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Recent Activity</h3>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-dark-700 max-h-80 overflow-y-auto">
                <?php if (!empty($recent_activities)): foreach ($recent_activities as $act): ?>
                <div class="px-5 py-3">
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 rounded-full bg-indigo-500 mt-1.5 flex-shrink-0"></div>
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                <span class="font-medium"><?= html_escape($act->user_name ?? 'System') ?></span>
                                <?= html_escape($act->description) ?>
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5"><?= date('M d, H:i', strtotime($act->created_at)) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <div class="p-6 text-center text-gray-400 text-sm">No activity yet</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Charts Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
    const textColor = isDark ? '#94a3b8' : '#64748b';
    
    Chart.defaults.color = textColor;
    Chart.defaults.borderColor = gridColor;

    // Monthly Revenue
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($monthly_revenue, 'month')) ?>,
            datasets: [{
                label: 'Revenue (₹)',
                data: <?= json_encode(array_column($monthly_revenue, 'revenue')) ?>,
                backgroundColor: 'rgba(99,102,241,0.2)',
                borderColor: '#6366f1',
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: gridColor } }, x: { grid: { display: false } } }
        }
    });

    // Sales Funnel (Lead statuses)
    <?php
    $funnel_labels = []; $funnel_data = [];
    $status_order = ['new','contacted','qualified','proposal_sent','won','lost'];
    $status_map = [];
    if (!empty($lead_statuses)) {
        foreach ($lead_statuses as $s) $status_map[$s->status] = $s->count;
    }
    foreach ($status_order as $s) {
        $funnel_labels[] = ucwords(str_replace('_',' ',$s));
        $funnel_data[] = $status_map[$s] ?? 0;
    }
    ?>
    new Chart(document.getElementById('funnelChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($funnel_labels) ?>,
            datasets: [{
                data: <?= json_encode($funnel_data) ?>,
                backgroundColor: ['#3b82f6','#f59e0b','#8b5cf6','#6366f1','#10b981','#ef4444'],
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, grid: { color: gridColor } }, y: { grid: { display: false } } }
        }
    });

    // Lead Sources (Doughnut)
    <?php
    $src_labels = []; $src_data = [];
    if (!empty($lead_sources)) {
        foreach ($lead_sources as $s) { $src_labels[] = $s->source ?? 'Unknown'; $src_data[] = $s->count; }
    }
    if (empty($src_labels)) { $src_labels = ['No Data']; $src_data = [1]; }
    ?>
    new Chart(document.getElementById('sourceChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($src_labels) ?>,
            datasets: [{
                data: <?= json_encode($src_data) ?>,
                backgroundColor: ['#6366f1','#10b981','#f59e0b','#ef4444','#8b5cf6','#3b82f6','#ec4899'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, pointStyle: 'circle' } } },
            cutout: '65%'
        }
    });

    // Deal Stages
    <?php
    $deal_labels = []; $deal_data = [];
    $stage_order = ['prospect','qualification','proposal','negotiation','closed_won','closed_lost'];
    $stage_map = [];
    if (!empty($deal_stages)) {
        foreach ($deal_stages as $s) $stage_map[$s->stage] = $s->count;
    }
    foreach ($stage_order as $s) {
        $deal_labels[] = ucwords(str_replace('_',' ',$s));
        $deal_data[] = $stage_map[$s] ?? 0;
    }
    ?>
    new Chart(document.getElementById('dealChart'), {
        type: 'polarArea',
        data: {
            labels: <?= json_encode($deal_labels) ?>,
            datasets: [{
                data: <?= json_encode($deal_data) ?>,
                backgroundColor: ['rgba(59,130,246,0.5)','rgba(245,158,11,0.5)','rgba(139,92,246,0.5)','rgba(99,102,241,0.5)','rgba(16,185,129,0.5)','rgba(239,68,68,0.5)'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, pointStyle: 'circle' } } }
        }
    });
});
</script>
