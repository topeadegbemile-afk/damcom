```blade
<x-guest-layout>

    <div class="text-center mb-4">

        <h4 class="fw-bold mb-1">
            Create Account
        </h4>

        <p class="text-secondary mb-0">
            Register for your DAMCOM account
        </p>

    </div>


    <form method="POST" action="{{ route('register') }}">

        @csrf

        {{-- Name --}}
        <div class="mb-3">

            <label
                for="name"
                class="form-label fw-semibold"
            >
                Full Name
            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="form-control form-control-lg @error('name') is-invalid @enderror"
                required
                autofocus
                autocomplete="name"
            >

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>


        {{-- Email --}}
        <div class="mb-3">

            <label
                for="email"
                class="form-label fw-semibold"
            >
                Email Address
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control form-control-lg @error('email') is-invalid @enderror"
                required
                autocomplete="username"
            >

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>


        {{-- Password --}}
        <div class="mb-3">

            <label
                for="password"
                class="form-label fw-semibold"
            >
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                class="form-control form-control-lg @error('password') is-invalid @enderror"
                required
                autocomplete="new-password"
            >

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>


        {{-- Confirm Password --}}
        <div class="mb-4">

            <label
                for="password_confirmation"
                class="form-label fw-semibold"
            >
                Confirm Password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror"
                required
                autocomplete="new-password"
            >

            @error('password_confirmation')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>


        {{-- Register --}}
        <button
            type="submit"
            class="btn btn-dark btn-lg w-100 fw-semibold"
        >
            Create Account
        </button>


        {{-- Login --}}
        <div class="text-center mt-4 pt-3 border-top">

            <span class="text-secondary small">
                Already have an account?
            </span>

            <a
                href="{{ route('login') }}"
                class="text-decoration-none fw-semibold text-dark small"
            >
                Sign in
            </a>

        </div>

    </form>

</x-guest-layout>
```
