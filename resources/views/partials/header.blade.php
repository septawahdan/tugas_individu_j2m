<nav class="navbar navbar-expand-lg navbar-dark"
     style="background-color: #151515; border-bottom: 3px solid #dc3545;">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2"
   href="{{ url('/') }}">

   <img src="{{ asset('images/j2m-logo.jpg') }}"
     alt="Logo J2M"
     style="
        width: 65px;
        height: 65px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #dc3545;
     ">
     
    <span class="text-light fw-bold">
        CUSTOM JOK MOTOR
    </span>

</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarJ2M"
                aria-controls="navbarJ2M"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarJ2M">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link text-light" href="{{ url('/') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-light" href="{{ url('/profile') }}">
                        Profile
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-light" href="{{ url('/project') }}">
                        Produk Jok
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-light" href="{{ url('/about') }}">
                        About
                    </a>
                </li>
                @auth
    <li class="nav-item">
        <a class="nav-link text-white" href="{{ route('admin.home') }}">
            Admin
        </a>
    </li>

    <li class="nav-item">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="nav-link text-white border-0 bg-transparent">
                Logout
            </button>
        </form>
    </li>
@else
    <li class="nav-item">
        <a class="nav-link text-white" href="{{ route('login') }}">
            Admin
        </a>
    </li>
@endauth
            </ul>
        </div>

    </div>
</nav>