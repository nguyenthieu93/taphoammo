<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('account.2fa.title-verify') }}</title>
    <meta property="og:image" content="{{ asset('/assets/img/website-screenshot.jpg') }}"/>
    <link rel="shortcut icon" href="{{ asset('/assets/img/favicon.png') }}?v={{ filemtime(public_path('assets/img/favicon.png')) }}"/>
    <!-- Tabler CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css" rel="stylesheet">
    <!-- Tabler Icons -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/tabler-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler-flags.min.css">
    <style>
        .language-flag {
            width: 20px;
            height: 15px;
            border-radius: 2px;
            display: inline-block;
            background-size: cover;
            background-position: center;
        }
        .verification-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            border: 2px solid #dadfe7;
            border-radius: 6px;
            margin: 0 5px;
            outline: none;
            transition: all 0.3s ease;
        }
        
        .verification-input:focus {
            border-color: #206bc4;
            box-shadow: 0 0 0 3px rgba(32, 107, 196, 0.1);
        }
        
        .verification-input:invalid {
            border-color: #d63384;
        }
        
        .verification-input.filled {
            border-color: #2fb344;
            background-color: #f8fafc;
        }
        
        .verification-container {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 20px 0;
        }
        
        .auth-form {
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 0 1px rgba(98, 105, 118, 0.16), 0 2px 4px rgba(98, 105, 118, 0.12);
            padding: 2rem;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .error-message {
            display: none;
            margin-top: 1rem;
        }
        
        @media (max-width: 576px) {
            .verification-input {
                width: 40px;
                height: 40px;
                font-size: 20px;
                margin: 0 3px;
            }
        }
    </style>
</head>
<body class="d-flex flex-column bg-white">
    <div class="page page-center">
        <div class="container container-tight py-4">
            <div class="auth-form">
                <div class="auth-header">
                    <div class="avatar avatar-xl bg-blue-lt mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                            <path d="M9 12l2 2l4 -4" />
                        </svg>
                    </div>
                    <h2 class="h2 text-center mb-4">{{ __('account.2fa.title-verify') }}</h2>
                    <p class="text-muted text-center">{{ __('account.2fa.desc-verify') }}</p>
                </div>
                
                <form id="verificationForm" class="card-body">
                    @csrf
                    <div class="verification-container">
                        <input type="text" class="verification-input" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="0">
                        <input type="text" class="verification-input" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="1">
                        <input type="text" class="verification-input" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="2">
                        <input type="text" class="verification-input" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="3">
                        <input type="text" class="verification-input" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="4">
                        <input type="text" class="verification-input" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="5">
                    </div>
                    
                    <div class="alert alert-danger error-message" id="errorMessage">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <circle cx="12" cy="12" r="9" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                            </div>
                            <div>
                                <span id="errorText">{{ __('account.2fa.error-wrong-code') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100" id="verifyButton">
                            <span class="spinner-border spinner-border-sm me-2" role="status" id="loadingSpinner" style="display: none;"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" id="checkIcon">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <polyline points="9,11 12,14 22,4" />
                                <path d="M21 12c0 5-4 9-9 9s-9-4-9-9 4-9 9-9c.7 0 1.4 .1 2 .3" />
                            </svg>
                            {{ __('account.2fa.button-confirm') }}
                        </button>
                    </div>
                </form>
                
                <div class="hr-text">{{ __('auth.choose-language') }}</div>
                
                <div class="text-center">
                    <div class="dropdown">
                        <a href="#" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            @if(app()->getLocale() == 'vi')
                                <span class="flag flag-country-vn language-flag me-2"></span>
                                Việt Nam
                            @else
                                <span class="flag flag-country-us language-flag me-2"></span>
                                English
                            @endif
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ route('user.change-lang', 'vi') }}">
                                <span class="flag flag-country-vn language-flag me-2"></span>
                                Việt Nam
                            </a>
                            <a class="dropdown-item" href="{{ route('user.change-lang', 'en') }}">
                                <span class="flag flag-country-us language-flag me-2"></span>
                                English
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabler JS -->
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.verification-input');
            const form = document.getElementById('verificationForm');
            const errorMessage = document.getElementById('errorMessage');
            const errorText = document.getElementById('errorText');
            const verifyButton = document.getElementById('verifyButton');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const checkIcon = document.getElementById('checkIcon');
            
            // Auto focus first input
            inputs[0].focus();
            
            // Input handling
            inputs.forEach((input, index) => {
                input.addEventListener('input', function(e) {
                    const value = e.target.value;
                    
                    // Only allow numbers
                    if (!/^\d*$/.test(value)) {
                        e.target.value = '';
                        return;
                    }
                    
                    // Add filled class if has value
                    if (value) {
                        e.target.classList.add('filled');
                        // Auto move to next input
                        if (index < inputs.length - 1) {
                            inputs[index + 1].focus();
                        }
                    } else {
                        e.target.classList.remove('filled');
                    }
                    
                    hideError();
                    checkComplete();
                });
                
                input.addEventListener('keydown', function(e) {
                    // Handle backspace
                    if (e.key === 'Backspace' && !e.target.value && index > 0) {
                        inputs[index - 1].focus();
                        inputs[index - 1].value = '';
                        inputs[index - 1].classList.remove('filled');
                    }
                    
                    // Handle arrow keys
                    if (e.key === 'ArrowLeft' && index > 0) {
                        inputs[index - 1].focus();
                    }
                    if (e.key === 'ArrowRight' && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });
                
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pastedData = e.clipboardData.getData('text');
                    
                    // Only process if it's 6 digits
                    if (/^\d{6}$/.test(pastedData)) {
                        inputs.forEach((inp, idx) => {
                            inp.value = pastedData[idx];
                            inp.classList.add('filled');
                        });
                        checkComplete();
                    }
                });
            });
            
            function checkComplete() {
                const code = getVerificationCode();
                verifyButton.disabled = code.length !== 6;
            }
            
            function getVerificationCode() {
                return Array.from(inputs).map(input => input.value).join('');
            }
            
            function showError(message) {
                errorText.textContent = message;
                errorMessage.style.display = 'block';
                
                // Shake animation
                inputs.forEach(input => {
                    input.style.animation = 'shake 0.5s';
                    input.addEventListener('animationend', () => {
                        input.style.animation = '';
                    });
                });
            }
            
            function hideError() {
                errorMessage.style.display = 'none';
            }
            
            function setLoading(loading) {
                if (loading) {
                    loadingSpinner.style.display = 'inline-block';
                    checkIcon.style.display = 'none';
                    verifyButton.disabled = true;
                } else {
                    loadingSpinner.style.display = 'none';
                    checkIcon.style.display = 'inline-block';
                    verifyButton.disabled = false;
                }
            }
            
            // Form submission
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const code = getVerificationCode();
                if (code.length !== 6) {
                    showError('{{ __("account.2fa.error-incomplete") }}');
                    return;
                }
                
                hideError();
                setLoading(true);
                
                try {
                    const formData = new FormData();
                    formData.append('_token', document.querySelector('input[name="_token"]').value);
                    formData.append('code', code);
                    
                    const response = await fetch('{{ route("user.two-factor-auth.verify.post") }}', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Success
                        verifyButton.innerHTML = '<i class="ti ti-check me-1"></i> {{ __("account.2fa.button-success") }}';
                        verifyButton.classList.remove('btn-primary');
                        verifyButton.classList.add('btn-success');
                        
                        showToast('{{ __("account.2fa.notification-verify-success") }}', 1000);
                        
                        setTimeout(() => {
                            window.location.href = result.redirect || '{{ route("user.dashboard") }}';
                        }, 1200);
                    } else {
                        throw new Error(result.message || '{{ __("account.2fa.error-wrong-code") }}');
                    }
                } catch (error) {
                    console.error('2FA verification error:', error);
                    showError(error.message || '{{ __("account.2fa.error-wrong-code") }}');
                    
                    // Clear inputs
                    inputs.forEach(input => {
                        input.value = '';
                        input.classList.remove('filled');
                    });
                    inputs[0].focus();
                } finally {
                    setLoading(false);
                }
            });
        });
        
        // Play notification sound
        function playNotificationSound() {
            try {
                const audio = new Audio('/assets/sounds/notification.wav');
                audio.volume = 0.5;
                audio.play().catch(e => console.log('Audio play failed:', e));
            } catch (e) {}
        }

        // Show toast notification
        function showToast(message, duration = 2000) {
            playNotificationSound();
            
            const toast = document.createElement('div');
            toast.innerHTML = `<i class="ti ti-check-circle me-2"></i>${message}`;
            toast.style.cssText = `
                position: fixed; top: 20px; right: 20px; z-index: 9999;
                padding: 12px 20px; background: #d4edda; color: #155724;
                border: 1px solid #c3e6cb; border-radius: 6px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                transition: all 0.3s ease; transform: translateX(100%); opacity: 0;
            `;
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.transform = 'translateX(0)';
                toast.style.opacity = '1';
            }, 10);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }
        
        // CSS Animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>