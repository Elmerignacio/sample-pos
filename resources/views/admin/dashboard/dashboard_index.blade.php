@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h2 text-primary fw-bold">Admin Dashboard</h1>
            <div class="alert alert-info d-flex align-items-center mb-0" role="alert">
                <i class="bi bi-calendar-event me-2"></i>
                <div>Today: Feb 25, 2026</div>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Cards -->
<div class="row g-4">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="card shadow-sm card-dashboard text-center">
            <div class="card-body">
                <i class="bi bi-bag-check-fill fs-1 mb-2 text-primary"></i>
                <h5 class="card-title">Requested Items</h5>
                <h2 class="fw-bold">75</h2>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="card shadow-sm card-dashboard text-center">
            <div class="card-body">
                <i class="bi bi-card-list fs-1 mb-2 text-success"></i>
                <h5 class="card-title">Categories</h5>
                <h2 class="fw-bold">12</h2>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="card shadow-sm card-dashboard text-center">
            <div class="card-body">
                <i class="bi bi-truck fs-1 mb-2 text-warning"></i>
                <h5 class="card-title">Suppliers</h5>
                <h2 class="fw-bold">8</h2>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="card shadow-sm card-dashboard text-center">
            <div class="card-body">
                <i class="bi bi-people fs-1 mb-2 text-danger"></i>
                <h5 class="card-title">Employees</h5>
                <h2 class="fw-bold">25</h2>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Card Styles */
.card-dashboard {
    border-radius: 12px;
    transition: transform 0.3s, box-shadow 0.3s;
    background: #ffffff;
    color: #333333;
}

.card-dashboard:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
    cursor: pointer;
}

.card-title {
    font-size: 1rem;
    margin-bottom: 0.5rem;
    color: #555555;
}

.card h2 {
    font-size: 2rem;
    margin: 0;
}

/* Icon Styling */
.card-dashboard i {
    transition: transform 0.3s;
}

.card-dashboard:hover i {
    transform: scale(1.2);
}

/* Responsive adjustments */
@media (max-width: 575px) {
    .card h2 {
        font-size: 1.8rem;
    }
}

</style>
@endsection 