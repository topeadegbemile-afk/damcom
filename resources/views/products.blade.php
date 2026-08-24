@extends('layouts.website')

@section('title', 'Products | DAMCOM Access Control & Security Equipment')

@section('content')

{{-- PAGE HERO --}}
<section class="page-hero">

    <div class="container">

        <div class="row">

            <div class="col-lg-8">

                <span class="section-label">
                    DAMCOM PRODUCTS
                </span>

                <h1 class="display-4 fw-bold text-dark mb-4">
                    Equipment for smarter
                    <br>
                    access and security.
                </h1>

                <p class="lead text-secondary mb-0">
                    Explore DAMCOM's range of access control, parking
                    management and security automation equipment for
                    modern facilities.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- PRODUCTS --}}
<section class="products-section section-padding">

    <div class="container">

        @php

            $products = [

                [
                    'name' => 'Boom Barrier',
                    'image' => 'boom-barrier.jpeg',
                    'category' => 'Vehicle Access Control',
                    'description' => 'Automated vehicle access control for estates, offices, parking facilities and commercial properties.'
                ],

                [
                    'name' => 'Full-Height Turnstile',
                    'image' => 'full-height-turnstile.jpeg',
                    'category' => 'Pedestrian Access',
                    'description' => 'High-security pedestrian access control for controlled environments and restricted facilities.'
                ],

                [
                    'name' => 'Tripod Turnstile',
                    'image' => 'tripod-turnstile.jpeg',
                    'category' => 'Pedestrian Access',
                    'description' => 'Efficient pedestrian access management for offices, institutions and commercial facilities.'
                ],

                [
                    'name' => 'Swing Gate',
                    'image' => 'swing-gate.jpeg',
                    'category' => 'Gate Automation',
                    'description' => 'Automated pedestrian and vehicle gate solutions for secure entrances and controlled environments.'
                ],

                [
                    'name' => 'Speed Gate',
                    'image' => 'speed-gate.jpeg',
                    'category' => 'Pedestrian Access',
                    'description' => 'Fast and secure pedestrian access designed for high-traffic environments.'
                ],

                [
                    'name' => 'Pedestrian Gate',
                    'image' => 'pedestrian-gate.jpeg',
                    'category' => 'Pedestrian Access',
                    'description' => 'Secure pedestrian entry solutions for residential and commercial facilities.'
                ],

                [
                    'name' => 'Spike Barrier',
                    'image' => 'spike-barrier.jpeg',
                    'category' => 'Vehicle Control',
                    'description' => 'Vehicle control and directional access protection for secure facilities.'
                ],

                [
                    'name' => 'ANPR Camera',
                    'image' => 'anpr-camera.jpeg',
                    'category' => 'Vehicle Recognition',
                    'description' => 'Automatic number plate recognition technology for intelligent vehicle identification.'
                ],

                [
                    'name' => 'ANPR System',
                    'image' => 'anpr-system.jpeg',
                    'category' => 'Vehicle Recognition',
                    'description' => 'Complete vehicle recognition and automated access management solution.'
                ],

                [
                    'name' => 'TTLock',
                    'image' => 'ttlock.jpeg',
                    'category' => 'Smart Access',
                    'description' => 'Smart electronic access control for modern residential and commercial spaces.'
                ],

            ];

        @endphp


        <div class="row g-4">

            @foreach ($products as $product)

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                    <article class="product-card h-100">

                        <div class="product-image">

                            <img
                                src="{{ asset('images/products/' . $product['image']) }}"
                                alt="{{ $product['name'] }}"
                                loading="lazy"
                            >

                        </div>


                        <div class="product-content">

                            <span class="product-category">
                                {{ $product['category'] }}
                            </span>

                            <h3>
                                {{ $product['name'] }}
                            </h3>

                            <p>
                                {{ $product['description'] }}
                            </p>

                            <a
                                href="{{ url('/contact') }}"
                                class="product-link"
                            >
                                Enquire Now
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </article>

                </div>

            @endforeach

        </div>

    </div>

</section>


{{-- PRODUCT SOLUTIONS --}}
<section class="section-padding">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <span class="section-label">
                    MORE THAN EQUIPMENT
                </span>

                <h2 class="section-title mb-4">
                    The right equipment is only part of the solution.
                </h2>

                <p class="text-secondary mb-4">
                    DAMCOM helps you select the right equipment based on
                    your facility, traffic flow, access requirements and
                    security objectives.
                </p>

                <p class="text-secondary mb-4">
                    Our team can handle system design, equipment supply,
                    installation, configuration, integration and
                    ongoing maintenance.
                </p>

                <a href="{{ url('/solutions') }}" class="btn btn-damcom">
                    VIEW OUR SOLUTIONS
                </a>

            </div>


            <div class="col-lg-6">

                <div class="product-info-panel">

                    <div class="product-info-item">

                        <i class="bi bi-check-circle"></i>

                        <div>
                            <h4>Professional Installation</h4>

                            <p>
                                Proper installation and configuration
                                by a technical team.
                            </p>
                        </div>

                    </div>


                    <div class="product-info-item">

                        <i class="bi bi-check-circle"></i>

                        <div>
                            <h4>System Integration</h4>

                            <p>
                                Compatible technologies can be connected
                                into a unified solution.
                            </p>
                        </div>

                    </div>


                    <div class="product-info-item">

                        <i class="bi bi-check-circle"></i>

                        <div>
                            <h4>Technical Support</h4>

                            <p>
                                Support and maintenance after installation.
                            </p>
                        </div>

                    </div>


                    <div class="product-info-item">

                        <i class="bi bi-check-circle"></i>

                        <div>
                            <h4>Site Assessment</h4>

                            <p>
                                We assess your facility before recommending
                                the appropriate equipment.
                            </p>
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
            NEED EQUIPMENT?
        </span>

        <h2 class="display-5 fw-bold mb-4">
            Let's find the right solution for your facility.
        </h2>

        <p class="lead text-white-50 mb-4">
            Tell us what you need and our team can recommend
            the right equipment and system.
        </p>

        <a href="{{ url('/contact') }}" class="btn btn-damcom">
            ENQUIRE NOW
        </a>

    </div>

</section>

@endsection