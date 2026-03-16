<!-- Mobile backdrop overlay -->
<div x-show="mobileMenu" @click="mobileMenu = false"
     class="fixed inset-0 bg-black/50 z-40 lg:hidden"
     x-transition:enter="transition-opacity ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     x-cloak></div>

<!-- ====== LEFT SIDEBAR ====== -->
<aside class="sidebar-transition flex-shrink-0 bg-white dark:bg-dark-900 border-r border-gray-200 dark:border-dark-700 flex flex-col
              fixed inset-y-0 left-0 z-50 w-64 lg:relative lg:inset-auto lg:z-auto lg:translate-x-0"
       :class="{
           '-translate-x-full': !mobileMenu,
           'lg:w-64': sidebarOpen,
           'lg:w-20': !sidebarOpen
       }"
       x-cloak>
    
    <!-- Brand -->
    <div class="h-16 flex items-center px-4 border-b border-gray-200 dark:border-dark-700">
        <div class="flex items-center gap-3 overflow-hidden">
            <div class="w-9 h-9 rounded-xl gradient-brand flex items-center justify-center flex-shrink-0 shadow-lg shadow-indigo-500/20">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <span class="font-bold text-lg text-gray-900 dark:text-white whitespace-nowrap" x-show="sidebarOpen" x-transition>SVERP <span class="text-indigo-500">CRM</span></span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        <?php
        $menu = [
            ['url' => 'dashboard', 'label' => 'Dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
            ['url' => 'leads', 'label' => 'Leads', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>'],
            ['url' => 'clients', 'label' => 'Clients', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>'],
            ['url' => 'deals', 'label' => 'Deals', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
            ['url' => 'projects', 'label' => 'Projects', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>'],
            ['url' => 'tasks', 'label' => 'Tasks', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
            ['url' => 'invoices', 'label' => 'Invoices', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z"/>'],
            ['url' => 'reports', 'label' => 'Reports', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'],
            ['url' => 'passwords', 'label' => 'Passwords', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>'],
        ];
        
        $current = $this->uri->segment(1) ?: 'dashboard';
        
        foreach ($menu as $item):
            $active = ($current === $item['url']);
        ?>
        <a href="<?= base_url($item['url']) ?>"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                  <?= $active 
                    ? 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-400 shadow-sm' 
                    : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-dark-800 hover:text-gray-900 dark:hover:text-white' ?>">
            <svg class="w-5 h-5 flex-shrink-0 <?= $active ? 'text-indigo-500' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <?= $item['icon'] ?>
            </svg>
            <span x-show="sidebarOpen || mobileMenu" x-transition class="whitespace-nowrap"><?= $item['label'] ?></span>
        </a>
        <?php endforeach; ?>

        <!-- Divider -->
        <div class="pt-4 mt-4 border-t border-gray-200 dark:border-dark-700">
            <?php if (isset($current_user) && $current_user->role === 'admin'): ?>
            <a href="<?= base_url('users') ?>"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                      <?= $current === 'users' 
                        ? 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-400' 
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-dark-800' ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span x-show="sidebarOpen || mobileMenu" x-transition class="whitespace-nowrap">User Management</span>
            </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Sidebar Footer -->
    <div class="p-3 border-t border-gray-200 dark:border-dark-700">
        <!-- Desktop: Collapse Toggle -->
        <button @click="sidebarOpen = !sidebarOpen"
                class="hidden lg:flex w-full items-center justify-center gap-2 px-3 py-2 rounded-xl text-gray-500 hover:bg-gray-100 dark:hover:bg-dark-800 transition-colors">
            <svg class="w-5 h-5 transition-transform" :class="sidebarOpen ? '' : 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
            </svg>
            <span x-show="sidebarOpen" x-transition class="text-sm whitespace-nowrap">Collapse</span>
        </button>
        <!-- Mobile: Close button -->
        <button @click="mobileMenu = false"
                class="lg:hidden w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-gray-500 hover:bg-gray-100 dark:hover:bg-dark-800 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span class="text-sm">Close Menu</span>
        </button>
    </div>
</aside>

<!-- ====== MAIN CONTENT WRAPPER ====== -->
<div class="flex-1 flex flex-col overflow-hidden">

    <!-- ====== TOP NAVBAR ====== -->
    <header class="h-16 flex items-center justify-between px-3 sm:px-6 bg-white dark:bg-dark-900 border-b border-gray-200 dark:border-dark-700 flex-shrink-0" x-data="{ mobileSearchOpen: false }">

        <!-- Left: Mobile menu + Search -->
        <div class="flex items-center gap-2 sm:gap-4 flex-1 min-w-0">
            <button @click="mobileMenu = !mobileMenu" class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-dark-800 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <!-- Global Search (desktop) -->
            <div class="hidden sm:flex items-center" x-data="{ searchOpen: false }">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="global-search" placeholder="Search leads, clients, projects..."
                           class="w-64 lg:w-80 pl-10 pr-4 py-2 bg-gray-50 dark:bg-dark-800 border border-gray-200 dark:border-dark-600 rounded-xl text-sm text-gray-700 dark:text-gray-300 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all"
                           @focus="searchOpen = true" @blur="setTimeout(() => searchOpen = false, 200)">

                    <!-- Search Results Dropdown -->
                    <div x-show="searchOpen" x-transition
                         class="absolute top-full left-0 right-0 mt-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 rounded-xl shadow-xl overflow-hidden z-50"
                         id="search-results" style="display:none;">
                        <div class="p-3 text-center text-gray-400 text-sm">Type to search...</div>
                    </div>
                </div>
            </div>

            <!-- Mobile Search Toggle + Inline -->
            <div class="flex sm:hidden items-center flex-1 min-w-0">
                <div x-show="!mobileSearchOpen">
                    <button @click="mobileSearchOpen = true" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-dark-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </div>
                <div x-show="mobileSearchOpen" class="flex-1 relative" x-data="{ searchOpen: false }">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="mobile-search" placeholder="Search..."
                           class="w-full pl-9 pr-8 py-2 bg-gray-50 dark:bg-dark-800 border border-gray-200 dark:border-dark-600 rounded-xl text-sm text-gray-700 dark:text-gray-300 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"
                           @focus="searchOpen = true" @blur="setTimeout(() => searchOpen = false, 200)" x-ref="mobileInput" x-init="$watch('mobileSearchOpen', v => v && $nextTick(() => $refs.mobileInput.focus()))">
                    <button @click="mobileSearchOpen = false" class="absolute inset-y-0 right-0 pr-2 flex items-center text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    <div x-show="searchOpen" x-transition class="absolute top-full left-0 right-0 mt-2 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 rounded-xl shadow-xl overflow-hidden z-50" style="display:none;">
                        <div class="p-3 text-center text-gray-400 text-sm">Type to search...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Actions -->
        <div class="flex items-center gap-3">
            <!-- Dark Mode Toggle -->
            <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                    class="p-2 rounded-xl text-gray-500 hover:bg-gray-100 dark:hover:bg-dark-800 transition-colors" title="Toggle Dark Mode">
                <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </button>

            <!-- Notifications -->
            <div class="relative" x-data="{ notifOpen: false }">
                <button @click="notifOpen = !notifOpen" class="p-2 rounded-xl text-gray-500 hover:bg-gray-100 dark:hover:bg-dark-800 transition-colors relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <?php if (isset($notification_count) && $notification_count > 0): ?>
                    <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 rounded-full text-[10px] text-white font-bold flex items-center justify-center pulse-dot"><?= $notification_count ?></span>
                    <?php endif; ?>
                </button>
                
                <div x-show="notifOpen" @click.away="notifOpen = false" x-transition
                     class="absolute right-0 mt-2 w-80 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 rounded-xl shadow-xl overflow-hidden z-50">
                    <div class="p-4 border-b border-gray-100 dark:border-dark-700 flex items-center justify-between">
                        <h3 class="font-semibold text-sm">Notifications</h3>
                        <a href="#" class="text-xs text-indigo-500 hover:underline" onclick="markAllRead()">Mark all read</a>
                    </div>
                    <div class="max-h-80 overflow-y-auto">
                        <?php if (!empty($notifications)): foreach ($notifications as $notif): ?>
                        <div class="px-4 py-3 hover:bg-gray-50 dark:hover:bg-dark-700 border-b border-gray-50 dark:border-dark-700 cursor-pointer transition-colors">
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200"><?= html_escape($notif->title) ?></p>
                            <p class="text-xs text-gray-500 mt-1"><?= html_escape($notif->message) ?></p>
                            <p class="text-xs text-gray-400 mt-1"><?= date('M d, H:i', strtotime($notif->created_at)) ?></p>
                        </div>
                        <?php endforeach; else: ?>
                        <div class="p-6 text-center text-gray-400 text-sm">No new notifications</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- User Menu -->
            <div class="relative" x-data="{ userOpen: false }">
                <button @click="userOpen = !userOpen" class="flex items-center gap-2 pl-3 pr-2 py-1.5 rounded-xl hover:bg-gray-100 dark:hover:bg-dark-800 transition-colors">
                    <div class="w-8 h-8 rounded-lg gradient-brand flex items-center justify-center text-white text-sm font-bold shadow-sm">
                        <?= isset($current_user) ? strtoupper(substr($current_user->name, 0, 1)) : 'A' ?>
                    </div>
                    <div class="hidden md:block text-left">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200"><?= isset($current_user) ? html_escape($current_user->name) : 'Admin' ?></p>
                        <p class="text-xs text-gray-500 capitalize"><?= isset($current_user) ? html_escape($current_user->role) : 'admin' ?></p>
                    </div>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                
                <div x-show="userOpen" @click.away="userOpen = false" x-transition
                     class="absolute right-0 mt-2 w-48 bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-600 rounded-xl shadow-xl overflow-hidden z-50">
                    <a href="<?= base_url('logout') ?>" class="flex items-center gap-2 px-4 py-3 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Sign Out
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- ====== PAGE CONTENT ====== -->
    <main class="flex-1 overflow-y-auto p-4 sm:p-6 bg-gray-50 dark:bg-dark-950">
