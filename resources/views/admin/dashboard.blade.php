@extends('admin.layout')

@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    Tổng quan
                </div>
                <h2 class="page-title">
                    Dashboard
                </h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Today Stats -->
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Thống kê hôm nay</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-deck row-cards mb-4">
            <!-- Today Orders -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Đơn hàng hôm nay</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($today['orders']) }}</div>
                        <div class="d-flex mb-2">
                            <div>So với hôm qua</div>
                        </div>
                        <div class="progress progress-sm">
                            @php
                                $orderPercentage = $yesterday['orders'] > 0 
                                    ? (($today['orders'] - $yesterday['orders']) / $yesterday['orders']) * 100 
                                    : ($today['orders'] > 0 ? 100 : 0);
                            @endphp
                            <div class="progress-bar bg-primary" style="width: {{ min(abs($orderPercentage), 100) }}%" 
                                 role="progressbar" 
                                 aria-valuenow="{{ abs($orderPercentage) }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <span class="visually-hidden">{{ number_format($orderPercentage, 1) }}%</span>
                            </div>
                        </div>
                        <div class="text-muted mt-2">
                            @if($orderPercentage > 0)
                                <span class="text-success">+{{ number_format($orderPercentage, 1) }}%</span> tăng
                            @elseif($orderPercentage < 0)
                                <span class="text-danger">{{ number_format($orderPercentage, 1) }}%</span> giảm
                            @else
                                <span class="text-muted">0%</span> không đổi
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today Users -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Users mới hôm nay</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($today['users']) }}</div>
                        <div class="d-flex mb-2">
                            <div>So với hôm qua</div>
                        </div>
                        <div class="progress progress-sm">
                            @php
                                $userPercentage = $yesterday['users'] > 0 
                                    ? (($today['users'] - $yesterday['users']) / $yesterday['users']) * 100 
                                    : ($today['users'] > 0 ? 100 : 0);
                            @endphp
                            <div class="progress-bar bg-success" style="width: {{ min(abs($userPercentage), 100) }}%" 
                                 role="progressbar" 
                                 aria-valuenow="{{ abs($userPercentage) }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <span class="visually-hidden">{{ number_format($userPercentage, 1) }}%</span>
                            </div>
                        </div>
                        <div class="text-muted mt-2">
                            @if($userPercentage > 0)
                                <span class="text-success">+{{ number_format($userPercentage, 1) }}%</span> tăng
                            @elseif($userPercentage < 0)
                                <span class="text-danger">{{ number_format($userPercentage, 1) }}%</span> giảm
                            @else
                                <span class="text-muted">0%</span> không đổi
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today Deposit -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Nạp tiền hôm nay</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($today['deposit']) }}đ</div>
                        <div class="d-flex mb-2">
                            <div>So với hôm qua</div>
                        </div>
                        <div class="progress progress-sm">
                            @php
                                $depositPercentage = $yesterday['deposit'] > 0 
                                    ? (($today['deposit'] - $yesterday['deposit']) / $yesterday['deposit']) * 100 
                                    : ($today['deposit'] > 0 ? 100 : 0);
                            @endphp
                            <div class="progress-bar bg-info" style="width: {{ min(abs($depositPercentage), 100) }}%" 
                                 role="progressbar" 
                                 aria-valuenow="{{ abs($depositPercentage) }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <span class="visually-hidden">{{ number_format($depositPercentage, 1) }}%</span>
                            </div>
                        </div>
                        <div class="text-muted mt-2">
                            @if($depositPercentage > 0)
                                <span class="text-success">+{{ number_format($depositPercentage, 1) }}%</span> tăng
                            @elseif($depositPercentage < 0)
                                <span class="text-danger">{{ number_format($depositPercentage, 1) }}%</span> giảm
                            @else
                                <span class="text-muted">0%</span> không đổi
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today Withdraw -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Rút tiền hôm nay</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($today['withdraw']) }}đ</div>
                        <div class="d-flex mb-2">
                            <div>So với hôm qua</div>
                        </div>
                        <div class="progress progress-sm">
                            @php
                                $withdrawPercentage = $yesterday['withdraw'] > 0 
                                    ? (($today['withdraw'] - $yesterday['withdraw']) / $yesterday['withdraw']) * 100 
                                    : ($today['withdraw'] > 0 ? 100 : 0);
                            @endphp
                            <div class="progress-bar bg-warning" style="width: {{ min(abs($withdrawPercentage), 100) }}%" 
                                 role="progressbar" 
                                 aria-valuenow="{{ abs($withdrawPercentage) }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <span class="visually-hidden">{{ number_format($withdrawPercentage, 1) }}%</span>
                            </div>
                        </div>
                        <div class="text-muted mt-2">
                            @if($withdrawPercentage > 0)
                                <span class="text-danger">+{{ number_format($withdrawPercentage, 1) }}%</span> tăng
                            @elseif($withdrawPercentage < 0)
                                <span class="text-success">{{ number_format($withdrawPercentage, 1) }}%</span> giảm
                            @else
                                <span class="text-muted">0%</span> không đổi
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Month Stats -->
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Thống kê tháng này</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-deck row-cards">
            <!-- This Month Orders -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Đơn hàng tháng này</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($thisMonth['orders']) }}</div>
                        <div class="d-flex mb-2">
                            <div>So với tháng trước</div>
                        </div>
                        <div class="progress progress-sm">
                            @php
                                $monthOrderPercentage = $lastMonth['orders'] > 0 
                                    ? (($thisMonth['orders'] - $lastMonth['orders']) / $lastMonth['orders']) * 100 
                                    : ($thisMonth['orders'] > 0 ? 100 : 0);
                            @endphp
                            <div class="progress-bar bg-primary" style="width: {{ min(abs($monthOrderPercentage), 100) }}%" 
                                 role="progressbar" 
                                 aria-valuenow="{{ abs($monthOrderPercentage) }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <span class="visually-hidden">{{ number_format($monthOrderPercentage, 1) }}%</span>
                            </div>
                        </div>
                        <div class="text-muted mt-2">
                            @if($monthOrderPercentage > 0)
                                <span class="text-success">+{{ number_format($monthOrderPercentage, 1) }}%</span> tăng
                            @elseif($monthOrderPercentage < 0)
                                <span class="text-danger">{{ number_format($monthOrderPercentage, 1) }}%</span> giảm
                            @else
                                <span class="text-muted">0%</span> không đổi
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- This Month Users -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Users mới tháng này</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($thisMonth['users']) }}</div>
                        <div class="d-flex mb-2">
                            <div>So với tháng trước</div>
                        </div>
                        <div class="progress progress-sm">
                            @php
                                $monthUserPercentage = $lastMonth['users'] > 0 
                                    ? (($thisMonth['users'] - $lastMonth['users']) / $lastMonth['users']) * 100 
                                    : ($thisMonth['users'] > 0 ? 100 : 0);
                            @endphp
                            <div class="progress-bar bg-success" style="width: {{ min(abs($monthUserPercentage), 100) }}%" 
                                 role="progressbar" 
                                 aria-valuenow="{{ abs($monthUserPercentage) }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <span class="visually-hidden">{{ number_format($monthUserPercentage, 1) }}%</span>
                            </div>
                        </div>
                        <div class="text-muted mt-2">
                            @if($monthUserPercentage > 0)
                                <span class="text-success">+{{ number_format($monthUserPercentage, 1) }}%</span> tăng
                            @elseif($monthUserPercentage < 0)
                                <span class="text-danger">{{ number_format($monthUserPercentage, 1) }}%</span> giảm
                            @else
                                <span class="text-muted">0%</span> không đổi
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- This Month Deposit -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Nạp tiền tháng này</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($thisMonth['deposit']) }}đ</div>
                        <div class="d-flex mb-2">
                            <div>So với tháng trước</div>
                        </div>
                        <div class="progress progress-sm">
                            @php
                                $monthDepositPercentage = $lastMonth['deposit'] > 0 
                                    ? (($thisMonth['deposit'] - $lastMonth['deposit']) / $lastMonth['deposit']) * 100 
                                    : ($thisMonth['deposit'] > 0 ? 100 : 0);
                            @endphp
                            <div class="progress-bar bg-info" style="width: {{ min(abs($monthDepositPercentage), 100) }}%" 
                                 role="progressbar" 
                                 aria-valuenow="{{ abs($monthDepositPercentage) }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <span class="visually-hidden">{{ number_format($monthDepositPercentage, 1) }}%</span>
                            </div>
                        </div>
                        <div class="text-muted mt-2">
                            @if($monthDepositPercentage > 0)
                                <span class="text-success">+{{ number_format($monthDepositPercentage, 1) }}%</span> tăng
                            @elseif($monthDepositPercentage < 0)
                                <span class="text-danger">{{ number_format($monthDepositPercentage, 1) }}%</span> giảm
                            @else
                                <span class="text-muted">0%</span> không đổi
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- This Month Withdraw -->
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Rút tiền tháng này</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($thisMonth['withdraw']) }}đ</div>
                        <div class="d-flex mb-2">
                            <div>So với tháng trước</div>
                        </div>
                        <div class="progress progress-sm">
                            @php
                                $monthWithdrawPercentage = $lastMonth['withdraw'] > 0 
                                    ? (($thisMonth['withdraw'] - $lastMonth['withdraw']) / $lastMonth['withdraw']) * 100 
                                    : ($thisMonth['withdraw'] > 0 ? 100 : 0);
                            @endphp
                            <div class="progress-bar bg-warning" style="width: {{ min(abs($monthWithdrawPercentage), 100) }}%" 
                                 role="progressbar" 
                                 aria-valuenow="{{ abs($monthWithdrawPercentage) }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <span class="visually-hidden">{{ number_format($monthWithdrawPercentage, 1) }}%</span>
                            </div>
                        </div>
                        <div class="text-muted mt-2">
                            @if($monthWithdrawPercentage > 0)
                                <span class="text-danger">+{{ number_format($monthWithdrawPercentage, 1) }}%</span> tăng
                            @elseif($monthWithdrawPercentage < 0)
                                <span class="text-success">{{ number_format($monthWithdrawPercentage, 1) }}%</span> giảm
                            @else
                                <span class="text-muted">0%</span> không đổi
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection