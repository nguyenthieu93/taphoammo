@php
    $cryptomus = new \App\Helpers\CryptoMusHelper();
    $currencies =$cryptomus->getServices();
    $now = new \Carbon\Carbon();
    $current_hour = $now->hour;
@endphp

<footer class="footer footer-transparent d-print-none">
    <div class="container-xl">
        <div class="row text-center align-items-center flex-row-reverse">
            <div class="col-lg-auto ms-lg-auto">
                <ul class="list-inline list-inline-dots mb-0">
                    <li class="list-inline-item"><a href="{{ route('user.privacy') }}" class="link-secondary">{{ __('dashboard.privacy_policy') }}</a></li> 
                    <li class="list-inline-item"><a href="{{ route('user.term') }}" class="link-secondary">{{ __('dashboard.terms_of_service') }}</a></li>
                    <li class="list-inline-item"><a href="{{ route('user.contact') }}" class="link-secondary">{{ __('dashboard.contact') }}</a></li> 
                </ul>
            </div>
            <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                <ul class="list-inline list-inline-dots mb-0">
                    <li class="list-inline-item">
                        &copy; 2024
                        <a href="/" class="link-secondary">TAPHOAMMO</a>
                    </li>
                    {{-- <li class="list-inline-item"></li> --}}
                </ul>
            </div>
        </div>
    </div>
</footer>
<input type="hidden" id="current-hour" value="{{ $current_hour }}">
@if(auth()->check())
<div class="modal modal-blur  fade" id="modal-deposit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-success"></div>
            <div class="modal-header">
                <h5 class="modal-title">{{ __('footer.select-payment-method') }}</h5>
            </div>
            <div class="modal-body text-center py-4">
                <label class="form-selectgroup-item flex-fill">
                    <input type="radio" name="payment-gateway" value="qr" class="form-selectgroup-input" checked/>
                    <div class="form-selectgroup-label d-flex align-items-center p-3">
                        <div class="me-3">
                            <span class="form-selectgroup-check"></span>
                        </div>
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round"
                                 class="icon icon-tabler icons-tabler-outline icon-tabler-qrcode">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"/>
                                <path d="M7 17l0 .01"/>
                                <path d="M14 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"/>
                                <path d="M7 7l0 .01"/>
                                <path d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"/>
                                <path d="M17 7l0 .01"/>
                                <path d="M14 14l3 0"/>
                                <path d="M20 14l0 .01"/>
                                <path d="M14 14l0 3"/>
                                <path d="M14 20l3 0"/>
                                <path d="M17 17l3 0"/>
                                <path d="M20 17l0 3"/>
                            </svg>
                            <strong>{{ __('footer.payment-qr') }}</strong>
                        </div>
                    </div>
                </label>
                <label class="form-selectgroup-item flex-fill mt-3">
                    <input type="radio" name="payment-gateway" value="crypto" class="form-selectgroup-input"/>
                    <div class="form-selectgroup-label d-flex align-items-center p-3">
                        <div class="me-3">
                            <span class="form-selectgroup-check"></span>
                        </div>
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round"
                                 class="icon icon-tabler icons-tabler-outline icon-tabler-coin-bitcoin">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                <path d="M9 8h4.09c1.055 0 1.91 .895 1.91 2s-.855 2 -1.91 2c1.055 0 1.91 .895 1.91 2s-.855 2 -1.91 2h-4.09"/>
                                <path d="M10 12h4"/>
                                <path d="M10 7v10v-9"/>
                                <path d="M13 7v1"/>
                                <path d="M13 16v1"/>
                            </svg>
                            <strong>{{ __('footer.payment-crypto') }}</strong>
                        </div>
                    </div>
                </label>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn me-2" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="btn-confirm-payment-gateway" data-bs-dismiss="modal">
                    {{ __('footer.button-deposit') }}
                </button>
            </div>
        </div>
    </div>
