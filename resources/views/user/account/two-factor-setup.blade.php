<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('account.2fa.title-2fa') }}</title>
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
            border: 2px solid #e6e7e9;
            border-radius: 8px;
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
            background-color: #f8f9fa;
        }
        
        .verification-container {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 20px 0;
        }
        
        .qr-code-container {
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 12px;
            border: 2px dashed #dee2e6;
            margin-bottom: 2rem;
        }
        
        .secret-key-container {
            background: #f1f3f4;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            position: relative;
        }
        
        .secret-key {
            font-family: 'Courier New', monospace;
            font-size: 16px;
            font-weight: bold;
            color: #495057;
            word-break: break-all;
            line-height: 1.5;
        }
        
        .copy-button {
            position: absolute;
            top: 8px;
            right: 8px;
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        
        .step {
            display: flex;
            align-items: center;
            margin: 0 1rem;
        }
        
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 8px;
        }
        
        .step.active .step-number {
            background: #206bc4;
            color: white;
        }
        
        .step.completed .step-number {
            background: #2fb344;
            color: white;
        }
        
        .step-content {
            display: none;
        }
        
        .step-content.active {
            display: block;
        }
        
        .app-download-links {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin: 1rem 0;
        }
        
        .app-link {
            display: flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            text-decoration: none;
            color: #495057;
            transition: all 0.3s ease;
        }
        
        .app-link:hover {
            border-color: #206bc4;
            background: #f8f9fa;
            text-decoration: none;
        }
        
        @media (max-width: 768px) {
            .verification-input {
                width: 40px;
                height: 40px;
                font-size: 20px;
                margin: 0 3px;
            }
            
            .app-download-links {
                flex-direction: column;
            }
            
            .step {
                margin: 0 0.5rem;
            }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    </style>
</head>
<body class="antialiased">
    <div class="page">
        <div class="page-wrapper">
            <!-- Page body -->
            <div class="page-body">
                <div class="container-xl">
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h3 class="card-title">{{ __('account.2fa.title-2fa') }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!-- Step Indicator -->
                                    <div class="step-indicator">
                                        <div class="step active" id="step1">
                                            <div class="step-number">1</div>
                                            <span>{{ __('account.2fa.process-1') }}</span>
                                        </div>
                                        <div class="step" id="step2">
                                            <div class="step-number">2</div>
                                            <span>{{ __('account.2fa.process-2') }}</span>
                                        </div>
                                        <div class="step" id="step3">
                                            <div class="step-number">3</div>
                                            <span>{{ __('account.2fa.process-3') }}</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Step 1: Download App -->
                                    <div class="step-content active" id="step1-content">
                                        <div class="text-center mb-4">
                                            <h3>{{ __('account.2fa.step-1-title') }}</h3>
                                            <p class="text-muted">{{ __('account.2fa.step-1-subtitle') }}</p>
                                        </div>
                                        
                                        <div class="app-download-links">
                                            <a href="https://apps.apple.com/app/google-authenticator/id388497605" target="_blank" class="app-link  text-red">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-apple me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M9 7c-3 0 -4 3 -4 5.5c0 3 2 7.5 4 7.5c1.088 -.046 1.679 -.5 3 -.5c1.312 0 1.5 .5 3 .5s4 -3 4 -5c-.028 -.01 -2.472 -.403 -2.5 -3c-.019 -2.17 2.416 -2.954 2.5 -3c-1.023 -1.492 -2.951 -1.963 -3.5 -2c-1.433 -.111 -2.83 1 -3.5 1c-.68 0 -1.9 -1 -3 -1z" />
                                                    <path d="M12 4a2 2 0 0 0 2 -2a2 2 0 0 0 -2 2" />
                                                </svg>
                                                {{ __('account.2fa.google-authenticator-ios') }}
                                            </a>
                                            <a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2" target="_blank" class="app-link text-green">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-google-play me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M4 3.71v16.58a.7 .7 0 0 0 1.05 .606l14.622 -8.42a.55 .55 0 0 0 0 -.953l-14.622 -8.419a.7 .7 0 0 0 -1.05 .607z" />
                                                    <path d="M15 9l-10.5 11.5" />
                                                    <path d="M4.5 3.5l10.5 11.5" />
                                                </svg>
                                                {{ __('account.2fa.google-authenticator-android') }}
                                            </a>
                                        </div>
                                        
                                        <div class="text-center mt-4">
                                            <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                                            {{ __('account.2fa.button-app-installed') }}
                                                <i class="ti ti-arrow-right ms-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Step 2: QR Code -->
                                    <div class="step-content" id="step2-content">
                                        <div class="text-center mb-4">
                                            <h3>{{ __('account.2fa.step-2-title') }}</h3>
                                            <p class="text-muted">{{ __('account.2fa.step-2-subtitle') }}</p>
                                        </div>
                                        
                                        <!-- QR Code Container -->
                                        <div class="qr-code-container">
                                            <div id="qrcode">
                                                <!-- QR Code sẽ được generate ở đây -->
                                                <img src="data:image/svg+xml;base64,{{ base64_encode($qrCodeSvg) }}" alt="QR Code" style="max-width: 200px;">
                                            </div>
                                            {{-- <p class="text-muted mt-2 mb-0">Quét mã này bằng ứng dụng xác thực</p> --}}
                                        </div>
                                        
                                        <!-- Manual Key Input -->
                                        
                                        <div class="mb-3">
                                            <h4 class="mb-2">{{ __('account.2fa.step-2-note') }}</h4>
                                            <div class="secret-key-container mt-3 p-3 bg-light border rounded" onclick="copySecret()" style="cursor: pointer;">
                                                <div class="h4 text-center secret-key font-monospace text-red" id="secret-key">{{ $secretKey }}</div>
                                            </div>
                                        </div>
                                        
                                        <div class="text-center">
                                            <button type="button" class="btn btn-outline-secondary me-2" onclick="prevStep(1)">
                                                <i class="ti ti-arrow-left me-1"></i>
                                                {{ __('account.2fa.button-back') }}
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                                            {{ __('account.2fa.button-scanned') }}
                                                <i class="ti ti-arrow-right ms-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Step 3: Verify -->
                                    <div class="step-content" id="step3-content">
                                        <div class="text-center mb-4">
                                            <div class="avatar avatar-xl bg-warning-lt rounded mb-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-shield-check" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M11.46 20.846a12 12 0 0 1 -7.96 -14.846a3 3 0 0 0 1.5 -2.9a3 3 0 0 0 6 .9a3 3 0 0 0 6 -.9a3 3 0 0 0 1.5 2.9a12 12 0 0 1 -2.51 6.5" />
                                                    <path d="M15 19l2 2l4 -4" />
                                                </svg>
                                            </div>
                                            <h3>{{ __('account.2fa.step-3-title') }}</h3>
                                            <p class="text-muted">{{ __('account.2fa.step-3-subtitle') }}</p>
                                        </div>
                                        
                                        <form id="setup2faForm">
                                            @csrf
                                            <input type="hidden" name="secret" value="{{ $secretKey }}">
                                            
                                            <div class="verification-container">
                                                <input type="text" class="verification-input form-control" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="0">
                                                <input type="text" class="verification-input form-control" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="1">
                                                <input type="text" class="verification-input form-control" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="2">
                                                <input type="text" class="verification-input form-control" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="3">
                                                <input type="text" class="verification-input form-control" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="4">
                                                <input type="text" class="verification-input form-control" maxlength="1" pattern="[0-9]" autocomplete="off" data-index="5">
                                            </div>
                                            
                                            <div class="alert alert-danger d-none" id="errorMessage">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <circle cx="12" cy="12" r="9" />
                                                    <line x1="12" y1="8" x2="12" y2="12" />
                                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                                </svg>
                                                <span id="errorText">{{ __('account.2fa.error-wrong-code') }}</span>
                                            </div>
                                            
                                            <div class="text-center">
                                                <button type="button" class="btn btn-outline-secondary me-2" onclick="prevStep(2)">
                                                    <i class="ti ti-arrow-left me-1"></i>
                                                    {{ __('account.2fa.button-back') }}
                                                </button>
                                                <button type="submit" class="btn btn-success" id="setupButton">
                                                    <div class="spinner-border spinner-border-sm me-2" role="status" id="loadingSpinner" style="display: none;">
                                                        <span class="visually-hidden">Loading...</span>
                                                    </div>
                                                    <i class="ti ti-check me-1" id="checkIcon"></i>
                                                    {{ __('account.2fa.button-complete') }}
                                                </button>
                                            </div>
                                        </form>
                                        
                                        <!-- Recovery Codes Info -->
                                        {{-- <div class="alert alert-warning mt-4"> --}}
                                            {{-- <h4 class="alert-title"> --}}
                                                {{-- </h4> --}}
                                                    {{-- <div class="text-secondary"> --}}
                                                        {{-- </div> --}}
                                                            {{-- </div> --}}
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class=" d-flex justify-content-center">
                                        <div class="nav-item dropdown d-flex me-1">
                                            <div class="dropdown">
                                                <a href="#" class="btn dropdown-toggle" data-bs-toggle="dropdown">
                                                    @if(\App\Models\User::currentUser()->options['lang'] == 'vi')
                                                        <span class="flag flag-country-vn language-flag me-1"></span>
                                                        Việt Nam
                                                    @else
                                                        <span class="flag flag-country-us language-flag me-1"></span>
                                                        English
                                                    @endif
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-arrow">
                                                    <a class="dropdown-item" href="{{ route('user.change-lang', 'vi') }}">
                                                        <span class="flag flag-country-vn language-flag me-1"></span>
                                                        Việt Nam
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('user.change-lang', 'en') }}">
                                                        <span class="flag flag-country-us language-flag me-1"></span>
                                                        English
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
            const form = document.getElementById('setup2faForm');
            const errorMessage = document.getElementById('errorMessage');
            const errorText = document.getElementById('errorText');
            const setupButton = document.getElementById('setupButton');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const checkIcon = document.getElementById('checkIcon');
            
            // Auto focus first input when step 3 is active
            function initInputs() {
                if (inputs[0]) {
                    inputs[0].focus();
                }
            }
            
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
                setupButton.disabled = code.length !== 6;
            }
            
            function getVerificationCode() {
                return Array.from(inputs).map(input => input.value).join('');
            }
            
            function showError(message) {
                errorText.textContent = message;
                errorMessage.classList.remove('d-none');
                
                // Shake animation
                inputs.forEach(input => {
                    input.style.animation = 'shake 0.5s';
                    input.addEventListener('animationend', () => {
                        input.style.animation = '';
                    });
                });
            }
            
            function hideError() {
                errorMessage.classList.add('d-none');
            }
            
            function setLoading(loading) {
                if (loading) {
                    loadingSpinner.style.display = 'inline-block';
                    checkIcon.style.display = 'none';
                    setupButton.disabled = true;
                } else {
                    loadingSpinner.style.display = 'none';
                    checkIcon.style.display = 'inline-block';
                    setupButton.disabled = false;
                }
            }
            
            // Form submission
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const code = getVerificationCode();
                if (code.length !== 6) {
                    showError('Vui lòng nhập đủ 6 chữ số');
                    return;
                }
                
                hideError();
                setLoading(true);
                
                try {
                    const formData = new FormData(form);
                    formData.append('code', code);
                    
                    const response = await fetch('{{ route("user.two-factor-auth.enable.post") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Success
                        setupButton.innerHTML = '<i class="ti ti-check me-1"></i> {{ __('account.2fa.title-success') }}';
                        setupButton.classList.remove('btn-success');
                        setupButton.classList.add('btn-success');
                        // Play notification sound
                        playNotificationSound();
                        showToast('{{ __('account.2fa.notification-success') }}', 1000);
                        
                        // Show success message and redirect
                        setTimeout(() => {
                            if (result.recoveryCodes) {
                                showRecoveryCodes(result.recoveryCodes);
                            } else {
                                window.location.href = result.redirect || '{{ route("user.dashboard") }}';
                            }
                        }, 1200);
                    } else {
                        throw new Error(result.message || '{{ __('account.2fa.error-wrong-code') }}');
                    }
                } catch (error) {
                    console.error('2FA setup error:', error);
                    showError(error.message || '{{ __('account.2fa.occurred-error') }}');
                    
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
            
            // Initialize inputs when step 3 becomes active
            const step3Observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.target.classList.contains('active')) {
                        setTimeout(initInputs, 100);
                    }
                });
            });
            
            const step3Content = document.getElementById('step3-content');
            if (step3Content) {
                step3Observer.observe(step3Content, { attributes: true, attributeFilter: ['class'] });
            }
        });
        
        // Step navigation
        function nextStep(stepNumber) {
            // Hide all steps
            document.querySelectorAll('.step').forEach(step => {
                step.classList.remove('active');
            });
            document.querySelectorAll('.step-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Mark previous steps as completed
            for (let i = 1; i < stepNumber; i++) {
                document.getElementById(`step${i}`).classList.add('completed');
            }
            
            // Show current step
            document.getElementById(`step${stepNumber}`).classList.add('active');
            document.getElementById(`step${stepNumber}-content`).classList.add('active');
            
            // Focus on verification inputs if step 3
            if (stepNumber === 3) {
                setTimeout(() => {
                    const firstInput = document.querySelector('.verification-input');
                    if (firstInput) firstInput.focus();
                }, 100);
            }
        }
        
        function prevStep(stepNumber) {
            nextStep(stepNumber);
            
            // Remove completed class from current step if going back
            document.getElementById(`step${stepNumber + 1}`).classList.remove('completed');
        }
        
        
        // Show recovery codes modal (optional)
        function showRecoveryCodes(codes) {
            // Implementation for showing recovery codes
            // You can create a modal or redirect to a recovery codes page
            console.log('Recovery codes:', codes);
        }

        function copySecret() {
            const secretKey = document.getElementById('secret-key').textContent;
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(secretKey).then(() => {
                    showToast('Đã copy secret key!');
                });
            } else {
                // Fallback
                const textArea = document.createElement('textarea');
                textArea.value = secretKey;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                showToast('Đã copy secret key!');
            }
        }
        function playNotificationSound() {
            try {
                const audio = new Audio('/assets/sounds/notification.wav');
                audio.volume = 0.5; // 50% volume
                audio.play().catch(e => console.log('Audio play failed:', e));
            } catch (e) {
                console.log('Audio not supported:', e);
            }
        }

        function showToast(message, duration = 2000) {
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
</script>
</body>
</html>