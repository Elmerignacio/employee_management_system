@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<!-- {{-- Low Stock Alert --}}
@if(isset($lowStockCount) && $lowStockCount > 0)
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>Low Stock Alert!</strong> You have {{ $lowStockCount }} item(s) with stock quantity of 10 or below that need restocking.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif -->

{{-- Welcome Banner --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1">Welcome back, {{ Auth::user()->name }} 👋</h4>
        <p class="text-muted mb-0 small">Here's what's happening in your organization today.</p>
    </div>
    <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i>{{ now()->format('F d, Y') }}</span>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Employees</div>
                    <div class="fs-4 fw-bold">{{ $totalEmployees ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Departments</div>
                    <div class="fs-4 fw-bold">{{ $totalDepartments ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-award-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Designation</div>
                    <div class="fs-4 fw-bold">{{ $totalDesignations ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Employees --}}
<div class="row g-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3">
                <h6 class="mb-0 fw-semibold">Recent Employees</h6>
                <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Name</th>
                                <th>Department</th>
                                <th>Position</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentEmployees ?? [] as $employee)
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:.75rem;">
                                            {{ strtoupper(substr($employee->first_name ?? 'E', 0, 1)) }}
                                        </div>
                                        <span class="fw-medium small">{{ trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '')) ?: 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="small text-muted">{{ $employee->department->department ?? 'N/A' }}</td>
                                <td class="small text-muted">{{ $employee->designation->designation ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-success-subtle text-success rounded-pill">Active</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4 small">No employees found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
