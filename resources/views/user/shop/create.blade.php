@extends('user.layout')
@section('title', __('shop.title-create-shop'))

@section('body')
<div class="page-body">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                {{-- Flash Messages --}}
                @include('shared.flash-message')
                {{-- Create Shop Form --}}
                <form action="{{ route('user.create-shop.store') }}" method="POST" enctype="multipart/form-data" id="createShopForm">
                    @csrf

                    {{-- Shop Information Card --}}
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                    <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/>
                                    <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855"/>
                                </svg>
                                {{ __('shop.shop-information') }}
                            </h3>
                        </div>
                        <div class="card-body">
                            
                            {{-- Shop Name --}}
                            <div class="mb-3">
                                <label class="form-label required">{{ __('shop.shop-name') }}</label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       name="name" 
                                       value="{{ old('name') }}"
                                       placeholder="{{ __('shop.shop-name-placeholder') }}"
                                       required>
                                <small class="form-hint">{{ __('shop.shop-name-hint') }}</small>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label required">{{ __('shop.slug') }}</label>
                                <input type="text" 
                                       class="form-control @error('slug') is-invalid @enderror" 
                                       name="slug" 
                                       value="{{ old('slug') }}"
                                       placeholder="{{ __('shop.shop-slug-placeholder') }}"
                                       required>
                                <small class="form-hint">{{ __('shop.shop-slug-hint') }}</small>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Shop Description --}}
                            <div class="mb-3">
                                <label class="form-label">{{ __('shop.shop-description') }}</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          name="description" 
                                          rows="5"
                                          placeholder="{{ __('shop.shop-description-placeholder') }}">{{ old('description') }}</textarea>
                                <small class="form-hint">{{ __('shop.shop-description-hint') }}</small>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Shop Logo --}}
                            <div class="mb-3">
                                <label class="form-label">{{ __('shop.shop-logo') }}</label>
                                <input type="file" 
                                       class="form-control @error('logo') is-invalid @enderror" 
                                       name="logo"
                                       accept="image/*"
                                       id="logoInput">
                                <small class="form-hint">{{ __('shop.shop-logo-hint') }}</small>
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                
                                {{-- Logo Preview --}}
                                <div class="mt-3" id="logoPreview" style="display: none;">
                                    <img src="" alt="Logo Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Contact Information Card --}}
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                                </svg>
                                {{ __('shop.contact-information') }}
                            </h3>
                        </div>
                        <div class="card-body">
                            
                            <div id="contactContainer">
                                {{-- Contact Item Template (will be cloned by JS) --}}
                                <div class="contact-item mb-3 pb-3 border-bottom" data-index="0">
                                    <div class="row align-items-end">
                                        <div class="col-md-4">
                                            <label class="form-label">{{ __('shop.contact-type') }}</label>
                                            <select class="form-select" name="contact[0][type]">
                                                <option value="">{{ __('shop.select-contact-type') }}</option>
                                                <option value="facebook">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                                                    </svg>
                                                    Facebook
                                                </option>
                                                <option value="telegram">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.287 5.906c-.778.324-2.334.994-4.666 2.01-.378.15-.577.298-.595.442-.03.243.275.339.69.47l.175.055c.408.133.958.288 1.243.294.26.006.549-.1.868-.32 2.179-1.471 3.304-2.214 3.374-2.23.05-.012.12-.026.166.016.047.041.042.12.037.141-.03.129-1.227 1.241-1.846 1.817-.193.18-.33.307-.358.336a8.154 8.154 0 0 1-.188.186c-.38.366-.664.64.015 1.088.327.216.589.393.85.571.284.194.568.387.936.629.093.06.183.125.27.187.331.236.63.448.997.414.214-.02.435-.22.547-.82.265-1.417.786-4.486.906-5.751a1.426 1.426 0 0 0-.013-.315.337.337 0 0 0-.114-.217.526.526 0 0 0-.31-.093c-.3.005-.763.166-2.984 1.09z"/>
                                                    </svg>
                                                    Telegram
                                                </option>
                                                <option value="zalo">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 48 48">
                                                        <path fill="#2962ff" d="M15,36V6.827l-1.211-0.811C8.64,8.083,5,13.112,5,19v10c0,7.732,6.268,14,14,14h10	c4.722,0,8.883-2.348,11.417-5.931V36H15z"/>
                                                        <path fill="#eee" d="M29,5H19c-1.845,0-3.601,0.366-5.214,1.014C10.453,9.25,8,14.528,8,19	c0,6.771,0.936,10.735,3.712,14.607c0.216,0.301,0.357,0.653,0.376,1.022c0.043,0.835-0.129,2.365-1.634,3.742	c-0.162,0.148-0.059,0.419,0.16,0.428c0.942,0.041,2.843-0.014,4.797-0.877c0.557-0.246,1.191-0.203,1.729,0.083	C20.453,39.764,24.333,40,28,40c4.676,0,9.339-1.04,12.417-2.916C42.038,34.799,43,32.014,43,29V19C43,11.268,36.732,5,29,5z"/>
                                                        <path fill="#2962ff" d="M36.75,27C34.683,27,33,25.317,33,23.25s1.683-3.75,3.75-3.75s3.75,1.683,3.75,3.75	S38.817,27,36.75,27z M36.75,21c-1.24,0-2.25,1.01-2.25,2.25s1.01,2.25,2.25,2.25S39,24.49,39,23.25S37.99,21,36.75,21z"/>
                                                        <path fill="#2962ff" d="M31.5,27h-1c-0.276,0-0.5-0.224-0.5-0.5V18h1.5V27z"/>
                                                        <path fill="#2962ff" d="M27,19.75v0.519c-0.629-0.476-1.403-0.769-2.25-0.769c-2.067,0-3.75,1.683-3.75,3.75	S22.683,27,24.75,27c0.847,0,1.621-0.293,2.25-0.769V26.5c0,0.276,0.224,0.5,0.5,0.5h1v-7.25H27z M24.75,25.5	c-1.24,0-2.25-1.01-2.25-2.25S23.51,21,24.75,21S27,22.01,27,23.25S25.99,25.5,24.75,25.5z"/>
                                                        <path fill="#2962ff" d="M21.25,18h-8v1.5h5.321L13,26h0.026c-0.163,0.211-0.276,0.463-0.276,0.75V27h7.5	v-1.5h-4.321L21.5,19h-0.026c0.163-0.211,0.276-0.463,0.276-0.75V18z"/>
                                                    </svg>
                                                    Zalo
                                                </option>
                                                <option value="phone">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                                                    </svg>
                                                    {{ __('shop.phone') }}
                                                </option>
                                                <option value="email">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/>
                                                        <path d="M3 7l9 6l9 -6"/>
                                                    </svg>
                                                    Email
                                                </option>
                                                <option value="website">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M19.5 7a9 9 0 0 0 -7.5 -4a8.991 8.991 0 0 0 -7.484 4"/>
                                                        <path d="M11.5 3a16.989 16.989 0 0 0 -1.826 4"/>
                                                        <path d="M12.5 3a16.989 16.989 0 0 1 1.828 4"/>
                                                        <path d="M19.5 17a9 9 0 0 1 -7.5 4a8.991 8.991 0 0 1 -7.484 -4"/>
                                                        <path d="M11.5 21a16.989 16.989 0 0 1 -1.826 -4"/>
                                                        <path d="M12.5 21a16.989 16.989 0 0 0 1.828 -4"/>
                                                        <path d="M2 10l1 4l1.5 -4l1.5 4l1 -4"/>
                                                        <path d="M17 10l1 4l1.5 -4l1.5 4l1 -4"/>
                                                        <path d="M9.5 10l1 4l1.5 -4l1.5 4l1 -4"/>
                                                    </svg>
                                                    Website
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-7">
                                            <label class="form-label">{{ __('shop.contact-value') }}</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="contact[0][value]"
                                                   placeholder="{{ __('shop.contact-value-placeholder') }}">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-icon btn-danger remove-contact" style="display: none;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M18 6l-12 12"/>
                                                    <path d="M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-outline-primary" id="addContactBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 5l0 14"/>
                                    <path d="M5 12l14 0"/>
                                </svg>
                                {{ __('shop.add-contact') }}
                            </button>

                        </div>
                    </div>

                    {{-- Form Actions --}}
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('user.create-shop.index') }}" class="btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l14 0"/>
                                        <path d="M5 12l6 6"/>
                                        <path d="M5 12l6 -6"/>
                                    </svg>
                                    {{ __('shop.button-back') }}
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon me-2">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10"/>
                                    </svg>
                                    {{ __('shop.button-create-shop') }}
                                </button>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let contactIndex = 1;

    // Logo Preview
    const logoInput = document.getElementById('logoInput');
    const logoPreview = document.getElementById('logoPreview');

    logoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                logoPreview.querySelector('img').src = e.target.result;
                logoPreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });

    // Add Contact
    const addContactBtn = document.getElementById('addContactBtn');
    const contactContainer = document.getElementById('contactContainer');

    addContactBtn.addEventListener('click', function() {
        const firstContact = contactContainer.querySelector('.contact-item');
        const newContact = firstContact.cloneNode(true);
        
        // Update index
        newContact.setAttribute('data-index', contactIndex);
        
        // Update name attributes
        newContact.querySelectorAll('select, input').forEach(field => {
            const name = field.getAttribute('name');
            if (name) {
                field.setAttribute('name', name.replace('[0]', `[${contactIndex}]`));
                field.value = '';
            }
        });
        
        // Show remove button
        newContact.querySelector('.remove-contact').style.display = 'block';
        
        contactContainer.appendChild(newContact);
        contactIndex++;

        // Update remove buttons visibility
        updateRemoveButtons();
    });

    // Remove Contact
    contactContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-contact')) {
            e.target.closest('.contact-item').remove();
            updateRemoveButtons();
        }
    });

    // Update remove buttons visibility
    function updateRemoveButtons() {
        const contacts = contactContainer.querySelectorAll('.contact-item');
        contacts.forEach((contact, index) => {
            const removeBtn = contact.querySelector('.remove-contact');
            if (contacts.length > 1) {
                removeBtn.style.display = '';
            } else {
                removeBtn.style.display = 'none';
            }
        });
    }
});
</script>
@endsection