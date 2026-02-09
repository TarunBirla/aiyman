<header class="h-16 bg-white border-b flex items-center justify-between px-6 shadow-sm">

    {{-- Left: Page Title --}}
    <div>
        <h2 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
    </div>

    {{-- Right: User Dropdown --}}
    <div class="relative">
        <button onclick="toggleDropdown()"
            class="flex items-center space-x-3 hover:bg-gray-100 rounded-lg px-3 py-2 transition">
            <div class="flex items-center justify-center">
                <img class="rounded-full bg-emerald-600 w-8 h-8" src="{{ $admin->avatar_url }}" alt="{{ $admin->name }}">
            </div>
            <span class="text-gray-700 font-medium">Admin</span>
            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
        </button>

        {{-- Dropdown Menu --}}
        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-2 z-50">
            <a href="{{ route('admin.profile.show') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                <i class="fas fa-user mr-2"></i> Profile
            </a>
            {{-- <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                <i class="fas fa-cog mr-2"></i> Settings
            </a> --}}
            <hr class="my-2">
            <a href="{{ route('admin.logout') }}" class="block px-4 py-2 text-red-600 hover:bg-gray-100">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
        </div>
    </div>
</header>

<script>
    function toggleDropdown() {
        document.getElementById('user-dropdown').classList.toggle('hidden');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('user-dropdown');
        const button = e.target.closest('button');
        if (!button && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>
