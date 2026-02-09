<aside id="sidebar" class="sidebar w-64 bg-gradient-to-b from-emerald-800 to-emerald-900 min-h-screen flex flex-col">

    {{-- Logo --}}
    <div class="p-4 border-b border-emerald-700">
        <a href="{{ route('vendor.dashboard') }}" class="flex items-center">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                <i class="fas fa-store text-emerald-600 text-xl"></i>
            </div>
            <span class="logo-text ml-3 text-xl font-bold text-white" id="logo-text">Vendor Portal</span>
        </a>
    </div>

    {{-- Vendor Info --}}
    <div class="p-4 border-b border-emerald-700">
        <div class="flex items-center">
            <img src="{{ auth()->guard('vendor')->user()->logo_url }}" alt="Logo"
                class="w-10 h-10 rounded-lg object-cover">
            <div class="ml-3 flex flex-wrap items-center gap-2.5 menu-text">
                <p class="text-white font-medium text-sm truncate" style="max-width: 140px;">
                    {{ auth()->guard('vendor')->user()->business_name }}
                </p>
                <p class="text-emerald-300 text-xs">
                    {!! auth()->guard('vendor')->user()->status_badge !!}
                </p>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        @include('vendor.layouts.partials.menu')
    </nav>

    {{-- Collapse Button --}}
    <div class="p-4 border-t border-emerald-700">
        <button onclick="toggleSidebar()"
            class="w-full flex items-center justify-center px-3 py-2 rounded-lg text-emerald-200 hover:bg-emerald-700 transition">
            <i class="fas fa-angles-left" id="collapse-icon"></i>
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
