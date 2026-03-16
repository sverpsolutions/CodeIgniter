    </main>
</div> <!-- /flex-1 main content -->
</div> <!-- /flex h-screen -->

<!-- Global Search Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('global-search');
    const searchResults = document.getElementById('search-results');
    let searchTimeout;
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length < 2) {
                searchResults.innerHTML = '<div class="p-3 text-center text-gray-400 text-sm">Type to search...</div>';
                return;
            }
            
            searchTimeout = setTimeout(() => {
                fetch('<?= base_url("api/search") ?>?q=' + encodeURIComponent(query))
                    .then(r => r.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            let html = '';
                            data.results.forEach(item => {
                                html += `<a href="${item.url}" class="block px-4 py-2.5 hover:bg-gray-50 dark:hover:bg-dark-700 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-medium uppercase tracking-wider ${item.type_class}">${item.type}</span>
                                        <span class="text-sm text-gray-700 dark:text-gray-300">${item.title}</span>
                                    </div>
                                </a>`;
                            });
                            searchResults.innerHTML = html;
                        } else {
                            searchResults.innerHTML = '<div class="p-3 text-center text-gray-400 text-sm">No results found</div>';
                        }
                    })
                    .catch(() => {
                        searchResults.innerHTML = '<div class="p-3 text-center text-gray-400 text-sm">Search unavailable</div>';
                    });
            }, 300);
        });
    }
});

// Mark all notifications read
function markAllRead() {
    fetch('<?= base_url("api/notifications") ?>?action=mark_all_read', { method: 'POST' })
        .then(() => location.reload());
}

// Toast notification helper
function showToast(message, type = 'success') {
    const colors = {
        success: 'bg-green-500', error: 'bg-red-500', info: 'bg-blue-500', warning: 'bg-yellow-500'
    };
    const toast = document.createElement('div');
    toast.className = `fixed bottom-4 left-4 right-4 sm:left-auto sm:right-4 sm:w-auto ${colors[type]} text-white px-6 py-3 rounded-xl shadow-lg z-[999] animate-slide-in text-sm font-medium`;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity 0.3s'; setTimeout(() => toast.remove(), 300); }, 3000);
}
</script>
</body>
</html>
