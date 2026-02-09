{{-- resources/views/vendor/layouts/partials/header.blade.php --}}
<header class="bg-white border-b px-6 py-4 flex items-center justify-between sticky top-0 z-10">
    
    {{-- Mobile Menu Toggle --}}
    <button class="lg:hidden text-gray-600 hover:text-gray-800" onclick="toggleMobileSidebar()">
        <i class="fas fa-bars text-xl"></i>
    </button>
    
    {{-- Search (Optional) --}}
    <div class="hidden md:flex items-center flex-1 max-w-md ml-4">
        <div class="relative w-full">
            <input type="text" placeholder="Search..." 
                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
        </div>
    </div>
    
    {{-- Right Side --}}
    <div class="flex items-center gap-4">
        
        {{-- View Store --}}
        <a href="#" target="_blank" 
           class="hidden sm:flex items-center px-3 py-2 text-sm text-emerald-600 hover:bg-emerald-50 rounded-lg transition">
            <i class="fas fa-external-link-alt mr-2"></i>
            <span>View Store</span>
        </a>
        
        {{-- Notifications --}}
        <button class="relative p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
            <i class="fas fa-bell text-xl"></i>
            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
        </button>
        
        {{-- Profile Dropdown --}}
        <div class="relative" id="profile-dropdown">
            <button onclick="toggleProfileDropdown()" class="flex items-center gap-2 p-2 hover:bg-gray-100 rounded-lg">
                <img src="{{ auth()->guard('vendor')->user()->logo_url }}" 
                     alt="Profile" class="w-8 h-8 rounded-full object-cover">
                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
            </button>
            
            <div id="profile-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border py-2 z-50">
                <a href="{{ route('vendor.profile.edit') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-user w-5"></i>
                    <span class="ml-2">Profile</span>
                </a>
                {{-- <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-cog w-5"></i>
                    <span class="ml-2">Settings</span>
                </a> --}}
                <hr class="my-2">
                <form action="{{ route('vendor.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-4 py-2 text-red-600 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span class="ml-2">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
    function toggleProfileDropdown() {
        document.getElementById('profile-menu').classList.toggle('hidden');
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('profile-dropdown');
        if (!dropdown.contains(e.target)) {
            document.getElementById('profile-menu').classList.add('hidden');
        }
    });
</script>