<aside id="sidebar" class="w-64 bg-emerald-800 text-white flex flex-col transition-all duration-300">
    
    {{-- Logo --}}
    <div class="h-16 flex items-center px-4 border-b border-emerald-700">
        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
            <i class="fas fa-heartbeat text-emerald-600 text-xl"></i>
        </div>
        <span id="logo-text" class="ml-3 font-bold text-lg">Admin Portal</span>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        @include('admin.layouts.partials.menu')
    </nav>

    {{-- Collapse Button --}}
    <div class="p-4 border-t border-emerald-700">
        <button onclick="toggleSidebar()" class="w-full flex items-center justify-center py-2 rounded-lg hover:bg-emerald-700 transition">
            <i id="collapse-icon" class="fas fa-angles-left"></i>
        </button>
    </div>
</aside>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const logoText = document.getElementById('logo-text');
        const collapseIcon = document.getElementById('collapse-icon');
        const menuTexts = document.querySelectorAll('.menu-text');

        sidebar.classList.toggle('w-64');
        sidebar.classList.toggle('w-20');

        if (sidebar.classList.contains('w-20')) {
            logoText.classList.add('hidden');
            collapseIcon.classList.remove('fa-angles-left');
            collapseIcon.classList.add('fa-angles-right');
            menuTexts.forEach(el => el.classList.add('hidden'));
        } else {
            logoText.classList.remove('hidden');
            collapseIcon.classList.remove('fa-angles-right');
            collapseIcon.classList.add('fa-angles-left');
            menuTexts.forEach(el => el.classList.remove('hidden'));
        }
    }
</script>