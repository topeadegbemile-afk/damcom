<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">

        <a class="navbar-brand" href="{{ url('/') }}">
            <img
                src="{{ asset('images/logo/damcom-logo.png') }}"
                alt="DAMCOM Logo"
                style="width: 140px; height: auto; max-height: 50px; object-fit: contain;"
            >
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavigation"
            aria-controls="mainNavigation"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavigation">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/about') }}">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/solutions') }}">
                        Solutions
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/products') }}">
                        Products
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/projects') }}">
                        Projects
                    </a>
                </li>
                <li class="nav-item">
    <a
        href="{{ asset('documents/DAMCOM-Company-Profile.pdf') }}"
        class="nav-link"
        target="_blank"
    >
        Company Profile
    </a>
</li>

<li class="nav-item">
    <a
        href="{{ route('careers') }}"
        class="nav-link"
    >
        Careers
    </a>
</li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/faq') }}">
                        FAQ
                    </a>
                </li>

                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                    <a
                        href="{{ url('/contact') }}"
                        class="btn btn-damcom"
                    >
                        REQUEST A QUOTE
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>