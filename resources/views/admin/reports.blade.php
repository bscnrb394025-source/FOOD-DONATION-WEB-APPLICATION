@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h2 class="fw-bold mb-1">FoodShare Reports & Analytics</h2>
            <p class="text-muted mb-0">
                Monitor donations, users and food redistribution activities.
            </p>
        </div>

        <div class="d-flex gap-2 mt-3 mt-md-0">
            <a href="{{ route('admin.reports.csv') }}"
               class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i>
                Download Excel / CSV
            </a>

            <a href="{{ route('admin.reports.pdf') }}"
               class="btn btn-danger"
               target="_blank">
                <i class="bi bi-file-earmark-pdf"></i>
                Download PDF
            </a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Users</p>
                        <h3 class="fw-bold">{{ $stats['users'] }}</h3>
                    </div>
                    <i class="bi bi-people-fill fs-1 text-primary"></i>
                </div>
                <small class="text-muted">Registered platform users</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Donations</p>
                        <h3 class="fw-bold">{{ $stats['donations'] }}</h3>
                    </div>
                    <i class="bi bi-box-seam-fill fs-1 text-success"></i>
                </div>
                <small class="text-muted">All recorded donations</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pending Donations</p>
                        <h3 class="fw-bold">{{ $stats['pending'] }}</h3>
                    </div>
                    <i class="bi bi-clock-history fs-1 text-warning"></i>
                </div>
                <small class="text-muted">Awaiting completion</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Completed Donations</p>
                        <h3 class="fw-bold">{{ $stats['completed'] }}</h3>
                    </div>
                    <i class="bi bi-check-circle-fill fs-1 text-success"></i>
                </div>
                <small class="text-muted">Successfully completed</small>
            </div>
        </div>

    </div>

    <!-- Reports Tables -->
    <div class="row g-4">

        <!-- Donations by Status -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-bar-chart-fill text-success"></i>
                        Donations by Status
                    </h5>
                </div>

                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Donation Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($byStatus as $status => $total)
                                <tr>
                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </td>
                                    <td class="text-end fw-bold">
                                        {{ $total }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">
                                        No donation records available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Donations by Food Type -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-egg-fried text-success"></i>
                        Donations by Food Type
                    </h5>
                </div>

                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Food Category</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($byFood as $row)
                                <tr>
                                    <td>{{ $row->food_type }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $row->total }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">
                                        No food records available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Report Information -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold">Report Information</h5>

            <p class="text-muted mb-2">
                These reports provide administrators with an overview of
                FoodShare platform activities, donation progress and food categories.
            </p>

            <p class="text-muted mb-0">
                Reports can be exported and saved for future reference,
                monitoring and decision-making.
            </p>
        </div>
    </div>

    <div class="text-center mt-4 text-muted">
        <small>
            FoodShare Administration |
            Generated {{ now()->format('d M Y, H:i') }}
        </small>
    </div>

</div>

@endsection
