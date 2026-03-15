<!-- Projects List View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white">Projects</h1><p class="text-sm text-gray-500 mt-1">Track and manage all projects</p></div>
        <a href="<?= base_url('projects/create') ?>" class="inline-flex items-center gap-2 px-4 py-2 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all">+ New Project</a>
    </div>
    <?php if ($this->session->flashdata('success')): ?><div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-xl text-sm"><?= $this->session->flashdata('success') ?></div><?php endif; ?>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php if (!empty($projects)): foreach ($projects as $project):
        $status_colors = ['not_started'=>'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400','in_progress'=>'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400','on_hold'=>'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400','completed'=>'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400','cancelled'=>'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400'];
        ?>
        <div class="card-hover bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-5">
            <div class="flex items-start justify-between mb-3">
                <a href="<?= base_url('projects/view/'.$project->id) ?>" class="text-sm font-semibold text-gray-900 dark:text-white hover:text-indigo-500"><?= html_escape($project->name) ?></a>
                <span class="inline-flex px-2 py-0.5 rounded-lg text-[10px] font-semibold <?= $status_colors[$project->status] ?? '' ?>"><?= ucwords(str_replace('_',' ',$project->status)) ?></span>
            </div>
            <p class="text-xs text-gray-500 mb-3"><?= html_escape($project->client_name ?: 'No client') ?></p>
            <!-- Progress bar -->
            <div class="mb-3">
                <div class="flex justify-between text-xs text-gray-500 mb-1"><span>Progress</span><span><?= $project->progress ?>%</span></div>
                <div class="w-full bg-gray-200 dark:bg-dark-700 rounded-full h-1.5"><div class="gradient-brand h-1.5 rounded-full transition-all" style="width:<?= $project->progress ?>%"></div></div>
            </div>
            <div class="flex items-center justify-between text-xs text-gray-400">
                <span>Budget: ₹<?= number_format($project->budget) ?></span>
                <div class="flex gap-1">
                    <a href="<?= base_url('projects/edit/'.$project->id) ?>" class="p-1 rounded hover:bg-gray-100 dark:hover:bg-dark-700"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                    <a href="<?= base_url('projects/delete/'.$project->id) ?>" class="p-1 rounded hover:bg-gray-100 dark:hover:bg-dark-700 text-red-400" onclick="return confirm('Delete?')"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></a>
                </div>
            </div>
        </div>
        <?php endforeach; else: ?>
        <div class="col-span-full py-10 text-center text-gray-400">No projects. <a href="<?= base_url('projects/create') ?>" class="text-indigo-500 hover:underline">Create one</a></div>
        <?php endif; ?>
    </div>
</div>
