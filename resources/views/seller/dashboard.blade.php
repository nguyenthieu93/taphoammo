@extends('seller.layout')
@section('title', 'Kênh bán hàng')
@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    Dashboard
                </h2>
            </div>
        </div>
    </div>
</div>
<div class="container-xl mt-4">
    <div class="row">
        <div class="col-12">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">
                        HÔM NAY THẾ NÀO ?
                    </div>
                </div>
            </div>
            <div class="row g-2 mt-1">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-green text-white avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-cart">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path d="M15 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path d="M17 17h-11v-14h-2" />
                                            <path d="M6 5l14 1l-1 7h-13" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium d-flex ">
                                        <div>
                                            ĐƠN HÀNG:
                                            {{ number_format($order_today) }}
                                        </div>
                                        <div class="ms-auto">
                                            <span
                                                class="text-{{ $percent_order > 0 ? 'green' : 'red' }} d-inline-flex align-items-center lh-1">
                                              {{ $percent_order }}%
                                                @if($percent_order > 0)
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1"
                                                         width="24" height="24"
                                                         viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                         fill="none"
                                                         stroke-linecap="round" stroke-linejoin="round"><path
                                                            stroke="none" d="M0 0h24v24H0z"
                                                            fill="none"></path><path
                                                            d="M3 17l6 -6l4 4l8 -8"></path><path
                                                            d="M14 7l7 0l0 7"></path></svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                         stroke-width="2" stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         class="icon icon-tabler icons-tabler-outline icon-tabler-trending-down"><path
                                                            stroke="none" d="M0 0h24v24H0z" fill="none"/><path
                                                            d="M3 7l6 6l4 -4l8 8"/><path
                                                            d="M21 10l0 7l-7 0"/></svg>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <div class="text-muted">
                                            (Hôm qua: {{ number_format($order_yesterday) }} )
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-purple text-white avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-database-dollar">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 6c0 1.657 3.582 3 8 3s8 -1.343 8 -3s-3.582 -3 -8 -3s-8 1.343 -8 3" />
                                            <path d="M4 6v6c0 1.657 3.582 3 8 3c.415 0 .822 -.012 1.22 -.035" /><path d="M20 10v-4" />
                                            <path d="M4 12v6c0 1.657 3.582 3 8 3c.352 0 .698 -.009 1.037 -.025" />
                                            <path d="M21 15h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5" />
                                            <path d="M19 21v1m0 -8v1" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium d-flex ">
                                        <div>
                                            Doanh Số:
                                            {{ number_format($total_amount_today) }} VNĐ
                                        </div>
                                        <div class="ms-auto">
                                            <span
                                                class="text-{{ $percent_sale > 0 ? 'green' : 'red' }} d-inline-flex align-items-center lh-1">
                                              {{ $percent_sale }}%
                                                @if($percent_sale > 0)
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1"
                                                         width="24" height="24"
                                                         viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                         fill="none"
                                                         stroke-linecap="round" stroke-linejoin="round"><path
                                                            stroke="none" d="M0 0h24v24H0z"
                                                            fill="none"></path><path
                                                            d="M3 17l6 -6l4 4l8 -8"></path><path
                                                            d="M14 7l7 0l0 7"></path></svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                         stroke-width="2" stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         class="icon icon-tabler icons-tabler-outline icon-tabler-trending-down"><path
                                                            stroke="none" d="M0 0h24v24H0z" fill="none"/><path
                                                            d="M3 7l6 6l4 -4l8 8"/><path
                                                            d="M21 10l0 7l-7 0"/></svg>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <div class="text-muted">(Hôm qua: {{ number_format($total_amount_yesterday) }} VNĐ)
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-vk text-white avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-cash-register">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M21 15h-2.5c-.398 0 -.779 .158 -1.061 .439c-.281 .281 -.439 .663 -.439 1.061c0 .398 .158 .779 .439 1.061c.281 .281 .663 .439 1.061 .439h1c.398 0 .779 .158 1.061 .439c.281 .281 .439 .663 .439 1.061c0 .398 -.158 .779 -.439 1.061c-.281 .281 -.663 .439 -1.061 .439h-2.5" />
                                            <path d="M19 21v1m0 -8v1" />
                                            <path d="M13 21h-7c-.53 0 -1.039 -.211 -1.414 -.586c-.375 -.375 -.586 -.884 -.586 -1.414v-10c0 -.53 .211 -1.039 .586 -1.414c.375 -.375 .884 -.586 1.414 -.586h2m12 3.12v-1.12c0 -.53 -.211 -1.039 -.586 -1.414c-.375 -.375 -.884 -.586 -1.414 -.586h-2" />
                                            <path d="M16 10v-6c0 -.53 -.211 -1.039 -.586 -1.414c-.375 -.375 -.884 -.586 -1.414 -.586h-4c-.53 0 -1.039 .211 -1.414 .586c-.375 .375 -.586 .884 -.586 1.414v6m8 0h-8m8 0h1m-9 0h-1" /><path d="M8 14v.01" /><path d="M8 17v.01" /><path d="M12 13.99v.01" />
                                            <path d="M12 17v.01" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium d-flex">
                                        <div>
                                            Chờ duyệt:
                                            {{ number_format($amount_holding) }} VNĐ
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <div class="text-muted">
                                           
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


<div class="container-xl mt-4">
    <div class="row">
        <div class="col-12">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">
                        ĐÁNH GIÁ MỚI NHẤT 
                    </div>
                </div>
            </div>
            <div class="row g-2 mt-1">

            </div>

        </div>
    </div>
</div>
<div class="container-xl mt-4">
    <div class="row">
        <div class="col-12">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">
                        Phiếu Khiếu Nại 
                    </div>
                </div>
            </div>
            <div class="row g-2 mt-1">

            </div>

        </div>
    </div>
</div>

<div class="container-xl mt-4">
    <div class="row">
        <div class="col-12">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">
                        GIAO DỊCH MỚI 
                    </div>
                </div>
            </div>
            <div class="row g-2 mt-1">

            </div>

        </div>
    </div>
</div>

@endsection