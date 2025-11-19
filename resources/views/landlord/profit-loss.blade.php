@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <h3 class="mb-4 text-primary fw-bold">Profit & Loss Summary</h3>

    <div class="row g-4">
        <!-- Total Invoices -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-file-invoice-dollar fa-2x text-primary"></i>
                    </div>
                    <div>
                        <p class="mb-1 text-muted">Total Invoices</p>
                        <h5 class="fw-bold text-dark">{{ number_format($income,2) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Paid -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-left-success">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-dollar-sign fa-2x text-success"></i>
                    </div>
                    <div>
                        <p class="mb-1 text-muted">Total Paid</p>
                        <h5 class="fw-bold text-dark">{{ number_format($paid,2) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Expenses -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-left-warning">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-money-bill-wave fa-2x text-warning"></i>
                    </div>
                    <div>
                        <p class="mb-1 text-muted">Total Expenses</p>
                        <h5 class="fw-bold text-dark">{{ number_format($expenses,2) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profit -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-left-danger">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-chart-line fa-2x text-danger"></i>
                    </div>
                    <div>
                        <p class="mb-1 text-muted">Profit</p>
                        <h5 class="fw-bold text-dark">{{ number_format($profit,2) }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
