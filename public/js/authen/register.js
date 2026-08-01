document.addEventListener('DOMContentLoaded', function() {
    // Password visibility toggles
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const passwordConfirmInput = document.getElementById('password_confirm');
    
    // Toggle password visibility
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            togglePasswordVisibility(passwordInput, togglePassword);
        });
    }
    
    if (togglePasswordConfirm && passwordConfirmInput) {
        togglePasswordConfirm.addEventListener('click', function() {
            togglePasswordVisibility(passwordConfirmInput, togglePasswordConfirm);
        });
    }
    
    function togglePasswordVisibility(input, toggle) {
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        
        const icon = toggle.querySelector('i');
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
        
        toggle.setAttribute('aria-label', 
            type === 'password' ? 'Hiện mật khẩu' : 'Ẩn mật khẩu'
        );
    }
    
    // Password strength checker
    const passwordStrength = document.querySelector('.password-strength');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    const requirements = document.getElementById('passwordRequirements');
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            
            if (password.length > 0) {
                passwordStrength.classList.remove('d-none');
                requirements.classList.remove('d-none');
                checkPasswordStrength(password);
            } else {
                passwordStrength.classList.add('d-none');
                requirements.classList.add('d-none');
            }
        });
    }
    
    function checkPasswordStrength(password) {
        const requirements = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /\d/.test(password)
        };
        
        // Update requirement indicators
        updateRequirement('req-length', requirements.length);
        updateRequirement('req-uppercase', requirements.uppercase);
        updateRequirement('req-lowercase', requirements.lowercase);
        updateRequirement('req-number', requirements.number);
        
        // Calculate strength
        const score = Object.values(requirements).filter(Boolean).length;
        updateStrengthBar(score);
    }
    
    function updateRequirement(id, isValid) {
        const element = document.getElementById(id);
        const icon = element.querySelector('i');
        
        element.classList.toggle('valid', isValid);
        element.classList.toggle('invalid', !isValid);
        
        icon.className = isValid ? 'fas fa-check' : 'fas fa-times';
    }
    
    function updateStrengthBar(score) {
        strengthBar.className = 'password-strength-fill';
        
        switch(score) {
            case 0:
            case 1:
                strengthBar.classList.add('strength-weak');
                strengthText.textContent = 'Mật khẩu yếu';
                break;
            case 2:
                strengthBar.classList.add('strength-fair');
                strengthText.textContent = 'Mật khẩu trung bình';
                break;
            case 3:
                strengthBar.classList.add('strength-good');
                strengthText.textContent = 'Mật khẩu tốt';
                break;
            case 4:
                strengthBar.classList.add('strength-strong');
                strengthText.textContent = 'Mật khẩu mạnh';
                break;
        }
    }
    
    // Password confirmation checker
    const passwordMatch = document.getElementById('passwordMatch');
    
    if (passwordConfirmInput) {
        passwordConfirmInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirmPassword = this.value;
            
            if (confirmPassword.length > 0) {
                const isMatch = password === confirmPassword;
                passwordMatch.classList.toggle('d-none', isMatch);
                this.classList.toggle('is-invalid', !isMatch);
                this.classList.toggle('is-valid', isMatch && confirmPassword.length > 0);
                
                if (isMatch && confirmPassword.length > 0) {
                    passwordMatch.innerHTML = '<small class="text-success"><i class="fas fa-check me-1"></i>Mật khẩu khớp</small>';
                    passwordMatch.classList.remove('d-none');
                }
            } else {
                passwordMatch.classList.add('d-none');
                this.classList.remove('is-invalid', 'is-valid');
            }
        });
    }
    
    // Form submission
    const registerForm = document.getElementById('register-form');
    const submitBtn = document.getElementById('register-submit');
    const spinner = document.getElementById('register-spinner');
    const registerText = document.getElementById('register-text');
    
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            // Show loading state
            submitBtn.disabled = true;
            spinner.classList.remove('d-none');
            registerText.textContent = 'Đang đăng ký...';
            
            // Hide previous alerts
            hideAlerts();
        });
    }
    
    // Snowman animation (same as login)
    const snowman = document.getElementById('snowman');
    const leftEye = document.getElementById('leftEye');
    const rightEye = document.getElementById('rightEye');
    
    if (snowman && leftEye && rightEye) {
        snowman.addEventListener('mouseenter', function() {
            leftEye.setAttribute('r', '1');
            rightEye.setAttribute('r', '1');
        });
        
        snowman.addEventListener('mouseleave', function() {
            leftEye.setAttribute('r', '3');
            rightEye.setAttribute('r', '3');
        });
    }
    
    // Real-time validation
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    
    if (nameInput) {
        nameInput.addEventListener('blur', function() {
            validateName(this);
        });
    }
    
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            validateEmail(this);
        });
    }
    
    function validateName(input) {
        const isValid = input.value.length >= 2;
        input.classList.toggle('is-invalid', !isValid && input.value.length > 0);
        input.classList.toggle('is-valid', isValid);
    }
    
    function validateEmail(input) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const isValid = emailRegex.test(input.value);
        
        input.classList.toggle('is-invalid', !isValid && input.value.length > 0);
        input.classList.toggle('is-valid', isValid);
    }
    
    function hideAlerts() {
        const errorAlert = document.getElementById('register-error');
        const successAlert = document.getElementById('register-success');
        
        if (errorAlert) errorAlert.classList.add('d-none');
        if (successAlert) successAlert.classList.add('d-none');
    }
    
    // Auto-hide alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert:not(.d-none)');
        alerts.forEach(function(alert) {
            if (!alert.id.includes('register-')) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        });
    }, 5000);
});