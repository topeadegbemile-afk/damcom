@extends('layouts.website')

@section('title', 'Contact DAMCOM | Access Control & Security Solutions')

@section('content')

{{-- =========================================================
    CONTACT HERO
========================================================= --}}
<section class="contact-hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <span class="section-label">
                    Contact DAMCOM
                </span>

                <h1 class="display-4 fw-bold text-dark mb-4">
                    Let's secure your
                    <span class="contact-highlight">
                        facility.
                    </span>
                </h1>

                <p class="lead text-secondary mb-0">
                    Whether you need access control, parking management,
                    ANPR, visitor management or security automation,
                    our team is ready to discuss your requirements.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
    CONTACT INFORMATION + FORM
========================================================= --}}
<section class="section-padding contact-main-section">

    <div class="container">

        <div class="row g-5">

            {{-- =====================================================
                CONTACT INFORMATION
            ====================================================== --}}
            <div class="col-lg-5">

                <span class="section-label">
                    Get In Touch
                </span>

                <h2 class="section-title mb-4">
                    Talk to our team.
                </h2>

                <p class="text-secondary mb-5">
                    Tell us about your project and we'll help you
                    identify the right solution for your facility.
                </p>


                {{-- OFFICE --}}
                <div class="contact-info-item">

                    <div class="contact-info-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>

                    <div>

                        <h4>
                            Our Office
                        </h4>

                        <p>
                            3 Tokura Street,<br>
                            Off AIT Road,<br>
                            Alagbado, Lagos State,<br>
                            Nigeria.
                        </p>

                        <a
                            href="https://www.google.com/maps/search/?api=1&query=3+Tokura+Street,+Off+AIT+Road,+Alagbado,+Lagos,+Nigeria"
                            target="_blank"
                            rel="noopener"
                            class="contact-info-link"
                        >
                            Get Directions
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </div>

                </div>


                {{-- PHONE --}}
                <div class="contact-info-item">

                    <div class="contact-info-icon">
                        <i class="bi bi-telephone"></i>
                    </div>

                    <div>

                        <h4>
                            Phone
                        </h4>

                        <p>
                            Speak with our team about your
                            project requirements.
                        </p>

                        <a
                            href="tel:+234"
                            class="contact-info-link"
                        >
                            Call DAMCOM
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>


                {{-- EMAIL --}}
                <div class="contact-info-item">

                    <div class="contact-info-icon">
                        <i class="bi bi-envelope"></i>
                    </div>

                    <div>

                        <h4>
                            Email
                        </h4>

                        <p>
                            Send us your enquiry and our team
                            will get back to you.
                        </p>

                        <a
                            href="mailto:"
                            class="contact-info-link"
                        >
                            Send an Email
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>


                {{-- SITE SURVEY --}}
                <div class="contact-info-item">

                    <div class="contact-info-icon">
                        <i class="bi bi-building-check"></i>
                    </div>

                    <div>

                        <h4>
                            Site Survey
                        </h4>

                        <p>
                            Planning a new project? We can assess
                            your facility and recommend the
                            appropriate solution.
                        </p>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                CONTACT FORM
            ====================================================== --}}
            <div class="col-lg-7">

                <div class="contact-form-card">

                    <div class="mb-4">

                        <span class="section-label">
                            Send An Enquiry
                        </span>

                        <h3 class="fw-bold mt-2 mb-2">
                            Tell us about your project
                        </h3>

                        <p class="text-secondary mb-0">
                            Complete the form below and our team will
                            contact you to discuss your requirements.
                        </p>

                    </div>


                    {{-- SUCCESS MESSAGE --}}
                    @if(session('success'))

                        <div class="alert alert-success border-0 mb-4">

                            <i class="bi bi-check-circle me-2"></i>

                            {{ session('success') }}

                        </div>

                    @endif


                    {{-- VALIDATION ERRORS --}}
                    @if($errors->any())

                        <div class="alert alert-danger border-0 mb-4">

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


                    {{-- FORM --}}
                    <form
                        action="{{ route('contact.submit') }}"
                        method="POST"
                    >

                        @csrf

                        <div class="row g-4">


                            {{-- NAME --}}
                            <div class="col-md-6">

                                <label
                                    for="name"
                                    class="form-label"
                                >
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control"
                                    placeholder="Your full name"
                                    value="{{ old('name') }}"
                                    required
                                >

                            </div>


                            {{-- COMPANY --}}
                            <div class="col-md-6">

                                <label
                                    for="company"
                                    class="form-label"
                                >
                                    Company / Organisation
                                </label>

                                <input
                                    type="text"
                                    name="company"
                                    id="company"
                                    class="form-control"
                                    placeholder="Company name"
                                    value="{{ old('company') }}"
                                >

                            </div>


                            {{-- PHONE --}}
                            <div class="col-md-6">

                                <label
                                    for="phone"
                                    class="form-label"
                                >
                                    Phone Number
                                </label>

                                <input
                                    type="tel"
                                    name="phone"
                                    id="phone"
                                    class="form-control"
                                    placeholder="+234..."
                                    value="{{ old('phone') }}"
                                    required
                                >

                            </div>


                            {{-- EMAIL --}}
                            <div class="col-md-6">

                                <label
                                    for="email"
                                    class="form-label"
                                >
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control"
                                    placeholder="you@example.com"
                                    value="{{ old('email') }}"
                                    required
                                >

                            </div>


                            {{-- SERVICE --}}
                            <div class="col-12">

                                <label
                                    for="service"
                                    class="form-label"
                                >
                                    What do you need help with?
                                </label>

                                <select
                                    name="service"
                                    id="service"
                                    class="form-select"
                                    required
                                >

                                    <option
                                        value=""
                                        disabled
                                        {{ old('service') ? '' : 'selected' }}
                                    >
                                        Select a service
                                    </option>

                                    <option
                                        value="access-control"
                                        {{ old('service') == 'access-control' ? 'selected' : '' }}
                                    >
                                        Access Control
                                    </option>

                                    <option
                                        value="parking-management"
                                        {{ old('service') == 'parking-management' ? 'selected' : '' }}
                                    >
                                        Parking Management
                                    </option>

                                    <option
                                        value="visitor-management"
                                        {{ old('service') == 'visitor-management' ? 'selected' : '' }}
                                    >
                                        Visitor Management
                                    </option>

                                    <option
                                        value="anpr"
                                        {{ old('service') == 'anpr' ? 'selected' : '' }}
                                    >
                                        ANPR Solutions
                                    </option>

                                    <option
                                        value="estate-automation"
                                        {{ old('service') == 'estate-automation' ? 'selected' : '' }}
                                    >
                                        Estate Automation
                                    </option>

                                    <option
                                        value="it-infrastructure"
                                        {{ old('service') == 'it-infrastructure' ? 'selected' : '' }}
                                    >
                                        IT Infrastructure
                                    </option>

                                    <option
                                        value="maintenance"
                                        {{ old('service') == 'maintenance' ? 'selected' : '' }}
                                    >
                                        Maintenance & Support
                                    </option>

                                    <option
                                        value="other"
                                        {{ old('service') == 'other' ? 'selected' : '' }}
                                    >
                                        Other
                                    </option>

                                </select>

                            </div>


                            {{-- MESSAGE --}}
                            <div class="col-12">

                                <label
                                    for="message"
                                    class="form-label"
                                >
                                    Tell us about your project
                                </label>

                                <textarea
                                    name="message"
                                    id="message"
                                    rows="6"
                                    class="form-control"
                                    placeholder="Describe your project, facility or requirements..."
                                    required
                                >{{ old('message') }}</textarea>

                            </div>


                            {{-- SUBMIT --}}
                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="btn btn-damcom w-100"
                                >

                                    SEND ENQUIRY

                                    <i class="bi bi-arrow-right ms-2"></i>

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
    GOOGLE MAP
