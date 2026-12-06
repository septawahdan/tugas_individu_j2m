@extends('admin.template')

@section('title', 'Dashboard')

@section('content')

<div class="row g-4">

    <div class="col-md-6">
        <div class="card shadow-sm border-0 border-start border-danger border-4">
            <div class="card-body">
                <h5 class="text-muted">Total Project</h5>
                <h2 class="fw-bold">Kelola Project</h2>
                <a href="{{ route('admin.projects.index') }}"
                   class="btn btn-danger mt-2">
                    Lihat Project
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 border-start border-dark border-4">
            <div class="card-body">
                <h5 class="text-muted">Manajemen User</h5>
                <h2 class="fw-bold">Kelola Users</h2>
                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-dark mt-2">
                    Lihat Users
                </a>
            </div>
        </div>
    </div>

</div>

<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">
        <h4 class="fw-bold">Selamat Datang di J2M Admin</h4>
        <p class="text-muted mb-0">
            Halaman dashboard untuk mengelola data project dan pengguna
            pada website J2M Custom Jok Motor.
        </p>
    </div>
</div>

@endsection