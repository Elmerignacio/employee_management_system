<div class="sidebar d-flex flex-column justify-content-between">
    <div class="brand"><i class="bi bi-people-fill me-2"></i>EMS</div>
    <nav class="nav flex-column mt-2">

        {{-- Dashboard --}}
        <a href="{{ url('/admin/dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        {{-- Organization --}}
        <div class="nav-section-label px-3 mt-3 mb-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.35);">
            Organization
        </div>
        <a href="{{ route('admin.departments') }}" class="nav-link {{ request()->is('admin/departments*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3-fill me-2"></i> Department
        </a>
        <a href="{{ route('admin.designations') }}" class="nav-link {{ request()->is('admin/designations*') ? 'active' : '' }}">
            <i class="bi bi-award-fill me-2"></i> Designation
        </a>

        {{-- Employee --}}
        <div class="nav-section-label px-3 mt-3 mb-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.35);">
            Employee
        </div>
        <a href="{{ route('admin.employees') }}" class="nav-link {{ request()->is('admin/employees*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill me-2"></i> Employee
        </a>

    </nav>

    <div class="mt-auto p-3" style="border-top:1px solid rgba(255,255,255,.08);">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm w-100 d-flex align-items-center gap-2"
                style="background:rgba(248,81,73,.15);border:1px solid rgba(248,81,73,.3);color:#ff7b72;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>
