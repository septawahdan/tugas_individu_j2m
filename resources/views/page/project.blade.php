@extends('layouts.app')

@section('title', 'Produk Jok')

@section('content')
<div class="container mt-5 mb-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">
            Produk <span style="color: #dc3545;">J2M</span>
        </h2>

        <p class="text-secondary">
            Pilih desain custom jok motor sesuai gaya kamu.
        </p>
    </div>

    <div class="row">
        @forelse ($projects as $project)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    @if ($project->image)
                        <img
                            src="{{ asset('images/' . $project->image) }}"
                            class="card-img-top"
                            alt="{{ $project->title }}"
                            style="height: 230px; object-fit: cover;"
                        >
                    @else
                        <div class="d-flex align-items-center
                                    justify-content-center bg-light"
                             style="height: 230px;">
                            <span class="text-secondary">
                                Gambar belum tersedia
                            </span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">

                        <span class="badge mb-2 align-self-start"
                              style="background-color: #dc3545;">
                            {{ $project->status }}
                        </span>

                        <h5 class="card-title fw-bold">
                            {{ $project->title }}
                        </h5>

                        <p class="card-text text-secondary">
                            {{ $project->description }}
                        </p>

                        <p class="small">
                            <strong>Bahan/Desain:</strong>
                            {{ $project->teknologi }}
                        </p>

                        <a href="{{ route('project.show', $project->id) }}"
                           class="btn btn-dark mt-auto">
                            Lihat Detail
                        </a>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>Belum ada produk jok yang ditampilkan.</p>
            </div>
        @endforelse
    </div>

    {{ $projects->links('pagination::bootstrap-5') }}

</div>

@endsection