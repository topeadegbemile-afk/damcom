@extends('layouts.website')

@section('title', 'FAQ | DAMCOM')

@section('content')

{{-- FAQ HERO --}}
<section class="page-hero">

    <div class="container">

        <div class="row justify-content-center text-center">

            <div class="col-lg-8">

                <span class="section-label">
                    Frequently Asked Questions
                </span>

                <h1 class="display-4 fw-bold mb-4">
                    Questions? We've got answers.
                </h1>

                <p class="lead text-secondary mb-0">
                    Find answers to common questions about DAMCOM's
                    access control, parking management and security
                    automation solutions.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- FAQ --}}
<section class="faq-section section-padding">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-9">

                <div class="accordion damcom-accordion" id="faqAccordion">


                    {{-- FAQ 1 --}}
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="faqHeadingOne">

                            <button
                                class="accordion-button"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqOne"
                                aria-expanded="true"
                                aria-controls="faqOne"
                            >
                                What services does DAMCOM provide?
                            </button>

                        </h2>

                        <div
                            id="faqOne"
                            class="accordion-collapse collapse show"
                            aria-labelledby="faqHeadingOne"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                DAMCOM provides smart access control,
                                parking management, visitor management,
                                ANPR solutions, estate automation and
                                security technology solutions.

                                <br><br>

                                We also provide system design, equipment
                                supply, professional installation,
                                configuration, integration, maintenance
                                and technical support for residential,
                                commercial and institutional facilities.

                            </div>

                        </div>

                    </div>


                    {{-- FAQ 2 --}}
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="faqHeadingTwo">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqTwo"
                                aria-expanded="false"
                                aria-controls="faqTwo"
                            >
                                What types of access control systems does DAMCOM install?
                            </button>

                        </h2>

                        <div
                            id="faqTwo"
                            class="accordion-collapse collapse"
                            aria-labelledby="faqHeadingTwo"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                DAMCOM provides a range of access control
                                solutions depending on the requirements
                                of the facility.

                                <br><br>

                                Our solutions can include boom barriers,
                                full-height turnstiles, tripod turnstiles,
                                speed gates, pedestrian gates, smart locks
                                such as TTLock, RFID access, biometric
                                access control and other compatible
                                access technologies.

                            </div>

                        </div>

                    </div>


                    {{-- FAQ 3 --}}
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="faqHeadingThree">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqThree"
                                aria-expanded="false"
                                aria-controls="faqThree"
                            >
                                Does DAMCOM install boom barriers and turnstiles?
                            </button>

                        </h2>

                        <div
                            id="faqThree"
                            class="accordion-collapse collapse"
                            aria-labelledby="faqHeadingThree"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                Yes. DAMCOM supplies and installs
                                automated boom barriers and pedestrian
                                turnstile systems for estates, offices,
                                commercial facilities, institutions and
                                other controlled environments.

                                <br><br>

                                Our team can assess the entrance,
                                expected traffic and access requirements
                                before recommending the appropriate
                                solution.

                            </div>

                        </div>

                    </div>


                    {{-- FAQ 4 --}}
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="faqHeadingFour">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqFour"
                                aria-expanded="false"
                                aria-controls="faqFour"
                            >
                                Can DAMCOM integrate with our existing visitor management system?
                            </button>

                        </h2>

                        <div
                            id="faqFour"
                            class="accordion-collapse collapse"
                            aria-labelledby="faqHeadingFour"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                Where technically compatible, DAMCOM can
                                integrate access control equipment with
                                existing visitor management and security
                                systems.

                                <br><br>

                                Our technical team can assess your current
                                setup, identify compatibility requirements
                                and recommend an appropriate integration
                                approach.

                            </div>

                        </div>

                    </div>


                    {{-- FAQ 5 --}}
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="faqHeadingFive">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqFive"
                                aria-expanded="false"
                                aria-controls="faqFive"
                            >
                                Does DAMCOM provide parking management systems?
                            </button>

                        </h2>

                        <div
                            id="faqFive"
                            class="accordion-collapse collapse"
                            aria-labelledby="faqHeadingFive"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                Yes. DAMCOM provides parking management
                                solutions designed to improve vehicle
                                entry, exit, identification and movement
                                within facilities.

                                <br><br>

                                Depending on the project, solutions can
                                include boom barriers, ANPR cameras,
                                vehicle identification, vehicle
                                classification, parking access control
                                and other parking management technologies.

                            </div>

                        </div>

                    </div>


                    {{-- FAQ 6 --}}
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="faqHeadingSix">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqSix"
                                aria-expanded="false"
                                aria-controls="faqSix"
                            >
                                Does DAMCOM provide installation and maintenance?
                            </button>

                        </h2>

                        <div
                            id="faqSix"
                            class="accordion-collapse collapse"
                            aria-labelledby="faqHeadingSix"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                Yes. DAMCOM provides professional
                                installation, configuration and
                                commissioning of supplied systems.

                                <br><br>

                                We also provide maintenance and technical
                                support to help keep installed systems
                                operating efficiently. Maintenance
                                requirements can be discussed based on
                                the specific project and system.

                            </div>

                        </div>

                    </div>


                    {{-- FAQ 7 --}}
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="faqHeadingSeven">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqSeven"
                                aria-expanded="false"
                                aria-controls="faqSeven"
                            >
                                Does DAMCOM offer a warranty?
                            </button>

                        </h2>

                        <div
                            id="faqSeven"
                            class="accordion-collapse collapse"
                            aria-labelledby="faqHeadingSeven"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                Warranty coverage depends on the specific
                                equipment, manufacturer and project
                                agreement.

                                <br><br>

                                Our team will provide the applicable
                                warranty information for the equipment
                                and services included in your project
                                before installation or delivery.

                            </div>

                        </div>

                    </div>


                    {{-- FAQ 8 --}}
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="faqHeadingEight">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqEight"
                                aria-expanded="false"
                                aria-controls="faqEight"
                            >
                                How much does DAMCOM's solution cost?
                            </button>

                        </h2>

                        <div
                            id="faqEight"
                            class="accordion-collapse collapse"
                            aria-labelledby="faqHeadingEight"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                The cost depends on several factors,
                                including the type of solution, number of
                                access points, equipment required,
                                installation conditions and level of
                                integration.

                                <br><br>

                                Because every facility has different
                                requirements, DAMCOM provides project-based
                                quotations after understanding your
                                specific needs.

                            </div>

                        </div>

                    </div>


                    {{-- FAQ 9 --}}
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="faqHeadingNine">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqNine"
                                aria-expanded="false"
                                aria-controls="faqNine"
                            >
                                How can I request a quotation or site survey?
                            </button>

                        </h2>

                        <div
                            id="faqNine"
                            class="accordion-collapse collapse"
                            aria-labelledby="faqHeadingNine"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                You can contact DAMCOM through our
                                quotation request form, phone, email or
                                WhatsApp.

                                <br><br>

                                For projects that require a more detailed
                                assessment, we can arrange a site survey
                                to understand your facility, access points,
                                traffic flow and technical requirements
                                before preparing a proposal.

                            </div>

                        </div>

                    </div>


                    {{-- FAQ 10 --}}
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="faqHeadingTen">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqTen"
                                aria-expanded="false"
                                aria-controls="faqTen"
                            >
                                What happens after I contact DAMCOM?
                            </button>

                        </h2>

                        <div
                            id="faqTen"
                            class="accordion-collapse collapse"
                            aria-labelledby="faqHeadingTen"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                Our team will review your enquiry and
                                contact you to understand your requirements
                                in more detail.

                                <br><br>

                                Depending on the project, we may recommend
                                a consultation, site survey or technical
                                assessment. Once the requirements are
                                established, we can recommend a suitable
                                solution and prepare a quotation or proposal.

                            </div>

                        </div>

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
            Need More Information?
        </span>

        <h2 class="display-5 fw-bold mb-4">
            Let's discuss your project.
        </h2>

        <p class="lead text-white-50 mb-4">
            Speak with DAMCOM about the right access control,
            parking or security solution for your facility.
        </p>

        <a href="{{ url('/contact') }}" class="btn btn-damcom">
            CONTACT DAMCOM
        </a>

    </div>

</section>

@endsection