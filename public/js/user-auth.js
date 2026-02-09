/**
 * AIYMAN User Authentication
 * Embedded Auth Page with OTP-based login/registration
 */

(function () {
    'use strict';

    // ========================================
    // CONFIGURATION
    // ========================================
    const CONFIG = {
        countryCode: '+998',
        resendTimeout: 60,
        otpLength: 5,
        routes: {
            sendOtp: '/auth/send-otp',
            resendOtp: '/auth/resend-otp',
            verifyOtp: '/auth/verify-otp',
            register: '/auth/register',
        },
        redirectUrl: '/',
    };

    // ========================================
    // STATE
    // ========================================
    let currentMode = 'register'; // 'register' or 'login'
    let currentPhone = '';
    let countdownInterval = null;
    let isLoading = false;

    // ========================================
    // DOM ELEMENTS
    // ========================================
    const elements = {
        // Tabs
        registerTab: document.getElementById('registerTab'),
        loginTab: document.getElementById('loginTab'),

        // Steps
        phoneStep: document.getElementById('phoneStep'),
        otpStep: document.getElementById('otpStep'),
        profileStep: document.getElementById('profileStep'),
        successStep: document.getElementById('successStep'),

        // Progress
        progressSteps: document.querySelectorAll('.progress-step'),

        // Phone step
        phoneInput: document.getElementById('phoneInputEmbed'),
        sendCodeBtn: document.getElementById('sendCodeBtn'),
        phoneError: document.getElementById('phoneError'),

        // OTP step
        otpBoxes: document.querySelectorAll('.otp-box'),
        verifyCodeBtn: document.getElementById('verifyCodeBtn'),
        resendCodeBtn: document.getElementById('resendCodeBtn'),
        resendTimer: document.getElementById('resendTimer'),
        phoneDisplay: document.querySelector('.phone-display-embed'),
        backToPhone: document.getElementById('backToPhone'),

        // Profile step
        fullNameInput: document.getElementById('fullNameEmbed'),
        emailInput: document.getElementById('emailEmbed'),
        passwordInput: document.getElementById('passwordEmbed'),
        confirmPasswordInput: document.getElementById('confirmPasswordEmbed'),
        completeProfileBtn: document.getElementById('completeProfileBtn'),
        togglePassword: document.getElementById('togglePasswordEmbed'),
        toggleConfirmPassword: document.getElementById('toggleConfirmPasswordEmbed'),
        backToOtp: document.getElementById('backToOtp'),

        // Errors
        nameError: document.getElementById('nameError'),
        emailError: document.getElementById('emailError'),
        passwordError: document.getElementById('passwordError'),
        confirmPasswordError: document.getElementById('confirmPasswordError'),

        // Success step
        startShoppingBtn: document.getElementById('startShoppingBtn'),
    };

    // ========================================
    // INITIALIZATION
    // ========================================
    function init() {
        if (!elements.phoneStep) return; // Not on auth page

        bindEvents();
        checkUrlParams();
        lucide.createIcons();
    }

    function checkUrlParams() {
        const params = new URLSearchParams(window.location.search);
        if (params.get('mode') === 'login') {
            switchMode('login');
        }
    }

    // ========================================
    // EVENT BINDINGS
    // ========================================
    function bindEvents() {
        // Tab switching
        elements.registerTab?.addEventListener('click', () => switchMode('register'));
        elements.loginTab?.addEventListener('click', () => switchMode('login'));

        // Phone input formatting
        elements.phoneInput?.addEventListener('input', formatPhoneInput);
        elements.phoneInput?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') handleSendCode();
        });

        // Send code
        elements.sendCodeBtn?.addEventListener('click', handleSendCode);

        // OTP input handling
        elements.otpBoxes.forEach((box, index) => {
            box.addEventListener('input', (e) => handleOtpInput(e, index));
            box.addEventListener('keydown', (e) => handleOtpKeydown(e, index));
            box.addEventListener('paste', handleOtpPaste);
        });

        // Verify code
        elements.verifyCodeBtn?.addEventListener('click', handleVerifyCode);

        // Resend code
        elements.resendCodeBtn?.addEventListener('click', handleResendCode);

        // Back buttons
        elements.backToPhone?.addEventListener('click', () => {
            showStep('phone');
            updateProgress(1);
            clearInterval(countdownInterval);
            clearOtpBoxes();
        });

        elements.backToOtp?.addEventListener('click', () => {
            showStep('otp');
            updateProgress(2);
        });

        // Password toggles
        elements.togglePassword?.addEventListener('click', () => {
            togglePasswordVisibility(elements.passwordInput, elements.togglePassword);
        });

        elements.toggleConfirmPassword?.addEventListener('click', () => {
            togglePasswordVisibility(elements.confirmPasswordInput, elements.toggleConfirmPassword);
        });

        // Complete profile
        elements.completeProfileBtn?.addEventListener('click', handleCompleteProfile);

        // Start shopping
        elements.startShoppingBtn?.addEventListener('click', () => {
            window.location.href = CONFIG.redirectUrl;
        });

        // Clear errors on input
        elements.fullNameInput?.addEventListener('input', () => clearFieldError('fullNameEmbed', 'nameError'));
        elements.emailInput?.addEventListener('input', () => clearFieldError('emailEmbed', 'emailError'));
        elements.passwordInput?.addEventListener('input', () => clearFieldError('passwordEmbed', 'passwordError'));
        elements.confirmPasswordInput?.addEventListener('input', () => clearFieldError('confirmPasswordEmbed', 'confirmPasswordError'));
    }

    // ========================================
    // TAB SWITCHING
    // ========================================
    function switchMode(mode) {
        currentMode = mode;

        elements.registerTab?.classList.toggle('active', mode === 'register');
        elements.loginTab?.classList.toggle('active', mode === 'login');

        resetToPhoneStep();
    }

    // ========================================
    // PHONE INPUT
    // ========================================
    function formatPhoneInput(e) {
        let value = e.target.value.replace(/\D/g, '');

        // Format: 99 787 88 98
        if (value.length <= 2) {
            e.target.value = value;
        } else if (value.length <= 5) {
            e.target.value = value.slice(0, 2) + ' ' + value.slice(2);
        } else if (value.length <= 7) {
            e.target.value = value.slice(0, 2) + ' ' + value.slice(2, 5) + ' ' + value.slice(5);
        } else {
            e.target.value = value.slice(0, 2) + ' ' + value.slice(2, 5) + ' ' + value.slice(5, 7) + ' ' + value.slice(7, 9);
        }

        // Clear error
        elements.phoneInput?.classList.remove('error');
        if (elements.phoneError) elements.phoneError.textContent = '';
    }

    // ========================================
    // SEND CODE
    // ========================================
    async function handleSendCode() {
        if (isLoading) return;

        const phone = elements.phoneInput?.value.replace(/\D/g, '');

        if (!phone || phone.length < 9) {
            elements.phoneInput?.classList.add('error');
            if (elements.phoneError) {
                elements.phoneError.textContent = 'Please enter a valid phone number';
            }
            return;
        }

        currentPhone = CONFIG.countryCode + phone;

        try {
            setButtonLoading(elements.sendCodeBtn, true, 'Sending...');

            const response = await apiRequest(CONFIG.routes.sendOtp, {
                phone: currentPhone,
                mode: currentMode,
            });

            if (response.success) {
                // Update phone display
                if (elements.phoneDisplay) {
                    elements.phoneDisplay.textContent = CONFIG.countryCode + ' ' + elements.phoneInput.value;
                }

                showStep('otp');
                updateProgress(2);
                startResendCountdown();
                elements.otpBoxes[0]?.focus();

                showToast('success', response.message);

                // Show debug OTP in development
                if (response.debug_otp) {
                    console.log('Debug OTP:', response.debug_otp);
                    showToast('info', `Dev OTP: ${response.debug_otp}`);
                }
            }
        } catch (error) {
            handleApiError(error, 'phoneError');

            // Auto-switch mode if needed
            if (error.status === 404 && currentMode === 'login') {
                showToast('info', 'No account found. Please create one.');
                setTimeout(() => switchMode('register'), 1500);
            } else if (error.status === 409 && currentMode === 'register') {
                showToast('info', 'Account exists. Please login.');
                setTimeout(() => switchMode('login'), 1500);
            }
        } finally {
            setButtonLoading(elements.sendCodeBtn, false, 'Send verification code');
        }

        lucide.createIcons();
    }

    // ========================================
    // OTP INPUT HANDLING
    // ========================================
    function handleOtpInput(e, index) {
        const value = e.target.value;

        // Only allow numbers
        if (!/^\d*$/.test(value)) {
            e.target.value = '';
            return;
        }

        if (value.length === 1) {
            e.target.classList.add('filled');
            e.target.classList.remove('error');

            // Move to next
            if (index < elements.otpBoxes.length - 1) {
                elements.otpBoxes[index + 1].focus();
            } else {
                // Auto verify when all filled
                setTimeout(handleVerifyCode, 100);
            }
        }
    }

    function handleOtpKeydown(e, index) {
        if (e.key === 'Backspace') {
            if (!e.target.value && index > 0) {
                elements.otpBoxes[index - 1].focus();
                elements.otpBoxes[index - 1].value = '';
                elements.otpBoxes[index - 1].classList.remove('filled');
            } else {
                e.target.classList.remove('filled');
            }
        }
    }

    function handleOtpPaste(e) {
        e.preventDefault();
        const pastedData = e.clipboardData.getData('text').replace(/\D/g, '');
        const startIndex = parseInt(e.target.dataset.index) || 0;

        for (let i = 0; i < Math.min(pastedData.length, elements.otpBoxes.length - startIndex); i++) {
            elements.otpBoxes[startIndex + i].value = pastedData[i];
            elements.otpBoxes[startIndex + i].classList.add('filled');
        }

        // Focus last filled or last box
        const lastIndex = Math.min(startIndex + pastedData.length, elements.otpBoxes.length - 1);
        elements.otpBoxes[lastIndex].focus();

        // Auto verify if all filled
        if (startIndex + pastedData.length >= elements.otpBoxes.length) {
            setTimeout(handleVerifyCode, 100);
        }
    }

    function getOtpCode() {
        return Array.from(elements.otpBoxes).map(box => box.value).join('');
    }

    function clearOtpBoxes() {
        elements.otpBoxes.forEach(box => {
            box.value = '';
            box.classList.remove('filled', 'error');
        });
    }

    // ========================================
    // VERIFY CODE
    // ========================================
    async function handleVerifyCode() {
        if (isLoading) return;

        const code = getOtpCode();

        if (code.length !== CONFIG.otpLength) {
            elements.otpBoxes.forEach(box => box.classList.add('error'));
            showToast('error', 'Please enter the complete verification code');
            return;
        }

        try {
            setButtonLoading(elements.verifyCodeBtn, true, 'Verifying...');

            const response = await apiRequest(CONFIG.routes.verifyOtp, {
                phone: currentPhone,
                otp: code,
                mode: currentMode,
            });

            if (response.success) {
                clearInterval(countdownInterval);

                if (response.requires_profile) {
                    // Registration flow - show profile step
                    showStep('profile');
                    updateProgress(3);
                    showToast('success', 'Phone verified! Complete your profile.');
                } else {
                    // Login flow - redirect
                    showToast('success', response.message);
                    setTimeout(() => {
                        window.location.href = response.redirect || CONFIG.redirectUrl;
                    }, 1000);
                }
            }
        } catch (error) {
            handleApiError(error);
            clearOtpBoxes();
            elements.otpBoxes[0]?.focus();
        } finally {
            setButtonLoading(elements.verifyCodeBtn, false, 'Verify & Continue');
        }

        lucide.createIcons();
    }

    // ========================================
    // RESEND CODE
    // ========================================
    async function handleResendCode() {
        if (isLoading || elements.resendCodeBtn?.disabled) return;

        try {
            elements.resendCodeBtn.disabled = true;
            elements.resendCodeBtn.textContent = 'Sending...';

            const response = await apiRequest(CONFIG.routes.resendOtp, {
                phone: currentPhone,
                mode: currentMode,
            });

            if (response.success) {
                clearOtpBoxes();
                elements.otpBoxes[0]?.focus();

                // Restart countdown
                elements.resendCodeBtn.innerHTML = 'Resend in <span id="resendTimer">60</span>s';
                startResendCountdown();

                showToast('success', response.message);

                // Show debug OTP
                if (response.debug_otp) {
                    console.log('Debug OTP:', response.debug_otp);
                    showToast('info', `Dev OTP: ${response.debug_otp}`);
                }
            }
        } catch (error) {
            handleApiError(error);
            elements.resendCodeBtn.disabled = false;
            elements.resendCodeBtn.textContent = 'Resend code';
        }
    }

    function startResendCountdown() {
        let seconds = CONFIG.resendTimeout;

        if (elements.resendCodeBtn) {
            elements.resendCodeBtn.disabled = true;
            elements.resendCodeBtn.innerHTML = `Resend in <span id="resendTimer">${seconds}</span>s`;
        }

        clearInterval(countdownInterval);
        countdownInterval = setInterval(() => {
            seconds--;

            const timerEl = document.getElementById('resendTimer');
            if (timerEl) timerEl.textContent = seconds;

            if (seconds <= 0) {
                clearInterval(countdownInterval);
                if (elements.resendCodeBtn) {
                    elements.resendCodeBtn.disabled = false;
                    elements.resendCodeBtn.textContent = 'Resend code';
                }
            }
        }, 1000);
    }

    // ========================================
    // COMPLETE PROFILE
    // ========================================
    async function handleCompleteProfile() {
        if (isLoading) return;

        const fullName = elements.fullNameInput?.value.trim();
        const email = elements.emailInput?.value.trim();
        const password = elements.passwordInput?.value;
        const confirmPassword = elements.confirmPasswordInput?.value;

        // Clear previous errors
        clearAllErrors();

        let hasError = false;

        // Validate full name
        if (!fullName || fullName.length < 2) {
            showFieldError('fullNameEmbed', 'nameError', 'Full name is required');
            hasError = true;
        }

        // Validate email (if provided)
        if (email && !isValidEmail(email)) {
            showFieldError('emailEmbed', 'emailError', 'Please enter a valid email');
            hasError = true;
        }

        // Validate password
        if (!password || password.length < 6) {
            showFieldError('passwordEmbed', 'passwordError', 'Password must be at least 6 characters');
            hasError = true;
        }

        // Validate confirm password
        if (password !== confirmPassword) {
            showFieldError('confirmPasswordEmbed', 'confirmPasswordError', 'Passwords do not match');
            hasError = true;
        }

        if (hasError) return;

        try {
            setButtonLoading(elements.completeProfileBtn, true, 'Creating account...');

            const response = await apiRequest(CONFIG.routes.register, {
                full_name: fullName,
                email: email || null,
                password: password,
                password_confirmation: confirmPassword,
            });

            if (response.success) {
                showStep('success');
                showToast('success', response.message);
            }
        } catch (error) {
            handleApiError(error);

            // Handle field-specific errors
            if (error.errors) {
                if (error.errors.full_name) showFieldError('fullNameEmbed', 'nameError', error.errors.full_name[0]);
                if (error.errors.email) showFieldError('emailEmbed', 'emailError', error.errors.email[0]);
                if (error.errors.password) showFieldError('passwordEmbed', 'passwordError', error.errors.password[0]);
                if (error.errors.password_confirmation) showFieldError('confirmPasswordEmbed', 'confirmPasswordError', error.errors.password_confirmation[0]);
            }
        } finally {
            setButtonLoading(elements.completeProfileBtn, false, 'Create Account');
        }

        lucide.createIcons();
    }

    // ========================================
    // PASSWORD TOGGLE
    // ========================================
    function togglePasswordVisibility(input, button) {
        if (!input || !button) return;

        const type = input.type === 'password' ? 'text' : 'password';
        input.type = type;

        button.innerHTML = `<i data-lucide="${type === 'password' ? 'eye' : 'eye-off'}" width="20" height="20"></i>`;
        lucide.createIcons();
    }

    // ========================================
    // STEP NAVIGATION
    // ========================================
    function showStep(step) {
        elements.phoneStep?.classList.remove('active');
        elements.otpStep?.classList.remove('active');
        elements.profileStep?.classList.remove('active');
        elements.successStep?.classList.remove('active');

        switch (step) {
            case 'phone':
                elements.phoneStep?.classList.add('active');
                break;
            case 'otp':
                elements.otpStep?.classList.add('active');
                break;
            case 'profile':
                elements.profileStep?.classList.add('active');
                break;
            case 'success':
                elements.successStep?.classList.add('active');
                break;
        }

        lucide.createIcons();
    }

    function updateProgress(stepNumber) {
        elements.progressSteps.forEach((step, index) => {
            const stepNum = index + 1;

            if (stepNum < stepNumber) {
                step.classList.add('completed');
                step.classList.remove('active');
            } else if (stepNum === stepNumber) {
                step.classList.add('active');
                step.classList.remove('completed');
            } else {
                step.classList.remove('active', 'completed');
            }
        });
    }

    function resetToPhoneStep() {
        showStep('phone');
        updateProgress(1);

        // Clear all inputs
        if (elements.phoneInput) elements.phoneInput.value = '';
        clearOtpBoxes();
        if (elements.fullNameInput) elements.fullNameInput.value = '';
        if (elements.emailInput) elements.emailInput.value = '';
        if (elements.passwordInput) elements.passwordInput.value = '';
        if (elements.confirmPasswordInput) elements.confirmPasswordInput.value = '';

        // Clear errors
        clearAllErrors();

        clearInterval(countdownInterval);
    }

    // ========================================
    // ERROR HANDLING
    // ========================================
    function showFieldError(inputId, errorId, message) {
        const input = document.getElementById(inputId);
        const error = document.getElementById(errorId);

        if (input) input.classList.add('error');
        if (error) error.textContent = message;
    }

    function clearFieldError(inputId, errorId) {
        const input = document.getElementById(inputId);
        const error = document.getElementById(errorId);

        if (input) input.classList.remove('error');
        if (error) error.textContent = '';
    }

    function clearAllErrors() {
        document.querySelectorAll('.field-error').forEach(el => el.textContent = '');
        document.querySelectorAll('.text-input, .phone-input-embed').forEach(el => {
            el.classList.remove('error');
        });
    }

    function handleApiError(error, fieldId = null) {
        const message = error.message || 'Something went wrong. Please try again.';

        if (fieldId) {
            const errorEl = document.getElementById(fieldId);
            if (errorEl) errorEl.textContent = message;
        }

        showToast('error', message);
    }

    // ========================================
    // API HELPER
    // ========================================
    async function apiRequest(url, data = {}) {
        isLoading = true;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(data),
        });

        isLoading = false;

        const result = await response.json();

        if (!response.ok) {
            const error = new Error(result.message || 'Something went wrong');
            error.status = response.status;
            error.errors = result.errors;
            throw error;
        }

        return result;
    }

    // ========================================
    // UI HELPERS
    // ========================================
    function setButtonLoading(button, loading, text = '') {
        if (!button) return;

        button.disabled = loading;

        if (loading) {
            button.dataset.originalText = button.textContent;
            button.innerHTML = `<span class="spinner"></span> ${text}`;
        } else {
            button.textContent = text || button.dataset.originalText || 'Submit';
        }
    }

    function showToast(type, message) {
        // Use PHP Flasher if available
        if (typeof flasher !== 'undefined') {
            flasher[type](message);
            return;
        }

        // Fallback toast
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 9999;
            animation: toastSlideIn 0.3s ease;
            background: ${type === 'error' ? '#dc2626' : type === 'success' ? '#16a34a' : '#2563eb'};
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'toastSlideOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // ========================================
    // CSS ANIMATIONS
    // ========================================
    const style = document.createElement('style');
    style.textContent = `
        @keyframes toastSlideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes toastSlideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.8s ease-in-out infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);

    // ========================================
    // INITIALIZE ON DOM READY
    // ========================================
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Export for global access
    window.UserAuth = {
        switchMode,
        showStep,
        resetToPhoneStep,
    };

})();