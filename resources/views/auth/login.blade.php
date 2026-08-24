<x-guest-layout>

    <div class="damcom-auth-heading">

        <h1>Welcome Back</h1>

        <p>
            Sign in to your DAMCOM account
        </p>

    </div>


    @if (session('status'))

        <div class="damcom-session-status">
            {{ session('status') }}
        </div>

    @endif


    <form method="POST" action="{{ route('login') }}">

        @csrf


        {{-- EMAIL --}}
        <div class="damcom-form-group">

            <label
                for="email"
                class="damcom-form-label"
            >
                Email Address
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="damcom-form-input @error('email') is-invalid @enderror"
                required
                autofocus
                autocomplete="username"
            >

            @error('email')

                <div class="damcom-error">
                    {{ $message }}
                </div>

            @enderror

        </div>


        {{-- PASSWORD --}}
        <div class="damcom-form-group">

            <label
                for="password"
                class="damcom-form-label"
            >
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                class="damcom-form-input @error('password') is-invalid @enderror"
                required
                autocomplete="current-password"
            >

            @error('password')

                <div class="damcom-error">
                    {{ $message }}
                </div>

            @enderror

        </div>


        {{-- REMEMBER --}}
        <div class="damcom-remember">

            <input
                id="remember"
                type="checkbox"
                name="remember"
            >

            <label for="remember">
                Remember me
            </label>

        </div>


        {{-- LOGIN --}}
        <button
            type="submit"
            class="damcom-auth-button"
        >
            Sign In
        </button>


        //{{-- FORGOT PASSWORD --}}
        @if (Route::has('password.request'))

            <div class="damcom-auth-center damcom-auth-forgot">

                <a
                    href="{{ route('password.request') }}"
                    class="damcom-auth-link"
                >
                    Forgot your password?
                </a>

            </div>

        @endif

    </form>

</x-guest-layout>

