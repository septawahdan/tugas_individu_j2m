@extends('layouts.app')

@section('title', 'Profile J2M')

@section('content')
<div class="container mt-5 mb-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold">
            Profile <span style="color: #dc3545;">J2M</span>
        </h2>

        <p class="text-secondary">
            Profil usaha J2M Custom Jok Motor
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-body text-center p-4">

                    <h1 class="fw-bold">
                        <span style="color: #dc3545;">J2M</span>
                    </h1>

                    <h5 class="mb-4">CUSTOM JOK MOTOR</h5>

                    <hr>

                    <div class="text-start">
                        <p>
                            <strong>Nama Usaha:</strong>
                            J2M Custom Jok Motor
                        </p>

                        <p>
                            <strong>Bidang Usaha:</strong>
                            Jasa custom jok motor
                        </p>

                        <p>
                            <strong>Produk:</strong>
                            Custom jok, variasi desain, dan pelapis jok motor
                        </p>

                        <p>
                            <strong>Keunggulan:</strong>
                            Desain sesuai keinginan pelanggan dan pengerjaan rapi
                        </p>

                        <p>
                            <strong>Slogan:</strong>
                            Nyaman Dipakai, Keren Dilihat
                        </p>
                    </div>

                    <a href="{{ url('/project') }}"
                       class="btn btn-danger mt-3">
                        Lihat Produk Jok
                    </a>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection