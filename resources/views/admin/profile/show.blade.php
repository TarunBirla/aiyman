@extends('admin.layouts.app')

@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left Column - Avatar & Quick Info --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    {{-- Avatar --}}
                    <div class="text-center">
                        <div class="relative inline-block">
                            @if ($admin->avatar)
                                <img src="{{ asset('storage/' . $admin->avatar) }}" alt="{{ $admin->name }}"
                                    class="w-32 h-32 rounded-full object-cover mx-auto border-4 border-emerald-100">
                            @else
                                <div
                                    class="w-32 h-32 rounded-full bg-emerald-100 flex items-center justify-center mx-auto border-4 border-emerald-50">
                                    <span class="text-4xl font-bold text-emerald-600">
                                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                                    </span>
                                </div>
                            @endif

                            {{-- Avatar Upload Button --}}
                            <label
                                class="absolute bottom-0 right-0 p-2 bg-emerald-600 text-white rounded-full cursor-pointer hover:bg-emerald-700 transition shadow-lg">
                                <i class="fas fa-camera text-sm"></i>
                                <input type="file" class="hidden" id="avatarInput" accept="image/*">
                            </label>
                        </div>

                        {{-- Hidden form for avatar upload --}}
                        <form id="avatarForm" action="{{ route('admin.profile.update') }}" method="POST"
                            enctype="multipart/form-data" class="hidden">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="name" value="{{ $admin->name }}">
                            <input type="hidden" name="email" value="{{ $admin->email }}">
                            <input type="hidden" name="phone" value="{{ $admin->phone }}">
                            <input type="file" name="avatar" id="avatarFileInput">
                        </form>

                        <h2 class="mt-4 text-xl font-semibold text-gray-900">{{ $admin->name }}</h2>
                        <p class="text-gray-500">Administrator</p>

                        @if ($admin->avatar)
                            <form action="{{ route('admin.profile.avatar.remove') }}" method="POST" class="mt-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:text-red-700"
                                    onclick="return confirm('Remove your avatar?')">
                                    <i class="fas fa-trash mr-1"></i> Remove Avatar
                                </button>
                            </form>
                        @endif
                    </div>

                    {{-- Quick Info --}}
                    <div class="mt-6 pt-6 border-t border-gray-100 space-y-4">
                        <div class="flex items-center text-sm">
                            <i class="fas fa-envelope w-5 text-gray-400"></i>
                            <span class="ml-3 text-gray-600">{{ $admin->email }}</span>
                        </div>
                        @if ($admin->phone)
                            <div class="flex items-center text-sm">
                                <i class="fas fa-phone w-5 text-gray-400"></i>
                                <span class="ml-3 text-gray-600">{{ $admin->phone }}</span>
                            </div>
                        @endif
                        <div class="flex items-center text-sm">
                            <i class="fas fa-clock w-5 text-gray-400"></i>
                            <span class="ml-3 text-gray-600">
                                Last login: {{ $admin->last_login_at?->diffForHumans() ?? 'Never' }}
                            </span>
                        </div>
                        <div class="flex items-center text-sm">
                            <i class="fas fa-calendar w-5 text-gray-400"></i>
                            <span class="ml-3 text-gray-600">
                                Member since {{ $admin->created_at->format('M d, Y') }}
                            </span>
                        </div>
                    </div>

                    {{-- Stats --}}
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <div class="text-2xl font-bold text-emerald-600">{{ $admin->articles()->count() }}</div>
                                <div class="text-xs text-gray-500">Articles</div>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <div class="text-2xl font-bold text-emerald-600">
                                    {{ $admin->articles()->where('status', 'published')->count() }}
                                </div>
                                <div class="text-xs text-gray-500">Published</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column - Edit Forms --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Profile Information --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-user-edit mr-2 text-emerald-600"></i>
                        Profile Information
                    </h3>

                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name', $admin->name) }}" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email', $admin->email) }}" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('email') border-red-500 @enderror">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" name="phone" value="{{ old('phone', $admin->phone) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('phone') border-red-500 @enderror"
                                    placeholder="+998 90 123 45 67">
                                @error('phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit"
                                class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                                <i class="fas fa-save mr-2"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Change Password --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-lock mr-2 text-emerald-600"></i>
                        Change Password
                    </h3>

                    <form action="{{ route('admin.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Current Password *</label>
                                <div class="relative">
                                    <input type="password" name="current_password" required id="currentPassword"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('current_password') border-red-500 @enderror">
                                    <button type="button"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                        onclick="togglePassword('currentPassword')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('current_password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">New Password *</label>
                                <div class="relative">
                                    <input type="password" name="password" required id="newPassword"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('password') border-red-500 @enderror">
                                    <button type="button"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                        onclick="togglePassword('newPassword')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    Minimum 8 characters, with uppercase, lowercase, and numbers
                                </p>
                                @error('password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password *</label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" required id="confirmPassword"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    <button type="button"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                        onclick="togglePassword('confirmPassword')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit"
                                class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                                <i class="fas fa-key mr-2"></i> Change Password
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Account Activity --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-shield-alt mr-2 text-emerald-600"></i>
                        Account Information
                    </h3>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-900">Account Status</div>
                                <div class="text-sm text-gray-500">Your account is currently active</div>
                            </div>
                            <span
                                class="px-3 py-1 text-sm font-medium rounded-full {{ $admin->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $admin->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-900">Last Login</div>
                                <div class="text-sm text-gray-500">
                                    @if ($admin->last_login_at)
                                        {{ $admin->last_login_at->format('F j, Y \a\t g:i A') }}
                                    @else
                                        Never
                                    @endif
                                </div>
                            </div>
                            <i class="fas fa-sign-in-alt text-gray-400"></i>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-900">Account Created</div>
                                <div class="text-sm text-gray-500">{{ $admin->created_at->format('F j, Y') }}</div>
                            </div>
                            <i class="fas fa-calendar-plus text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.nextElementSibling.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Avatar upload preview and submit
        document.getElementById('avatarInput').addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                // Copy file to the hidden form
                const dt = new DataTransfer();
                dt.items.add(this.files[0]);
                document.getElementById('avatarFileInput').files = dt.files;

                // Submit the form
                document.getElementById('avatarForm').submit();
            }
        });
    </script>
@endpush
