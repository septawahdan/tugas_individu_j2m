@extends('layouts.app')

@section('title', 'Detail Produk Jok')

@section('content')
<div class="container mt-5 mb-5">

    <a href="{{ route('project.index') }}"
       class="btn btn-dark mb-4">
        &larr; Kembali ke Produk
    </a>

    <div class="card shadow-sm">
        <div class="row g-0">

            <div class="col-md-5">
                @if ($project->image)
                    <img
                        src="{{ asset('images/' . $project->image) }}"
                        class="img-fluid rounded-start w-100"
                        alt="{{ $project->title }}"
                        style="height: 100%; min-height: 300px;
                               object-fit: cover;"
                    >
                @else
                    <div class="d-flex align-items-center
                                justify-content-center bg-light"
                         style="min-height: 300px;">
                        <span class="text-secondary">
                            Gambar belum tersedia
                        </span>
                    </div>
                @endif
            </div>

            <div class="col-md-7">
                <div class="card-body p-4">

                    <span class="badge mb-3"
                          style="background-color: #dc3545;">
                        {{ $project->status }}
                    </span>

                    <h2 class="fw-bold">
                        {{ $project->title }}
                    </h2>

                    <hr>

                    <h5 class="fw-bold">Deskripsi Produk</h5>

                    <p class="text-secondary">
                        {{ $project->description }}
                    </p>

                    <h5 class="fw-bold">Bahan dan Desain</h5>

                    <p class="text-secondary">
                        {{ $project->teknologi }}
                    </p>

                    <a href="{{ route('project.index') }}"
                       class="btn btn-danger mt-3">
                        Lihat Produk Lainnya
                    </a>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection