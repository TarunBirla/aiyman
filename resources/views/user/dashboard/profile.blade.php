@extends('user.dashboard.layouts.dashboard')

@section('dashboard-content')
    <h2 class="content-title">{{ $user->full_name }}</h2>

    {{-- Success/Error Messages --}}
    @if (session('success'))
        <div class="alert alert-success" id="successAlert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" id="errorAlert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Profile Form --}}
    <form id="profileForm">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <!-- First Name -->
            <div class="form-group">
                <label class="form-label">First name</label>
                <input type="text" class="form-input @error('first_name') is-invalid @enderror" name="first_name"
                    id="firstName" value="{{ old('first_name', $user->first_name) }}" required>
                <span class="error-message" id="firstNameError"></span>
            </div>

            <!-- Last Name -->
            <div class="form-group">
                <label class="form-label">Last name</label>
                <input type="text" class="form-input @error('last_name') is-invalid @enderror" name="last_name"
                    id="lastName" value="{{ old('last_name', $user->last_name) }}" required>
                <span class="error-message" id="lastNameError"></span>
            </div>

            <!-- Date of Birth -->
            <div class="form-group">
                <label class="form-label">Date of birth</label>
                <div class="date-input-wrapper">
                    <input type="text" class="form-input @error('date_of_birth') is-invalid @enderror"
                        name="date_of_birth" id="dateOfBirth" placeholder="dd/mm/yyyy"
                        value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}"
                        onfocus="(this.type='date')" onblur="if(!this.value)(this.type='text')">
                    <i data-lucide="calendar" width="18" height="18" class="date-icon"></i>
                </div>
                <span class="error-message" id="dateOfBirthError"></span>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" class="form-input @error('email') is-invalid @enderror" name="email" id="email"
                    value="{{ old('email', $user->email) }}">
                <span class="error-message" id="emailError"></span>
            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label class="form-label">Phone number</label>
                <div class="phone-wrapper">
                    <div class="phone-prefix">
                        <span class="flag-icon-uz"></span>
                        <span>+998</span>
                    </div>
                    <input type="tel" class="form-input @error('phone') is-invalid @enderror" name="phone"
                        id="phoneInput" value="{{ old('phone', $user->formatted_phone) }}" placeholder="00 - 000 - 00 - 00">
                    <button type="button" class="input-clear-btn" onclick="clearPhoneInput()">
                        <i data-lucide="x" width="14" height="14"></i>
                    </button>
                </div>
                <span class="error-message" id="phoneError"></span>
            </div>

            <!-- Gender -->
            <div class="form-group">
                <label class="form-label">Gender</label>
                <div class="gender-toggle" id="genderToggle">
                    <button type="button"
                        class="gender-option {{ old('gender', $user->gender) === 'Woman' ? 'active' : '' }}"
                        data-value="Woman">Woman</button>
                    <button type="button"
                        class="gender-option {{ old('gender', $user->gender) === 'Man' ? 'active' : '' }}"
                        data-value="Man">Man</button>
                    <input type="hidden" name="gender" id="genderInput"
                        value="{{ old('gender', $user->gender ?? 'Woman') }}">
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="dashboard-actions">
            <button type="submit" class="save-btn" id="saveProfileBtn">Save Changes</button>
        </div>
    </form>

    {{-- Password Change Section --}}
    <div class="password-section">
        <h3 class="section-title-product">Change Password</h3>

        <form id="passwordForm">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <!-- Current Password -->
                <div class="form-group">
                    <label class="form-label">Current Password</label>
                    <div class="password-input-wrapper">
                        <input type="password" class="form-input" name="current_password" id="currentPassword" required>
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('currentPassword')">
                            <i data-lucide="eye" width="18" height="18" class="eye-icon"></i>
                            <i data-lucide="eye-off" width="18" height="18" class="eye-off-icon"
                                style="display: none;"></i>
                        </button>
                    </div>
                    <span class="error-message" id="currentPasswordError"></span>
                </div>

                <!-- New Password -->
                <div class="form-group">
                    <label class="form-label">New Password</label>
                    <div class="password-input-wrapper">
                        <input type="password" class="form-input" name="new_password" id="newPassword" required>
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('newPassword')">
                            <i data-lucide="eye" width="18" height="18" class="eye-icon"></i>
                            <i data-lucide="eye-off" width="18" height="18" class="eye-off-icon"
                                style="display: none;"></i>
                        </button>
                    </div>
                    <span class="error-message" id="newPasswordError"></span>
                    <small class="form-hint">Minimum 8 characters, with uppercase, lowercase, and numbers</small>
                </div>

                <!-- Confirm New Password -->
                <div class="form-group">
                    <label class="form-label">Confirm New Password</label>
                    <div class="password-input-wrapper">
                        <input type="password" class="form-input" name="new_password_confirmation"
                            id="newPasswordConfirmation" required>
                        <button type="button" class="password-toggle-btn"
                            onclick="togglePassword('newPasswordConfirmation')">
                            <i data-lucide="eye" width="18" height="18" class="eye-icon"></i>
                            <i data-lucide="eye-off" width="18" height="18" class="eye-off-icon"
                                style="display: none;"></i>
                        </button>
                    </div>
                    <span class="error-message" id="newPasswordConfirmationError"></span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="dashboard-actions">
                <button type="submit" class="save-btn" id="changePasswordBtn">Change Password</button>
            </div>
        </form>
    </div>
@endsection

