@extends('user.layouts.app')

@section('title', 'Login or Create Account')

@section('content')
    <!-- Embedded Auth Page Section -->
    <section class="embedded-auth-section">
        <div class="embedded-auth-container">
            <!-- Left Side - Illustration/Branding -->
            <div class="auth-illustration">
                <div class="auth-brand">
                    <img src="{{ asset('assets/logo.png') }}" alt="AIYMAN" class="auth-logo">
                    <h2 class="auth-brand-title">Welcome to AIYMAN</h2>
                    <p class="auth-brand-subtitle">Your trusted health and wellness marketplace</p>
                </div>

                <div class="auth-features">
                    <div class="auth-feature-item">
                        <div class="feature-icon">
                            <i data-lucide="shield-check" width="24" height="24"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Secure & Safe</h4>
                            <p>Your data is protected with encryption</p>
                        </div>
                    </div>

                    <div class="auth-feature-item">
                        <div class="feature-icon">
                            <i data-lucide="truck" width="24" height="24"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Fast Delivery</h4>
                            <p>Get your orders delivered quickly</p>
                        </div>
                    </div>

                    <div class="auth-feature-item">
                        <div class="feature-icon">
                            <i data-lucide="star" width="24" height="24"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Quality Products</h4>
                            <p>100% authentic health products</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Auth Form -->
            <div class="auth-form-container">
                <!-- Progress Indicator -->
                <div class="auth-progress">
                    <div class="progress-step active" data-step="1">
                        <div class="step-circle">1</div>
                        <span class="step-label">Phone</span>
                    </div>
                    <div class="progress-line"></div>
                    <div class="progress-step" data-step="2">
                        <div class="step-circle">2</div>
                        <span class="step-label">Verify</span>
                    </div>
                    <div class="progress-line"></div>
                    <div class="progress-step" data-step="3">
                        <div class="step-circle">3</div>
                        <span class="step-label">Complete</span>
                    </div>
                </div>

                <!-- Auth Mode Tabs -->
                <div class="auth-tabs">
                    <button class="auth-tab active" data-mode="register" id="registerTab">
                        Create Account
                    </button>
                    <button class="auth-tab" data-mode="login" id="loginTab">
                        Login
                    </button>
                </div>

                <!-- Step 1: Phone Number -->
                <div class="auth-form-step active" id="phoneStep">
                    <h1 class="form-step-title">Enter your phone number</h1>
                    <p class="form-step-description">We'll send you a verification code</p>

                    <div class="form-field">
                        <label class="field-label">Phone number</label>
                        <div class="phone-input-group">
                            <div class="country-selector" id="embedCountrySelect">
                                <span class="country-flag-embed">🇺🇿</span>
                                <span class="country-code-embed">+998</span>
                                <i data-lucide="chevron-down" width="16" height="16"></i>
                            </div>
                            <input type="tel" class="phone-input-embed" id="phoneInputEmbed" placeholder="99 787 88 98"
                                maxlength="12">
                        </div>
                        <span class="field-error" id="phoneError"></span>
                    </div>

                    <button class="btn-primary" id="sendCodeBtn">
                        Send verification code
                    </button>

                    <p class="form-footer-text">
                        By continuing, you agree to our
                        <a href="#" class="text-link">Terms of Service</a> and
                        <a href="#" class="text-link">Privacy Policy</a>
                    </p>
                </div>

                <!-- Step 2: OTP Verification -->
                <div class="auth-form-step" id="otpStep">
                    <button class="back-btn" id="backToPhone">
                        <i data-lucide="arrow-left" width="20" height="20"></i>
                        Back
                    </button>

                    <h1 class="form-step-title">Enter verification code</h1>
                    <p class="form-step-description">
                        We sent a 5-digit code to<br>
                        <strong class="phone-display-embed">+998 99 787 88 98</strong>
                    </p>

                    <div class="otp-container">
                        <input type="text" class="otp-box" maxlength="1" data-index="0" inputmode="numeric">
                        <input type="text" class="otp-box" maxlength="1" data-index="1" inputmode="numeric">
                        <input type="text" class="otp-box" maxlength="1" data-index="2" inputmode="numeric">
                        <input type="text" class="otp-box" maxlength="1" data-index="3" inputmode="numeric">
                        <input type="text" class="otp-box" maxlength="1" data-index="4" inputmode="numeric">
                    </div>

                    <div class="otp-footer">
                        <p class="resend-text">
                            Didn't receive code?
                            <button class="resend-btn" id="resendCodeBtn" disabled>
                                Resend in <span id="resendTimer">60</span>s
                            </button>
                        </p>
                    </div>

                    <button class="btn-primary" id="verifyCodeBtn">
                        Verify & Continue
                    </button>
                </div>

                <!-- Step 3: Complete Profile (Register only) -->
                <div class="auth-form-step" id="profileStep">
                    <button class="back-btn" id="backToOtp">
                        <i data-lucide="arrow-left" width="20" height="20"></i>
                        Back
                    </button>

                    <h1 class="form-step-title">Complete your profile</h1>
                    <p class="form-step-description">Just a few more details to get started</p>

                    <div class="form-field">
                        <label class="field-label">Full name <span class="required">*</span></label>
                        <input type="text" class="text-input" id="fullNameEmbed" placeholder="Enter your full name">
                        <span class="field-error" id="nameError"></span>
                    </div>

                    <div class="form-field">
                        <label class="field-label">Email <span class="optional">(optional)</span></label>
                        <input type="email" class="text-input" id="emailEmbed" placeholder="your.email@example.com">
                        <span class="field-error" id="emailError"></span>
                    </div>

                    <div class="form-field">
                        <label class="field-label">Password <span class="required">*</span></label>
                        <div class="password-field">
                            <input type="password" class="text-input" id="passwordEmbed"
                                placeholder="Create a strong password">
                            <button type="button" class="eye-btn" id="togglePasswordEmbed">
                                <i data-lucide="eye" width="20" height="20"></i>
                            </button>
                        </div>
                        <span class="field-hint">At least 6 characters</span>
                        <span class="field-error" id="passwordError"></span>
                    </div>

                    <div class="form-field">
                        <label class="field-label">Confirm password <span class="required">*</span></label>
                        <div class="password-field">
                            <input type="password" class="text-input" id="confirmPasswordEmbed"
                                placeholder="Re-enter your password">
                            <button type="button" class="eye-btn" id="toggleConfirmPasswordEmbed">
                                <i data-lucide="eye" width="20" height="20"></i>
                            </button>
                        </div>
                        <span class="field-error" id="confirmPasswordError"></span>
                    </div>

                    <button class="btn-primary" id="completeProfileBtn">
                        Create Account
                    </button>
                </div>

                <!-- Success State -->
                <div class="auth-form-step" id="successStep">
                    <div class="success-content">
                        <div class="success-icon">
                            <i data-lucide="check-circle" width="64" height="64"></i>
                        </div>
                        <h1 class="success-title">Welcome to AIYMAN!</h1>
                        <p class="success-description">Your account has been created successfully</p>
                        <button class="btn-primary" id="startShoppingBtn">
                            Start Shopping
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/user-auth.js') }}"></script>
@endpush
