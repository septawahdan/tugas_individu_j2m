<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - J2M Custom</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
    background:
        linear-gradient(rgba(0, 0, 0, 0.70), rgba(0, 0, 0, 0.70)),
        url("{{ asset('images/project1.jpg') }}");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;

    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            border-top: 6px solid #dc3545;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .3);
        }

        .login-title {
            font-weight: bold;
            color: #151515;
        }

        .login-title span {
            color: #dc3545;
        }

        .btn-j2m {
            background: #dc3545;
            color: #fff;
            font-weight: bold;
            border: none;
        }

        .btn-j2m:hover {
            background: #b02a37;
            color: #fff;
        }

        .form-control {
            padding: 11px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="text-center mb-4">
            <h2 class="login-title">J2M <span>CUSTOM</span></h2>
            <p class="text-muted mb-0">Login Administrator</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('action.login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit" class="btn btn-j2m w-100 py-2">
                Login
            </button>
        </form>
        <div class="mt-4 p-3 rounded" style="background: #f5f5f5; border-left: 4px solid #dc3545;">
    <h6 class="fw-bold mb-2">Informasi Login Admin</h6>

    <p class="mb-1">
        <strong>Email:</strong> admin@j2m.com
    </p>

    <p class="mb-1">
        <strong>Password:</strong> J2mAdmin2026!
    </p>

</div>

        <div class="text-center mt-4">
            <a href="{{ url('/') }}" class="text-muted text-decoration-none">
                Kembali ke Home
            </a>
        </div>

    </div>

</body>
</html>