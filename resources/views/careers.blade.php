@extends('layouts.website')

@section('title', 'Careers at DAMCOM | Join Our Team')

@section('content')

{{-- PAGE HERO --}}

<section class="page-hero">


<div class="container">

    <div class="row">

        <div class="col-lg-8">

            <span class="section-label">
                CAREERS AT DAMCOM
            </span>

            <h1 class="display-4 fw-bold text-dark mb-4">
                Join Our Team
            </h1>

            <p class="lead text-secondary mb-0">
                We are always looking for talented, motivated and
                passionate individuals to join our growing team.
            </p>

        </div>

    </div>

</div>


</section>

{{-- CAREERS FORM --}}

<section class="section-padding">


<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-9">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show mb-4">

                    <i class="bi bi-check-circle me-2"></i>

                    {{ session('success') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            @endif


            {{-- ERROR MESSAGE --}}
            @if($errors->any())

                <div class="alert alert-danger mb-4">

                    <strong>
                        Please correct the following:
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4 p-lg-5">


                    <div class="mb-5">

                        <h2 class="fw-bold mb-2">
                            Apply for a Position
                        </h2>

                        <p class="text-secondary mb-0">
                            Complete the form below and our team will
                            review your application.
                        </p>

                    </div>


                    <form
                        method="POST"
                        action="{{ route('careers.submit') }}"
                        enctype="multipart/form-data"
                    >

                        @csrf


                        {{-- FULL NAME --}}
                        <div class="mb-4">

                            <label
                                for="name"
                                class="form-label fw-semibold"
                            >
                                Full Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control form-control-lg @error('name') is-invalid @enderror"
                                placeholder="Enter your full name"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- EMAIL --}}
                        <div class="mb-4">

                            <label
                                for="email"
                                class="form-label fw-semibold"
                            >
                                Email Address
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control form-control-lg @error('email') is-invalid @enderror"
                                placeholder="you@example.com"
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- PHONE --}}
                        <div class="mb-4">

                            <label
                                for="phone"
                                class="form-label fw-semibold"
                            >
                                Phone Number
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="form-control form-control-lg @error('phone') is-invalid @enderror"
                                placeholder="08012345678"
                                required
                            >

                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- POSITION --}}
                        <div class="mb-4">

                            <label
                                for="position"
                                class="form-label fw-semibold"
                            >
                                Position Applying For
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="position"
                                name="position"
                                value="{{ old('position') }}"
                                class="form-control form-control-lg @error('position') is-invalid @enderror"
                                placeholder="e.g. Security Systems Technician"
                                required
                            >

                            @error('position')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- EXPERIENCE --}}
                        <div class="mb-4">

                            <label
                                for="experience"
                                class="form-label fw-semibold"
                            >
                                Years of Experience
                            </label>

                            <select
                                id="experience"
                                name="experience"
                                class="form-select form-select-lg @error('experience') is-invalid @enderror"
                            >

                                <option value="">
                                    Select experience
                                </option>

                                <option
                                    value="0 – 1 year"
                                    {{ old('experience') == '0 – 1 year' ? 'selected' : '' }}
                                >
                                    0 – 1 year
                                </option>

                                <option
                                    value="2 – 3 years"
                                    {{ old('experience') == '2 – 3 years' ? 'selected' : '' }}
                                >
                                    2 – 3 years
                                </option>

                                <option
                                    value="4 – 5 years"
                                    {{ old('experience') == '4 – 5 years' ? 'selected' : '' }}
                                >
                                    4 – 5 years
                                </option>

                                <option
                                    value="6 – 10 years"
                                    {{ old('experience') == '6 – 10 years' ? 'selected' : '' }}
                                >
                                    6 – 10 years
                                </option>

                                <option
                                    value="10+ years"
                                    {{ old('experience') == '10+ years' ? 'selected' : '' }}
                                >
                                    10+ years
                                </option>

                            </select>

                            @error('experience')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- SHORT MESSAGE --}}
                        <div class="mb-4">

                            <label
                                for="message"
                                class="form-label fw-semibold"
                            >
                                Short Message
                            </label>

                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                class="form-control form-control-lg @error('message') is-invalid @enderror"
                                placeholder="Tell us briefly about yourself and why you would like to work with DAMCOM."
                            >{{ old('message') }}</textarea>

                            @error('message')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- CV --}}
                        <div class="mb-4">

                            <label
                                for="cv"
                                class="form-label fw-semibold"
                            >
                                Upload CV
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="file"
                                id="cv"
                                name="cv"
                                class="form-control form-control-lg @error('cv') is-invalid @enderror"
                                accept=".pdf,application/pdf"
                                required
                            >

                            <div class="form-text">
                                PDF only — Maximum file size: 2MB
                            </div>

                            @error('cv')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- AGREEMENT --}}
                       <div class="form-check mb-4">

    <input
        type="checkbox"
        id="consent"
        name="consent"
        value="1"
        class="form-check-input @error('consent') is-invalid @enderror"
        {{ old('consent') ? 'checked' : '' }}
        required
    >

    <label
        for="consent"
        class="form-check-label text-secondary"
    >
        I confirm that the information provided is accurate and I agree
        to DAMCOM processing my application for recruitment purposes.
    </label>

    @error('consent')
        <div class="text-danger small mt-1">
            {{ $message }}
        </div>
    @enderror

</div>


                        {{-- SUBMIT --}}
                        <button
                            type="submit"
                            class="btn btn-dark btn-lg px-4"
                        >

                            Submit Application

                            <i class="bi bi-arrow-right ms-2"></i>

                        </button>


                        <p class="text-muted small mt-3 mb-0">
                            Your CV must be in PDF format and must not
                            exceed 2MB.
                        </p>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


</section>

{{-- CTA --}}

<section class="section-padding bg-dark text-white">


<div class="container text-center">

    <span class="section-label">
        DAMCOM
    </span>

    <h2 class="display-6 fw-bold mb-3">
        Build the future with us.
    </h2>

    <p class="lead text-white-50 mb-0">
        We value people who are passionate about technology,
        security and delivering excellent solutions.
    </p>

</div>


</section>

@endsection
