@extends('user.layout')
@section('title', __('shop.title-create-shop'))

@section('body')
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                
                {{-- Welcome Card --}}
                {{-- <div class="card mb-3"> --}}
                    {{-- <div class="card-body text-center py-5"> --}}
                        {{-- <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler text-primary mb-3"> --}}
                            {{-- <path stroke="none" d="M0 0h24v24H0z" fill="none"/> --}}
                            {{-- <path d="M3 21l18 0"/> --}}
                            {{-- <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/> --}}
                            {{-- <path d="M5 21l0 -10.15"/> --}}
                            {{-- <path d="M19 21l0 -10.15"/> --}}
                            {{-- <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/> --}}
                        {{-- </svg> --}}
                        {{-- <h2 class="mb-2">{{ __('shop.welcome-title') }}</h2> --}}
                        {{-- <p class="text-muted">{{ __('shop.welcome-description') }}</p> --}}
                    {{-- </div> --}}
                {{-- </div> --}}

                {{-- Terms & Conditions --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M14 3v4a1 1 0 0 0 1 1h4"/>
                                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/>
                                <path d="M9 9l1 0"/>
                                <path d="M9 13l6 0"/>
                                <path d="M9 17l6 0"/>
                            </svg>
                            {{ __('shop.terms-conditions') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="terms-content" style="max-height: 400px; overflow-y: auto; padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                            
                            <h4 class="mb-3">{{ __('shop.term-1-title') }}</h4>
                            <p class="text-muted">{{ __('shop.term-1-content') }}</p>

                            <h4 class="mb-3 mt-4">{{ __('shop.term-2-title') }}</h4>
                                <p class="text-muted">{{ __('shop.term-2-intro') }}</p>
                                <p class="text-muted mb-2"><strong>{{ __('shop.term-2-prohibited') }}</strong></p>
                                <ul class="text-muted">
                                    <li>{{ __('shop.term-2-item-1') }}</li>
                                    <li>{{ __('shop.term-2-item-2') }}</li>
                                    <li>{{ __('shop.term-2-item-3') }}</li>
                                    <li>{{ __('shop.term-2-item-4') }}</li>
                                    <li>{{ __('shop.term-2-item-5') }}</li>
                                    <li>{{ __('shop.term-2-item-6') }}</li>
                                </ul>
                                <div class="alert alert-danger" role="alert">
                                    <div class="d-flex">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon alert-icon">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 9v4"/>
                                                <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                                                <path d="M12 16h.01"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-muted">{{ __('shop.term-2-note') }}</div>
                                        </div>
                                    </div>
                                </div>

                            <h4 class="mb-3 mt-4">{{ __('shop.term-3-title') }}</h4>
                            <ul class="text-muted">
                                <li>{{ __('shop.term-3-item-1') }}</li>
                                <li>{{ __('shop.term-3-item-2') }}</li>
                                <li>
                                    {{ __('shop.term-3-item-3') }}
                                    <ul class="mt-2">
                                        <li>{{ __('shop.term-3-item-3-1') }}</li>
                                        <li>{{ __('shop.term-3-item-3-2') }}</li>
                                        <li>{{ __('shop.term-3-item-3-3') }}</li>
                                    </ul>
                                </li>
                                <li>{{ __('shop.term-3-item-4') }}</li>
                                <li>
                                    <strong>{{ __('shop.term-3-item-5') }}</strong><br>
                                    {{ __('shop.term-3-item-5-content') }}
                                </li>
                            </ul>

                            <h4 class="mb-3 mt-4">{{ __('shop.term-4-title') }}</h4>
                            <p class="text-muted">{{ __('shop.term-4-content') }}</p>

                            <h4 class="mb-3 mt-4">{{ __('shop.term-5-title') }}</h4>
                            <ul class="text-muted">
                                <li>{{ __('shop.term-5-item-1') }}</li>
                                <li>{{ __('shop.term-5-item-2') }}</li>
                                <li>{{ __('shop.term-5-item-3') }}</li>
                            </ul>

                            <h4 class="mb-3 mt-4">{{ __('shop.term-6-title') }}</h4>
                            <p class="text-muted">{{ __('shop.term-6-content') }}</p>

                            <div class="alert alert-info mt-4" role="alert">
                                <div class="d-flex">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon alert-icon">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 9v4"/>
                                            <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                                            <path d="M12 16h.01"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="alert-title">{{ __('shop.note-title') }}</h4>
                                        <div class="text-muted">{{ __('shop.note-content') }}</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Deposit Warning Alert --}}
                            <div class="alert alert-warning mt-3" role="alert">
                                <div class="d-flex">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon alert-icon">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 9v4"/>
                                            <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                                            <path d="M12 16h.01"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="alert-title">{{ __('shop.deposit-warning-title') }}</h4>
                                        <div class="text-muted">{{ __('shop.deposit-warning-content') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('user.create-shop.create') }}" method="GET" id="agreeForm" class="mt-4">
                            <div class="form-selectgroup">
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="agree_terms" class="form-selectgroup-input" id="agreeCheckbox" required>
                                    <div class="form-selectgroup-label d-flex align-items-center p-3">
                                        <div class="me-3">
                                            <span class="form-selectgroup-check"></span>
                                        </div>
                                        <div class="form-selectgroup-label-content d-flex align-items-center">
                                            <div>
                                                <div class="font-weight-medium">{{ __('shop.agree-checkbox') }}</div>
                                                <div class="text-muted">{{ __('shop.agree-description') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <div class="mt-4 d-flex justify-content-between align-items-center">
                                <a href="{{ route('user.dashboard') }}" class="btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l14 0"/>
                                        <path d="M5 12l6 6"/>
                                        <path d="M5 12l6 -6"/>
                                    </svg>
                                    {{ __('shop.button-back') }}
                                </a>
                                
                                <button type="submit" class="btn btn-primary" id="continueBtn" disabled>
                                    {{ __('shop.button-start-create') }}
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon ms-2">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l14 0"/>
                                        <path d="M13 18l6 -6"/>
                                        <path d="M13 6l6 6"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const agreeCheckbox = document.getElementById('agreeCheckbox');
    const continueBtn = document.getElementById('continueBtn');

    agreeCheckbox.addEventListener('change', function() {
        continueBtn.disabled = !this.checked;
    });
});
</script>
@endsection