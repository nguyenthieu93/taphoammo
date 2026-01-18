@extends('user.layout')
@section('title', __('account.info-bank'))

@section('body')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        {{ __('account.info-bank') }}
                    </h2>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-cards">
                <div class="col-12">
                    @include('shared.flash-message')

                    <div class="card">
                        <div class="card-header">
                            {{ __('account.text-update-bank') }}
                        </div>
                        <form action="{{ route('user.bank.store') }}" method="post">
                            {{ csrf_field() }}
                            <div class="card-body">

                                <div class="mb-3">
                                    <label class="form-label required">{{ __('account.bank-name') }}</label>
                                    <div class="input-icon">
                                        <input type="text" value="{{ old('bank_name', $bank_name) }}"
                                               class="form-control"
                                               placeholder="{{ __('account.input-bank-name') }}" name="bank_name">
                                        <span class="input-icon-addon">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-building-bank"
                           width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                           stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none"/><path d="M3 21l18 0"/><path
                                  d="M3 10l18 0"/><path d="M5 6l7 -3l7 3"/><path d="M4 10l0 11"/><path d="M20 10l0 11"/><path
                                  d="M8 14l0 3"/><path d="M12 14l0 3"/><path d="M16 14l0 3"/></svg>
                    </span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label required">{{ __('account.placeholder-bank') }}</label>
                                    <div class="input-icon">
                                        <input type="text" value="{{ old('placeholder', $placeholder) }}"
                                               class="form-control"
                                               placeholder="{{ __('account.input-placeholder-bank') }}" name="placeholder">
                                        <span class="input-icon-addon">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-square-rounded"
                           width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                           stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none"/><path
                                  d="M12 13a3 3 0 1 0 0 -6a3 3 0 0 0 0 6z"/><path
                                  d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z"/><path
                                  d="M6 20.05v-.05a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v.05"/></svg>
                    </span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label required">{{ __('account.text-bank-number') }}</label>
                                    <div class="input-icon">
                                        <input type="text" value="{{ old('bank_number', $bank_number) }}"
                                               class="form-control"
                                               placeholder="{{ __('account.input-bank-number') }}" name="bank_number">
                                        <span class="input-icon-addon">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-credit-card"
                           width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                           stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none"/><path
                              d="M3 5m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z"/><path
                              d="M3 10l18 0"/><path d="M7 15l.01 0"/><path d="M11 15l2 0"/></svg>
                    </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="row align-items-center">
                                    <div class="col"></div>
                                    <div class="col-auto">
                                        <button type="submit" href="#" class="btn btn-primary">
                                            {{ __('general.button-update') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