========================================================= --}}
<section class="contact-map-section">

    <div class="container-fluid p-0">

        <div class="contact-map-wrapper">

            <iframe
                src="https://www.google.com/maps?q=3+Tokura+Street,+Off+AIT+Road,+Alagbado,+Lagos,+Nigeria&output=embed"
                width="100%"
                height="500"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="DAMCOM Office Location"
            ></iframe>


            {{-- MAP OVERLAY --}}
            <div class="contact-map-card">

                <span class="section-label">
                    Visit DAMCOM
                </span>

                <h3>
                    Our Office
                </h3>

                <p>
                    3 Tokura Street,<br>
                    Off AIT Road,<br>
                    Alagbado, Lagos State,<br>
                    Nigeria.
                </p>

                <a
                    href="https://www.google.com/maps/search/?api=1&query=3+Tokura+Street,+Off+AIT+Road,+Alagbado,+Lagos,+Nigeria"
                    target="_blank"
                    rel="noopener"
                    class="btn btn-damcom"
                >
                    GET DIRECTIONS

                    <i class="bi bi-arrow-up-right ms-2"></i>

                </a>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
    CONTACT CTA
========================================================= --}}
<section class="contact-cta section-padding">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <span class="section-label">
                    Need A Solution?
                </span>

                <h2 class="display-6 fw-bold mb-3">
                    Let's build a smarter and more secure facility.
                </h2>

                <p class="text-secondary mb-0">
                    From access control and parking management to
                    ANPR and estate automation, DAMCOM can help
                    design the right solution for your facility.
                </p>

            </div>


            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                <a
                    href="#top"
                    class="btn btn-damcom"
                >
                    BACK TO TOP

                    <i class="bi bi-arrow-up ms-2"></i>
                </a>

            </div>

        </div>

    </div>

</section>

@endsection