</div>
@endif
<div class="modal modal-blur  fade" id="modal-deposit-qr-bankmate" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-success"></div>
            <div class="modal-body text-center py-4">
                <ul class="steps steps-green steps-counter my-4">
                    <li class="step-item active" id="step1_bank">{{ __('footer.tab-amount-deposit') }}</li>
                    <li class="step-item " id="step2_bank">{{ __('footer.tab-checkout') }}</li>
                    <li class="step-item " id="step3_bank">{{ __('footer.table-result') }}</li>
                </ul>

                <div class="row" id="content_step1_bank">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label text-left"><b>{{ __('footer.minimum-amount-deposit') }}</b></label>
                            <input type="text" class="form-control" id="amount_deposit"
                                   placeholder="{{ __('footer.input-amount-deposit') }}" value="50,000">
                        </div>
                        <div class="mb-3 text-left">
                            <button href="#" class="btn btn-primary" id="next_step_deposit">
                                {{ __('footer.button-deposit') }}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal__container d-none" role="dialog" aria-modal="true" aria-labelledby="modal-1-title"
                     id="content_step2_bank">
                    <main class="modal__content" id="modal-1-content">
                        <div class="modal-qr-auto-banking-content">
                            <div class="modal-qr-left">
                                <div class="desc">{!!  __('footer.deposit-qr-text-step-1')  !!}</div>
                                {{-- <div class="sub-desc">{{ __('footer.text-open-app-bank') }}</div> --}}
                                <img decoding="async" id="img-qr" class="img-qr"
                                     src="https://img.vietqr.io/image/BIDV-96247ADDLIKE-compact.jpg?accountName=NGUYỄN VĂN THIỆU&amp;amount=amount_deposit&amp;addInfo={{ \App\Models\User::currentUser()->deposit_code }}"
                                     alt="">
                                <a href="" target="_blank" id="download-qr"
                                   class="download-qr">{{ __('footer.download-qr') }}</a>
                            </div>
                            <div class="modal-qr-right">
                                <div class="desc">{!! __('footer.deposit-qr-text-step-2')  !!}</div>
                                <div class="bank-detail">
                                    <div>{{ __('footer.bank-name') }} <b style="margin-left: 4px"
                                                                         id="bank-mate-bank-name">BIDV</b>
                                    </div>
                                    <div>{{ __('footer.placeholder') }} <b style="margin-left: 4px"
                                                                           id="bank-mate-holder-name">NGUYỄN VĂN THIỆU</b>
                                        <span><a href="#" class="copy-text"
                                                 data-value="NGUYỄN VĂN THIỆU">{{ __('footer.text-copy') }}</a></span></div>
                                    <div>{{ __('footer.bank-number') }} <b style="margin-left: 4px"
                                                                           id="bank-mate-account-number">96247ADDLIKE</b>
                                        <span><a href="#" class="copy-text"
                                                 data-value="96247ADDLIKE">{{ __('footer.text-copy') }}</a></span></div>
                                    <div>{{ __('footer.amount-deposit') }} <b style="margin-left: 4px"
                                                                              id="bank-mate-amount"><span
                                                    class="woocommerce-Price-amount amount"><b><span
                                                            id="step2_amount_deposit_formatted"></span></b></span></b>
                                        <span><a href="#" class="copy-text" data-value=""
                                                 id="step2_amount_deposit">{{ __('footer.text-copy') }}</a></span></div>
                                    <div>{{ __('footer.transfer-content') }} <b style="margin-left: 4px"
                                                                                id="bank-mate-content">{{ \App\Models\User::currentUser()->deposit_code }}</b>
                                        <span><a href="#" class="copy-text"
                                                 data-value="{{ \App\Models\User::currentUser()->deposit_code }}">{{ __('footer.text-copy') }}</a></span>
                                    </div>
                                </div>
                                <div
                                        class="note">{!! __('footer.deposit-qr-note', ['user_deposit_code' => \App\Models\User::currentUser()->deposit_code])  !!}
                                </div>
                            </div>
                        </div>
                    </main>
                    <h3 class="text-warning mt-3 d-none" id="note-deposit-qr">
                        Ngân hàng bảo trì hệ thống từ 00:00 - 02:00 hàng ngày, các lệnh nạp tiền trong thời gian này bị chậm hơn bình thường. Mong quý khách thông cảm.
                    </h3>
                    <footer class="modal__footer mt-3">

                        <h3 class="text-azure">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="icon icon-tabler icon-tabler-loader-3 icon-rotate" width="24" height="24"
                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 12a9 9 0 0 0 9 9a9 9 0 0 0 9 -9a9 9 0 0 0 -9 -9"/>
                                <path d="M17 12a5 5 0 1 0 -5 5"/>
                            </svg>
                            {{ __('footer.deposit-qr-step-3-note') }}
                        </h3>
                    </footer>
                </div>

                <div class="d-none" id="content_step3_bank">
                    <div class="modal-body text-center py-4">
                        <!-- Download SVG icon from http://tabler-icons.io/i/circle-check -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-green icon-lg" width="24"
                             height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
                            <path d="M9 12l2 2l4 -4"></path>
                        </svg>
                        <h3>{{ __('footer.deposit-success') }}</h3>
                        <div class="text-muted">{{ __('footer.deposit-qr-step-3-success-note') }}</div>
                    </div>
                    <div class="modal-footer">
                        <div class="w-100">
                            <div class="row">
                                <div class="col"><a href="/" class="btn w-100" data-bs-dismiss="modal">
                                        {{ __('general.button-back-home') }}
                                    </a></div>
                                <div class="col"><a href="/wallet" class="btn btn-success w-100"
                                                    data-bs-dismiss="modal">
                                        {{ __('general.button-go-wallet') }}
                                    </a></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="bankmate-info text-center" style="background: #6eac98;color: #fff;padding: 4px;">
                {!!  __('footer.payment-gateway-bankmate')  !!}
            </div>
        </div>
    </div>