@push('dashboard-scripts')
    <script>
        // ========================================
        // DASHBOARD PROFILE FUNCTIONALITY
        // ========================================

        document.addEventListener('DOMContentLoaded', function() {
            initGenderToggle();
            initPhoneInput();
            initProfileForm();
            initPasswordForm();
            lucide.createIcons();
        });

        // Gender Toggle
        function initGenderToggle() {
            const genderOptions = document.querySelectorAll('.gender-option');
            const genderInput = document.getElementById('genderInput');

            genderOptions.forEach(option => {
                option.addEventListener('click', () => {
                    genderOptions.forEach(opt => opt.classList.remove('active'));
                    option.classList.add('active');
                    genderInput.value = option.dataset.value;
                });
            });
        }

        // Phone Input Formatting
        function initPhoneInput() {
            const phoneInput = document.getElementById('phoneInput');
            if (phoneInput) {
                phoneInput.addEventListener('input', (e) => {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 9) value = value.slice(0, 9);

                    let formatted = '';
                    if (value.length > 0) formatted += value.substring(0, 2);
                    if (value.length > 2) formatted += ' - ' + value.substring(2, 5);
                    if (value.length > 5) formatted += ' - ' + value.substring(5, 7);
                    if (value.length > 7) formatted += ' - ' + value.substring(7, 9);

                    e.target.value = formatted;
                });
            }
        }

        function clearPhoneInput() {
            document.getElementById('phoneInput').value = '';
        }

        // Clear all error messages
        function clearErrors() {
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            document.querySelectorAll('.form-input').forEach(el => el.classList.remove('is-invalid'));
        }

        // Display validation errors
        function displayErrors(errors) {
            clearErrors();
            for (const [field, messages] of Object.entries(errors)) {
                const errorElement = document.getElementById(field.replace(/_/g, '') + 'Error') ||
                    document.getElementById(toCamelCase(field) + 'Error');
                const inputElement = document.querySelector(`[name="${field}"]`);

                if (errorElement) {
                    errorElement.textContent = messages[0];
                }
                if (inputElement) {
                    inputElement.classList.add('is-invalid');
                }
            }
        }

        function toCamelCase(str) {
            return str.replace(/_([a-z])/g, (g) => g[1].toUpperCase());
        }

        // Profile Form Submission
        function initProfileForm() {
            const profileForm = document.getElementById('profileForm');
            const saveBtn = document.getElementById('saveProfileBtn');

            profileForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const originalText = saveBtn.textContent;
                saveBtn.textContent = 'Saving...';
                saveBtn.disabled = true;
                saveBtn.style.opacity = '0.7';

                clearErrors();

                // Prepare phone number (remove formatting)
                const phoneInput = document.getElementById('phoneInput');
                const phoneValue = phoneInput.value.replace(/\D/g, '');

                const formData = new FormData(profileForm);
                formData.set('phone', phoneValue ? '+998' + phoneValue : '');

                try {
                    const response = await fetch('{{ route('user.dashboard.profile.update') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-HTTP-Method-Override': 'PUT'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        showNotification('success', data.message);

                        // Update sidebar name if changed
                        if (data.user && data.user.full_name) {
                            document.querySelector('.sidebar-header').textContent = data.user.full_name;
                            document.querySelector('.content-title').textContent = data.user.full_name;
                        }
                    } else {
                        if (data.errors) {
                            displayErrors(data.errors);
                        }
                        showNotification('error', data.message || 'Failed to update profile');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showNotification('error', 'An error occurred. Please try again.');
                } finally {
                    saveBtn.textContent = originalText;
                    saveBtn.disabled = false;
                    saveBtn.style.opacity = '1';
                    lucide.createIcons();
                }
            });
        }

        // Password Form Submission
        function initPasswordForm() {
            const passwordForm = document.getElementById('passwordForm');
            const changePasswordBtn = document.getElementById('changePasswordBtn');

            passwordForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const originalText = changePasswordBtn.textContent;
                changePasswordBtn.textContent = 'Changing...';
                changePasswordBtn.disabled = true;
                changePasswordBtn.style.opacity = '0.7';

                // Clear previous errors
                document.querySelectorAll('#passwordForm .error-message').forEach(el => el.textContent = '');
                document.querySelectorAll('#passwordForm .form-input').forEach(el => el.classList.remove(
                    'is-invalid'));

                const formData = new FormData(passwordForm);

                try {
                    const response = await fetch('{{ route('user.dashboard.profile.password') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-HTTP-Method-Override': 'PUT'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        showNotification('success', data.message);
                        passwordForm.reset();
                    } else {
                        if (data.errors) {
                            displayErrors(data.errors);
                        }
                        showNotification('error', data.message || 'Failed to change password');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showNotification('error', 'An error occurred. Please try again.');
                } finally {
                    changePasswordBtn.textContent = originalText;
                    changePasswordBtn.disabled = false;
                    changePasswordBtn.style.opacity = '1';
                    lucide.createIcons();
                }
            });
        }

        // Toggle Password Visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const wrapper = input.closest('.password-input-wrapper');
            const eyeIcon = wrapper.querySelector('.eye-icon');
            const eyeOffIcon = wrapper.querySelector('.eye-off-icon');

            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.style.display = 'none';
                eyeOffIcon.style.display = 'block';
            } else {
                input.type = 'password';
                eyeIcon.style.display = 'block';
                eyeOffIcon.style.display = 'none';
            }
        }

        // Show Notification
        function showNotification(type, message) {
            // Remove existing notifications
            document.querySelectorAll('.notification-toast').forEach(el => el.remove());

            const notification = document.createElement('div');
            notification.className = `notification-toast notification-${type}`;
            notification.innerHTML = `
        <span>${message}</span>
        <button type="button" class="notification-close" onclick="this.parentElement.remove()">
            <i data-lucide="x" width="16" height="16"></i>
        </button>
    `;

            document.body.appendChild(notification);
            lucide.createIcons();

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }
    </script>
@endpush
