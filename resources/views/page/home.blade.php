@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="container mt-5 mb-5">
    <div class="row align-items-center">    <div class="col-md-7">
        <h1 class="fw-bold">
            Selamat Datang di
            <span style="color: #dc3545;">
                J2M Custom Jok Motor
            </span>
        </h1>

        <p class="text-secondary mt-3">
            Wujudkan tampilan jok motor sesuai gaya kamu.
            Kami menyediakan jasa custom jok motor dengan
            desain menarik, bahan berkualitas, dan pengerjaan rapi.
        </p>

        <a href="{{ url('/project') }}"
           class="btn btn-danger mt-2">
            Lihat Produk Jok
        </a>

        <a href="{{ url('/about') }}"
           class="btn btn-dark mt-2">
            Tentang Kami
        </a>

        {{-- Instagram J2M --}}
        <div class="mt-4">
            <a href="https://www.instagram.com/j2m_tangsel/"
               target="_blank"
               rel="noopener noreferrer"
               class="btn mt-2"
               style="background-color: #151515;
                      color: white;
                      border: 1px solid #dc3545;">

                <i class="bi bi-instagram me-2"
                   style="color: #dc3545;"></i>

                Instagram J2M
            </a>

            <p class="text-secondary small mt-2">
                Ikuti Instagram kami untuk melihat koleksi
                dan hasil custom jok motor terbaru.
            </p>
        </div>
    </div>

    <div class="col-md-5 text-center mt-4 mt-md-0">
        <div class="p-4 rounded shadow"
             style="background-color: #151515;
                    color: white;
                    border-bottom: 4px solid #dc3545;">

            <img src="{{ asset('images/j2m-logo.jpg') }}"
                 alt="Logo J2M Custom Jok Motor"
                 class="rounded-circle mb-3"
                 style="width: 150px;
                        height: 150px;
                        object-fit: cover;
                        border: 3px solid #dc3545;">

            <h2 class="fw-bold">
                <span style="color: #dc3545;">J2M</span>
            </h2>

            <h5>CUSTOM JOK MOTOR</h5>

            <p class="text-light mt-3 mb-0">
                Nyaman Dipakai, Keren Dilihat
            </p>

        </div>
    </div>

</div>

</div>
@endsection