</div>


<div class="modal modal-blur  fade" id="modal-deposit-crypto" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-success"></div>
            <div class="modal-body text-center py-4" style="padding-bottom: 0px !important;">
                <ul class="steps steps-green steps-counter my-4">
                    <li class="step-item active" id="step1_crypto">{{ __('footer.select-currency-network') }}</li>
                    <li class="step-item " id="step2_crypto">{{ __('footer.tab-checkout') }}</li>
                    <li class="step-item " id="step3_crypto">{{ __('footer.table-result') }}</li>
                </ul>

                <div class="row text-left" id="content_step1_crypto">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">{{ __('footer.select-currency') }}</label>
                            <div class="form-selectgroup">
                                @foreach($currencies as $currency_name => $networks)
                                    <label class="form-selectgroup-item ">
                                        <input type="radio" name="currency" value="{{ $currency_name }}" class="form-selectgroup-input" data-networks="{{ json_encode($networks) }}" {{ $loop->first ? 'checked' : '' }}/>
                                        <span class="form-selectgroup-label">
                                            <img src="{{ asset('assets/img/icon/' . $currency_name . '.png') }}" width="20px" height="20px" alt="{{ $currency_name }}" class="img-qr">
                                            {{ $currency_name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('footer.select-network') }}</label>
                            <div class="form-selectgroup" id="list-networks">
                            </div>
                        </div>

                        <div class="mb-3 text-left">
                            <button href="#" class="btn btn-primary" id="next_step_deposit_crypto" >
                                {{ __('footer.button-deposit') }}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal__container d-none" role="dialog" aria-modal="true" aria-labelledby="modal-1-title"
                     id="content_step2_crypto">
                    <img id="img-qr-wallet" class="img-qr"
                         src=""
                         alt="">
                    <div class="text-left">{{ __('footer.currency-crypto') }} <b style="margin-left: 4px"
                                 class="currency-name"></b>
                    </div>
                    <div class="text-left">{{ __('footer.network-crypto') }}: <b style="margin-left: 4px"
                                 class="network-name"></b>
                    </div>
                    <div class="text-left">{{ __('footer.address-wallet') }}: <b style="margin-left: 4px"
                                       class="wallet-address"></b>
                        <span><a href="#" class="copy-text" id="wallet-address-cp"
                                 data-value="">{{ __('footer.text-copy') }}</a></span></div>
                    <h3 class="text-left text-warning mt-2">
                        {{ __('footer.note-crypto') }}
                    </h3>
                    <footer class="modal__footer mt-3">
                        <h3 class="text-azure">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="icon icon-tabler icon-tabler-loader-3 icon-rotate" width="24" height="24"
                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 12a9 9 0 0 0 9 9a9 9 0 0 0 9 -9a9 9 0 0 0 -9 -9"/>
                                <path d="M17 12a5 5 0 1 0 -5 5"/>
                            </svg>
                            {{ __('footer.deposit-qr-step-3-note') }}
                        </h3>
                    </footer>
                </div>

                <div class="d-none" id="content_step3_crypto">
                    <div class="modal-body text-center py-4" >
                        <!-- Download SVG icon from http://tabler-icons.io/i/circle-check -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-green icon-lg" width="24"
                             height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
                            <path d="M9 12l2 2l4 -4"></path>
                        </svg>
                        <h3>{{ __('footer.deposit-success') }}</h3>
                        <div class="text-muted">{{ __('footer.deposit-qr-step-3-success-note') }}</div>
                    </div>
                    <div class="modal-footer">
                        <div class="w-100">
                            <div class="row">
                                <div class="col"><a href="/" class="btn w-100" data-bs-dismiss="modal">
                                        {{ __('general.button-back-home') }}
                                    </a></div>
                                <div class="col"><a href="/wallet" class="btn btn-success w-100"
                                                    data-bs-dismiss="modal">
                                        {{ __('general.button-go-wallet') }}
                                    </a></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="bankmate-info text-center" style="
                background: #6eac98;
                color: #fff;
                padding: 4px;
            ">
                {!!  __('footer.payment-gateway-bankmate')  !!}
            </div>
        </div>
    </div>
</div>
@if(auth()->check() && auth()->user()->shop)
<div class="modal modal-blur fade" id="modal-withdraw" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-success"></div>
            <div class="modal-body text-center py-4">
                {{ csrf_field() }}
                <ul class="steps steps-green steps-counter my-4">
                    <li class="step-item active" id="step1_withdraw">Xác thực PIN</li>
                    <li class="step-item" id="step2_withdraw">{{ __('footer.amount-withdraw') }}</li>
                    <li class="step-item" id="step3_withdraw">{{ __('footer.table-result') }}</li>
                </ul>
                
                {{-- Step 1: Nhập PIN --}}
                <div class="row" id="content_step1_withdraw">
                    <div class="col-12">
                        <div class="mb-3">
                            <div class="row g-2">
                                <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin[0]" data-code-input maxlength="1" pattern="[0-9]"></div>
                                <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin[1]" data-code-input maxlength="1" pattern="[0-9]"></div>
                                <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin[2]" data-code-input maxlength="1" pattern="[0-9]"></div>
                                <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin[3]" data-code-input maxlength="1" pattern="[0-9]"></div>
                                <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin[4]" data-code-input maxlength="1" pattern="[0-9]"></div>
                                <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin[5]" data-code-input maxlength="1" pattern="[0-9]"></div>
                            </div>
                            <small class="form-hint mt-2">Nhập mã PIN 6 số để xác thực</small>
                        </div>
                        
                        <div class="alert alert-danger text-start p-2">
                            <strong>Chưa có mã PIN?</strong> 
                            <a href="{{ route('user.seller.create-pin') }}" class="alert-link text-primary">Bấm vào đây để thiết lập</a>
                        </div>
                        
                        <input type="hidden" id="pin_withdraw_value">
                        
                        <div class="mb-3 text-start">
                            <button class="btn btn-primary" id="verify_pin_withdraw">
                                Xác thực
                            </button>
                        </div>
                    </div>
                </div>
                
                {{-- Step 2: Nhập số tiền --}}
                <div class="d-none" id="content_step2_withdraw">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label text-left">{!! __('footer.withdraw-step-1-note', ['format_config_0' => number_format(50000, 0, '.', ',')])  !!}</label>
                            <input type="text" class="form-control" id="amount_withdraw"
                                   placeholder="{{ __('footer.input-amount-withdraw') }}" value="100,000">
                        </div>
                        <div class="mb-3 text-left">
                            <button class="btn btn-primary" id="next_step_withdraw">
                                {{ __('general.button-withdraw') }}
                            </button>
                        </div>
                    </div>
                </div>
                
                {{-- Step 3: Kết quả --}}
                <div class="d-none" id="content_step3_withdraw">
                    <div class="modal-body text-center py-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-green icon-lg" width="24"
                             height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
                            <path d="M9 12l2 2l4 -4"></path>
                        </svg>
                        <h3>{{ __('footer.h3-withdraw') }}</h3>
                        <div class="text-muted">{{ __('footer.withdraw-result') }}</div>
                    </div>
                    <div class="modal-footer">
                        <div class="w-100">
                            <div class="row">
                                <div class="col"><a href="/" class="btn w-100" data-bs-dismiss="modal">
                                        {{ __('general.button-back-home') }}
                                    </a></div>
                                <div class="col"><a href="{{ route('user.seller.wallet') }}"
                                                    class="btn btn-success w-100" data-bs-dismiss="modal">
                                        {{ __('general.button-go-wallet') }}
                                    </a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif