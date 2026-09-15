<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile Mahasiswa</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand text-white" href="#">
                Profile Mahasiswa
            </a>
        </div>
    </nav>

    <!-- Content -->
    <div class="container my-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow-sm border-0">

                    <!-- Header -->
                    <div class="card-header bg-white text-center py-4">

                        <h2 class="card-title mb-0">
                            Profile Mahasiswa
                        </h2>

                        <img
                            src="images/karya asep.png"
                            alt="Foto Profile"
                            class="img-fluid rounded-circle mt-3"
                            style="width: 150px; height: 150px; object-fit: cover;"
                        >

                    </div>

                    <!-- Data Mahasiswa -->
                    <div class="card-body">

                        <ul class="list-group list-group-flush">

                            <li class="list-group-item">
                                <strong>Nama:</strong>
                                {{ $mahasiswa['nama'] }}
                            </li>

                            <li class="list-group-item">
                                <strong>NIM:</strong>
                                {{ $mahasiswa['nim'] }}
                            </li>

                            <li class="list-group-item">
                                <strong>Prodi:</strong>
                                {{ $mahasiswa['prodi'] }}
                            </li>

                            <li class="list-group-item">
                                <strong>Kampus:</strong>
                                {{ $mahasiswa['kampus'] }}
                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-white text-center py-3 mt-auto">

        <p class="mb-0">
            &copy; 2026 Profile Mahasiswa.
            All rights reserved.
        </p>

    </footer>

</body>

</html>