@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="container mt-5 mb-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold">
            Tentang <span style="color: #dc3545;">J2M</span>
        </h2>

        <p class="text-secondary">
            Mengenal lebih dekat J2M Custom Jok Motor
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h4 class="fw-bold">Siapa Kami?</h4>

                    <p>
                        J2M Custom Jok Motor adalah usaha yang bergerak
                        di bidang jasa custom jok motor. Kami menyediakan
                        berbagai pilihan desain dan bahan jok yang dapat
                        disesuaikan dengan keinginan pelanggan.
                    </p>

                    <hr>

                    <h4 class="fw-bold">Visi</h4>

                    <p>
                        Menjadi usaha custom jok motor yang dikenal karena
                        kualitas, kreativitas, dan pelayanan yang baik.
                    </p>

                    <hr>

                    <h4 class="fw-bold">Misi</h4>

                    <ul>
                        <li>Menyediakan desain jok sesuai keinginan pelanggan.</li>
                        <li>Mengutamakan kerapian dan kualitas pengerjaan.</li>
                        <li>Memberikan pelayanan yang ramah dan terbaik.</li>
                    </ul>

                    <a href="{{ url('/project') }}"
                       class="btn btn-danger mt-2">
                        Lihat Produk Jok
                    </a>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection