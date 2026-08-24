@extends('layouts.website')

@section('title', 'DAMCOM | Access Control & Parking Solutions')

@section('content')

{{-- =========================================================
HERO
========================================================= --}}

<section class="damcom-hero">


<div class="container">

    <div class="row align-items-center min-vh-75">

        <div class="col-lg-7 py-5">

            <span class="section-label">
                Access • Security • Automation
            </span>

            <h1 class="display-2 fw-bold text-dark mb-4">
                SMART ACCESS.
                <br>
                SECURE SPACES.
                <br>
                BETTER MANAGEMENT.
            </h1>

            <p class="lead text-secondary mb-4 pe-lg-5">
                DAMCOM designs, supplies, installs and maintains
                access control, parking management and security
                automation solutions for modern facilities.
            </p>

            <div class="d-flex flex-wrap gap-3">

                <a href="{{ url('/contact') }}" class="btn btn-damcom">
                    REQUEST A QUOTE
                </a>

                <a href="#projects" class="btn btn-damcom-outline">
                    VIEW OUR PROJECTS
                </a>

            </div>

            <div class="row mt-5 pt-4 border-top">

                <div class="col-6 col-md-4">

                    <h4 class="fw-bold mb-1">
                        10+
                    </h4>

                    <small class="text-secondary">
                        Years Experience
                    </small>

                </div>

                <div class="col-6 col-md-4">

                    <h4 class="fw-bold mb-1">
                        100+
                    </h4>

                    <small class="text-secondary">
                        Installations
                    </small>

                </div>

                <div class="col-6 col-md-4 mt-4 mt-md-0">

                    <h4 class="fw-bold mb-1">
                        24/7
                    </h4>

                    <small class="text-secondary">
                        Technical Support
                    </small>

                </div>

            </div>

        </div>


        <div class="col-lg-5">

            <div class="hero-product-image">

                <img
                    src="{{ asset('images/products/boom-barrier.jpeg') }}"
                    alt="DAMCOM Boom Barrier Access Control"
                    class="img-fluid"
                >

            </div>

        </div>

    </div>

</div>


</section>

{{-- =========================================================
ABOUT
========================================================= --}}

<section id="about" class="about-section section-padding">


<div class="container">

    <div class="row align-items-center g-5">

        <div class="col-lg-6">

            <span class="section-label">
                About DAMCOM
            </span>

            <h2 class="section-title mb-4">
                Intelligent security solutions for modern facilities.
            </h2>

            <p class="lead text-secondary mb-4">
                DAMCOM is a technology and security solutions company
                providing access control, parking management and
                security automation solutions for residential,
                commercial and institutional facilities.
            </p>

            <p class="text-secondary mb-4">
                We help businesses, estates, organisations and facility
                managers improve security, control access and manage
                people and vehicles more efficiently through reliable
                technology and professionally installed systems.
            </p>

            <p class="text-secondary mb-4">
                From initial consultation and site assessment to system
                design, equipment supply, installation, integration and
                maintenance, DAMCOM provides end-to-end solutions
                tailored to each client's operational requirements.
            </p>

            <a href="#solutions" class="btn btn-damcom">
                EXPLORE OUR SOLUTIONS
            </a>

        </div>


        <div class="col-lg-6">

            <div class="about-highlight">

                <div class="about-highlight-item">

                    <div class="about-highlight-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>

                        <h4>
                            Security First
                        </h4>

                        <p>
                            We provide dependable systems designed to
                            improve security and give facilities better
                            control over access and movement.
                        </p>

                    </div>

                </div>


                <div class="about-highlight-item">

                    <div class="about-highlight-icon">
                        <i class="bi bi-diagram-3"></i>
                    </div>

                    <div>

                        <h4>
                            Integrated Solutions
                        </h4>

                        <p>
                            We connect compatible technologies to create
                            efficient access control, parking and security
                            management systems.
                        </p>

                    </div>

                </div>


                <div class="about-highlight-item">

                    <div class="about-highlight-icon">
                        <i class="bi bi-tools"></i>
                    </div>

                    <div>

                        <h4>
                            Professional Installation
                        </h4>

                        <p>
                            Our technical team handles installation,
                            configuration and commissioning to ensure
                            systems operate properly.
                        </p>

                    </div>

                </div>


                <div class="about-highlight-item">

                    <div class="about-highlight-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <div>

                        <h4>
                            Ongoing Support
                        </h4>

                        <p>
                            We provide maintenance and technical support
                            to help keep installed systems operating
                            efficiently.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="row g-4 mt-5 pt-5 border-top">

        <div class="col-6 col-md-3">

            <div class="about-stat">

                <h3>
                    10+
                </h3>

                <p>
                    Years Experience
                </p>

            </div>

        </div>


        <div class="col-6 col-md-3">

            <div class="about-stat">

                <h3>
                    100+
                </h3>

                <p>
                    Installations
                </p>

            </div>

        </div>


        <div class="col-6 col-md-3">

            <div class="about-stat">

                <h3>
                    24/7
                </h3>

                <p>
                    Technical Support
                </p>

            </div>

        </div>


        <div class="col-6 col-md-3">

            <div class="about-stat">

                <h3>
                    End-to-End
                </h3>

                <p>
                    Project Delivery
                </p>

            </div>

        </div>

    </div>

</div>


</section>

{{-- =========================================================
SOLUTIONS
========================================================= --}}

<section id="solutions" class="section-padding">


<div class="container">

    <div class="row align-items-end mb-5">

        <div class="col-lg-7">

            <span class="section-label">
                Our Solutions
            </span>

            <h2 class="section-title mb-3">
                Smart solutions for secure and efficient facilities.
            </h2>

        </div>

        <div class="col-lg-5">

            <p class="text-secondary mb-0">
                From access control to parking management, DAMCOM
                provides integrated solutions designed around the
                way your facility operates.
            </p>

        </div>

    </div>


    @php

        $solutions = [

            [
                'number' => '01',
                'icon' => 'bi-shield-lock',
                'title' => 'Access Control',
                'description' => 'Control and manage pedestrian and vehicle access with reliable security systems.',
                'items' => [
                    'Boom Barriers',
                    'Turnstiles',
                    'TTLock',
                    'RFID & Biometric Access'
                ]
            ],

            [
                'number' => '02',
                'icon' => 'bi-car-front',
                'title' => 'Parking Management',
                'description' => 'Improve parking operations, vehicle flow and facility management.',
                'items' => [
                    'Parking Entry & Exit',
                    'ANPR',
                    'Vehicle Classification',
                    'Parking Operations'
                ]
            ],

            [
                'number' => '03',
                'icon' => 'bi-person-check',
                'title' => 'Visitor Management',
                'description' => 'Make visitor registration, verification and authorization simple and secure.',
                'items' => [
                    'Visitor Registration',
                    'Access Codes',
                    'Visitor Verification',
                    'Resident Access'
                ]
            ],

            [
                'number' => '04',
                'icon' => 'bi-camera',
                'title' => 'ANPR Solutions',
                'description' => 'Automatically identify and manage vehicles using intelligent number plate recognition.',
                'items' => [
                    'Vehicle Identification',
                    'Automatic Recognition',
                    'Gate Integration',
                    'Vehicle Monitoring'
                ]
            ],

            [
                'number' => '05',
                'icon' => 'bi-buildings',
                'title' => 'Estate Automation',
                'description' => 'Connect access control and security systems to create smarter residential environments.',
                'items' => [
                    'Gate Automation',
                    'Estate Access Control',
                    'Security Integration',
                    'Smart Estate Solutions'
                ]
            ],

            [
                'number' => '06',
                'icon' => 'bi-diagram-3',
                'title' => 'IT Infrastructure',
                'description' => 'Build dependable technology infrastructure that supports your security systems.',
                'items' => [
                    'Network Infrastructure',
                    'System Integration',
                    'Technical Support',
                    'Infrastructure Solutions'
                ]
            ],

        ];

    @endphp


    <div class="row g-4">

        @foreach ($solutions as $solution)

            <div class="col-md-6 col-lg-4">

                <div class="solution-card h-100">

                    <div class="solution-number">
                        {{ $solution['number'] }}
                    </div>

                    <div class="solution-icon">
                        <i class="bi {{ $solution['icon'] }}"></i>
                    </div>

                    <h4>
                        {{ $solution['title'] }}
                    </h4>

                    <p>
                        {{ $solution['description'] }}
                    </p>

                    <ul>

                        @foreach ($solution['items'] as $item)

                            <li>
                                {{ $item }}
                            </li>

                        @endforeach

                    </ul>

                    <a href="#quote" class="solution-link">
                        Explore Solution →
                    </a>

                </div>

            </div>

        @endforeach

    </div>

</div>


</section>

{{-- =========================================================
PRODUCTS - DATABASE DRIVEN
========================================================= --}}

<section id="products" class="products-section section-padding">


<div class="container">

    <div class="row align-items-end mb-5">

        <div class="col-lg-7">

            <span class="section-label">
                Our Products
            </span>

            <h2 class="section-title mb-3">
                Equipment built for smarter access.
            </h2>

        </div>

        <div class="col-lg-5">

            <p class="text-secondary mb-0">
                Explore our range of access control, vehicle management
                and security automation equipment.
            </p>

        </div>

    </div>


    <div class="row g-4">

        @forelse ($products as $product)

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                <div class="product-card h-100">

                    <div class="product-image">

                        @if ($product->image)

                            <img
                                src="{{ asset('images/products/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="img-fluid"
                            >

                        @else

                            <div class="d-flex align-items-center justify-content-center h-100 bg-light">

                                <i class="bi bi-box-seam fs-1 text-secondary"></i>

                            </div>

                        @endif

                    </div>


                    <div class="product-content">

                        <h4>
                            {{ $product->name }}
                        </h4>


                        @if ($product->category)

                            <small class="text-muted d-block mb-2">
                                {{ $product->category }}
                            </small>

                        @endif


                        @if ($product->description)

                            <p>
                                {{ $product->description }}
                            </p>

                        @endif


                        <a href="#quote" class="product-link">

                            Enquire Now

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="text-center py-5">

                    <i class="bi bi-box-seam fs-1 text-secondary"></i>

                    <h4 class="mt-3">
                        Products Coming Soon
                    </h4>

                    <p class="text-secondary">
                        Our product catalogue is currently being updated.
                    </p>

                </div>

            </div>

        @endforelse

    </div>


    <div class="text-center mt-5">

        <a href="{{ route('products') }}" class="btn btn-damcom">
            VIEW ALL PRODUCTS
        </a>

    </div>

</div>


</section>

{{-- =========================================================
PROJECTS
========================================================= --}}

<section id="projects" class="projects-section section-padding">


<div class="container">

    <div class="row align-items-end mb-5">

        <div class="col-lg-7">

            <span class="section-label">
                Our Projects
            </span>

            <h2 class="section-title mb-3">
                Solutions we've delivered.
            </h2>

        </div>

        <div class="col-lg-5">

            <p class="text-secondary mb-0">
                From residential estates to commercial facilities,
                we design and implement reliable access control,
                parking and security automation solutions.
            </p>

        </div>

    </div>


    


    <div class="row g-4">

        @foreach ($projects as $project)

            <div class="col-12 col-md-6 col-lg-4">

                <article class="project-card">

                    <div class="project-image">

                        <img
                            src="{{ asset('images/projects/' . $project['image']) }}"
                            alt="{{ $project['name'] }}"
                            loading="lazy"
                        >

                        <span class="project-category">
                            {{ $project['category'] }}
                        </span>

                    </div>


                    <div class="project-content">

                        <div class="project-location">

                            <i class="bi bi-geo-alt"></i>

                            {{ $project['location'] }}

                        </div>

                        <h3>
                            {{ $project['name'] }}
                        </h3>

                        <p>
                            {{ $project['description'] }}
                        </p>

                        <a href="#quote" class="project-link">

                            View Project

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </article>

            </div>

        @endforeach

    </div>


    <div class="text-center mt-5">

        <a href="#quote" class="btn btn-damcom">
            VIEW ALL PROJECTS
        </a>

    </div>

</div>


</section>

{{-- =========================================================
SOLUTIONS BY INDUSTRY
========================================================= --}}

<section id="industries" class="industries-section section-padding">


<div class="container">

    <div class="row align-items-end mb-5">

        <div class="col-lg-7">

            <span class="section-label">
                Solutions By Industry
            </span>

            <h2 class="section-title mb-3">
                Security solutions for every environment.
            </h2>

        </div>

        <div class="col-lg-5">

            <p class="text-secondary mb-0">
                DAMCOM delivers access control, parking management
                and security automation solutions designed around
                the needs of each facility.
            </p>

        </div>

    </div>


    @php

        $industries = [

            [
                'icon' => 'bi-buildings',
                'title' => 'Residential Estates',
                'description' => 'Secure residents, visitors and vehicles with integrated access control and estate automation.',
                'items' => [
                    'Boom Barriers',
                    'ANPR',
                    'Visitor Management',
                    'Turnstiles'
                ]
            ],

            [
                'icon' => 'bi-building',
                'title' => 'Corporate Offices',
                'description' => 'Control employee and visitor access while maintaining a professional and secure workplace.',
                'items' => [
                    'Staff Access Control',
                    'Smart Locks',
                    'Visitor Management',
                    'Pedestrian Access'
                ]
            ],

            [
                'icon' => 'bi-shop',
                'title' => 'Shopping Malls',
                'description' => 'Improve vehicle movement, parking operations and access management across busy facilities.',
                'items' => [
                    'Parking Management',
                    'ANPR',
                    'Vehicle Classification',
                    'Revenue Management'
                ]
            ],

            [
                'icon' => 'bi-buildings-fill',
                'title' => 'Commercial Facilities',
                'description' => 'Protect people, vehicles and assets with dependable security automation solutions.',
                'items' => [
                    'Access Control',
                    'Parking Solutions',
                    'ANPR Systems',
                    'Security Automation'
                ]
            ],

            [
                'icon' => 'bi-mortarboard',
                'title' => 'Schools & Institutions',
                'description' => 'Create safer learning environments with controlled pedestrian and visitor access.',
                'items' => [
                    'Pedestrian Access',
                    'Visitor Verification',
                    'Turnstiles',
                    'Access Cards'
                ]
            ],

            [
                'icon' => 'bi-cone-striped',
                'title' => 'Industrial Sites',
                'description' => 'Manage personnel and vehicle movement across warehouses, factories and industrial facilities.',
                'items' => [
                    'Vehicle Access Control',
                    'ANPR',
                    'Personnel Access',
                    'Security Automation'
                ]
            ],

        ];

    @endphp


    <div class="row g-4">

        @foreach ($industries as $industry)

            <div class="col-12 col-md-6 col-lg-4">

                <div class="industry-card">

                    <div class="industry-icon">

                        <i class="bi {{ $industry['icon'] }}"></i>

                    </div>

                    <h3>
                        {{ $industry['title'] }}
                    </h3>

                    <p>
                        {{ $industry['description'] }}
                    </p>

                    <ul>

                        @foreach ($industry['items'] as $item)

                            <li>
                                {{ $item }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        @endforeach

    </div>

</div>


</section>

{{-- =========================================================
WHY DAMCOM
========================================================= --}}

<section id="why-damcom" class="why-damcom-section section-padding">


<div class="container">

    <div class="row align-items-center g-5">

        <div class="col-lg-5">

            <span class="section-label">
                Why DAMCOM
            </span>

            <h2 class="section-title mb-4">

                More than equipment.

                <span>
                    Complete security solutions.
                </span>

            </h2>

            <p class="text-secondary mb-4">
                From initial site assessment to installation,
                configuration and ongoing maintenance, DAMCOM
                provides complete solutions designed around
                your facility's security and operational needs.
            </p>

            <a href="#quote" class="btn btn-damcom">
                TALK TO AN ENGINEER
            </a>

        </div>


        <div class="col-lg-7">

            <div class="row g-4">

                @php

                    $whyDamcom = [

                        [
                            'icon' => 'bi-tools',
                            'title' => 'Professional Installation',
                            'description' => 'Our technical team handles installation, configuration and commissioning to ensure your systems operate correctly.'
                        ],

                        [
                            'icon' => 'bi-shield-check',
                            'title' => 'Reliable Equipment',
                            'description' => 'We provide dependable access control, parking and security automation equipment for demanding environments.'
                        ],

                        [
                            'icon' => 'bi-diagram-3',
                            'title' => 'Complete Solutions',
                            'description' => 'From site assessment and system design through installation and maintenance, we manage the entire process.'
                        ],

                        [
                            'icon' => 'bi-link-45deg',
                            'title' => 'Integration Capability',
                            'description' => 'Where compatible, we integrate access control, visitor management and other security technologies.'
                        ],

                        [
                            'icon' => 'bi-headset',
                            'title' => 'After-Sales Support',
                            'description' => 'Get technical support, maintenance, warranty assistance and service support after installation.'
                        ],

                        [
                            'icon' => 'bi-geo-alt',
                            'title' => 'Built for Local Conditions',
                            'description' => 'Our solutions are selected with local operating conditions, traffic and power considerations in mind.'
                        ],

                    ];

                @endphp


                @foreach ($whyDamcom as $item)

                    <div class="col-md-6">

                        <div class="why-card">

                            <div class="why-icon">

                                <i class="bi {{ $item['icon'] }}"></i>

                            </div>

                            <h3>
                                {{ $item['title'] }}
                            </h3>

                            <p>
                                {{ $item['description'] }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</div>


</section>

{{-- =========================================================
FAQ
========================================================= --}}

<section id="faq" class="faq-section section-padding">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-8 text-center">

            <span class="section-label">
                Frequently Asked Questions
            </span>

            <h2 class="section-title mb-3">
                Questions? We've got answers.
            </h2>

            <p class="text-secondary mb-5">
                Find answers to common questions about DAMCOM's
                access control, parking management and security
                automation solutions.
            </p>

        </div>

    </div>


    <div class="row justify-content-center">

        <div class="col-lg-9">

            <div class="accordion damcom-accordion" id="faqAccordion">

                @php

                    $faqs = [

                        [
                            'question' => 'What services does DAMCOM provide?',
                            'answer' => 'DAMCOM provides access control, parking management, visitor management, ANPR, estate automation, security systems, installation, integration and maintenance services for residential, commercial and institutional facilities.'
                        ],

                        [
                            'question' => 'Does DAMCOM install boom barriers?',
                            'answer' => 'Yes. DAMCOM supplies, installs and configures automated boom barrier systems for estates, offices, parking facilities and commercial properties.'
                        ],

                        [
                            'question' => 'Does DAMCOM install turnstiles?',
                            'answer' => 'Yes. We provide full-height turnstiles, tripod turnstiles and other pedestrian access control solutions depending on the requirements of the facility.'
                        ],

                        [
                            'question' => 'Can DAMCOM integrate with an existing visitor management system?',
                            'answer' => 'Where technically compatible, DAMCOM can integrate access control equipment with existing visitor management and security systems. Our technical team can assess your current setup before recommending an integration approach.'
                        ],

                        [
                            'question' => 'Does DAMCOM provide parking management solutions?',
                            'answer' => 'Yes. Our parking solutions can include boom barriers, ANPR, vehicle identification, parking entry and exit management and other parking control technologies.'
                        ],

                        [
                            'question' => 'Does DAMCOM provide maintenance services?',
                            'answer' => 'Yes. DAMCOM provides maintenance and technical support for installed systems. Maintenance requirements and service agreements can be discussed based on the specific project.'
                        ],

                        [
                            'question' => 'How much does an access control system cost?',
                            'answer' => 'The cost depends on the type of equipment, number of access points, installation requirements and level of integration required. Contact DAMCOM for a project assessment and quotation.'
                        ],

                        [
                            'question' => 'How do I request a quotation?',
                            'answer' => 'You can contact DAMCOM through the website enquiry form, phone, email or WhatsApp. For larger projects, we recommend booking a site survey so our team can understand your requirements before preparing a quote.'
                        ],

                        [
                            'question' => 'What happens after I contact DAMCOM?',
                            'answer' => 'Our team will review your requirements and contact you to discuss the project. Depending on the solution required, we may recommend a site survey, system assessment or consultation before providing a proposal.'
                        ],

                    ];

                @endphp


                @foreach ($faqs as $index => $faq)

                    @php

                        $number = $index + 1;

                        $headingId = 'faqHeading' . $number;

                        $collapseId = 'faq' . $number;

                    @endphp


                    <div class="accordion-item">

                        <h2
                            class="accordion-header"
                            id="{{ $headingId }}"
                        >

                            <button
                                class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#{{ $collapseId }}"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-controls="{{ $collapseId }}"
                            >

                                {{ $faq['question'] }}

                            </button>

                        </h2>


                        <div
                            id="{{ $collapseId }}"
                            class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                            aria-labelledby="{{ $headingId }}"
                            data-bs-parent="#faqAccordion"
                        >

                            <div class="accordion-body">

                                {{ $faq['answer'] }}

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</div>


</section>

{{-- =========================================================
CTA / REQUEST QUOTE
========================================================= --}}

<section id="quote" class="section-padding bg-dark text-white">


<div class="container text-center">

    <span class="section-label">
        Let's Work Together
    </span>

    <h2 class="display-5 fw-bold mb-4">
        Need a smarter way to manage access?
    </h2>

    <p class="lead text-white-50 mb-4">
        Talk to DAMCOM about your access control,
        parking or security automation requirements.
    </p>

    <a href="{{ url('/contact') }}" class="btn btn-damcom">
        REQUEST A SITE SURVEY
    </a>

</div>


</section>

@endsection
