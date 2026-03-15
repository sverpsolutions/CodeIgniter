<!-- Password Vault View -->
<div class="space-y-6 animate-slide-in">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div><h1 class="text-2xl font-bold text-gray-900 dark:text-white">🔐 Password Vault</h1><p class="text-sm text-gray-500 mt-1">Securely store and manage credentials</p></div>
        <a href="<?= base_url('passwords/create') ?>" class="inline-flex items-center gap-2 px-4 py-2 gradient-brand text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/20 transition-all">+ Add Password</a>
    </div>
    <?php if ($this->session->flashdata('success')): ?><div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-xl text-sm"><?= $this->session->flashdata('success') ?></div><?php endif; ?>

    <!-- Categories -->
    <div class="flex gap-2 flex-wrap">
        <a href="<?= base_url('passwords') ?>" class="px-3 py-1.5 rounded-lg text-xs font-medium <?= !$current_category ? 'bg-indigo-500 text-white' : 'bg-gray-100 dark:bg-dark-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200' ?> transition-colors">All</a>
        <?php if (!empty($categories)): foreach ($categories as $cat): ?>
        <a href="<?= base_url('passwords?category='.urlencode($cat->category)) ?>" class="px-3 py-1.5 rounded-lg text-xs font-medium <?= $current_category==$cat->category ? 'bg-indigo-500 text-white' : 'bg-gray-100 dark:bg-dark-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200' ?> transition-colors"><?= html_escape($cat->category) ?> (<?= $cat->count ?>)</a>
        <?php endforeach; endif; ?>
    </div>

    <!-- Passwords List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php if (!empty($passwords)): foreach ($passwords as $pw): ?>
        <div class="card-hover bg-white dark:bg-dark-800 rounded-2xl border border-gray-100 dark:border-dark-700 p-5">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white"><?= html_escape($pw->title) ?></h3>
                    <?php if ($pw->url): ?><a href="<?= html_escape($pw->url) ?>" target="_blank" class="text-xs text-indigo-500 hover:underline truncate block"><?= html_escape($pw->url) ?></a><?php endif; ?>
                </div>
                <span class="px-2 py-0.5 bg-gray-100 dark:bg-dark-700 rounded-md text-[10px] font-medium text-gray-500"><?= html_escape($pw->category) ?></span>
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex items-center justify-between"><span class="text-gray-500">Username:</span><span class="text-gray-800 dark:text-gray-200 font-mono text-xs"><?= html_escape($pw->username) ?></span></div>
                <div class="flex items-center justify-between" x-data="{ show: false, password: '••••••••' }">
                    <span class="text-gray-500">Password:</span>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-xs text-gray-800 dark:text-gray-200" x-text="password"></span>
                        <button @click="if(!show){fetch('<?= base_url('passwords/decrypt/'.$pw->id) ?>').then(r=>r.json()).then(d=>{password=d.password;show=true})}else{password='••••••••';show=false}" class="text-gray-400 hover:text-indigo-500">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                        <button @click="if(!show){fetch('<?= base_url('passwords/decrypt/'.$pw->id) ?>').then(r=>r.json()).then(d=>{navigator.clipboard.writeText(d.password);showToast('Copied!')})}else{navigator.clipboard.writeText(password);showToast('Copied!')}" class="text-gray-400 hover:text-green-500" title="Copy">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="flex gap-1 mt-3 pt-3 border-t border-gray-100 dark:border-dark-700 justify-end">
                <a href="<?= base_url('passwords/edit/'.$pw->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-700 text-gray-400 hover:text-indigo-500"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                <a href="<?= base_url('passwords/delete/'.$pw->id) ?>" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-dark-700 text-gray-400 hover:text-red-500" onclick="return confirm('Delete?')"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></a>
            </div>
        </div>
        <?php endforeach; else: ?>
        <div class="col-span-full py-10 text-center text-gray-400">No saved passwords. <a href="<?= base_url('passwords/create') ?>" class="text-indigo-500 hover:underline">Add one</a></div>
        <?php endif; ?>
    </div>
</div>
