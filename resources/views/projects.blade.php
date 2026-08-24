@extends('layouts.website')

@section('title', 'Projects | DAMCOM Access Control & Security Solutions')

@section('content')

{{-- PAGE HERO --}}
<section class="page-hero">

    <div class="container">

        <div class="row">

            <div class="col-lg-8">

                <span class="section-label">
                    OUR PROJECTS
                </span>

                <h1 class="display-4 fw-bold text-dark mb-4">
                    Solutions we've
                    <br>
                    delivered.
                </h1>

                <p class="lead text-secondary mb-0">
                    Explore some of the access control, parking management
                    and security automation solutions delivered by DAMCOM
                    across different facilities.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- PROJECTS --}}
<section class="projects-section section-padding">

    <div class="container">

        @php

            $projects = [

                [
                    'name' => 'Medina Estate',
                    'location' => 'Lagos, Nigeria',
                    'category' => 'Estate Access Control',
                    'image' => 'medina-estate.jpeg',
                    'description' => 'Integrated vehicle and pedestrian access control solution designed to improve estate security and movement management.'
                ],

                [
                    'name' => 'Dora Estate',
                    'location' => 'Lagos, Nigeria',
                    'category' => 'Access Control',
                    'image' => 'dora-estate.jpeg',
                    'description' => 'Smart access control solution designed to improve resident and visitor management within the estate.'
                ],

                [
                    'name' => 'Citadel Views Estate',
                    'location' => 'Lagos, Nigeria',
                    'category' => 'Estate Security',
                    'image' => 'citadel-views.jpeg',
                    'description' => 'Boom barrier and pedestrian access control solution with ongoing technical and maintenance support.'
                ],

                [
                    'name' => 'Victory Estate',
                    'location' => 'Lagos, Nigeria',
                    'category' => 'Smart Access',
                    'image' => 'victory-estate.jpeg',
                    'description' => 'TTLock smart access control solution providing secure and convenient entry management.'
                ],

                [
                    'name' => 'Eagles Square',
                    'location' => 'Surulere, Lagos',
                    'category' => 'Parking Management',
                    'image' => 'eagles-square.jpeg',
                    'description' => 'Parking management solution designed to improve vehicle entry, exit and monitoring.'
                ],

            ];

        @endphp


        <div class="row g-4">

            @foreach ($projects as $project)

                <div class="col-12 col-md-6 col-lg-4">

                    <article class="project-card h-100">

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


                            <a
                                href="{{ url('/contact') }}"
                                class="project-link"
                            >
                                Discuss a Similar Project
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </article>

                </div>

            @endforeach

        </div>

    </div>

</section>


{{-- PROJECT DELIVERY --}}
<section class="about-dark-section section-padding">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <span class="section-label">
                    PROJECT DELIVERY
                </span>

                <h2 class="section-title text-white mb-4">
                    From site assessment to reliable operation.
                </h2>

                <p class="text-white-50 mb-4">
                    Every project begins with understanding the facility,
                    its security requirements, traffic patterns and
                    operational objectives.
                </p>

                <p class="text-white-50 mb-0">
                    We then recommend, supply, install and configure
                    the appropriate systems, with support available
                    after deployment.
                </p>

            </div>


            <div class="col-lg-6">

                <div class="row g-4">

                    <div class="col-6">

                        <div class="project-process-card">

                            <span>01</span>

                            <h4>
                                Site Assessment
                            </h4>

                            <p>
                                Understand the facility and requirements.
                            </p>

                        </div>

                    </div>


                    <div class="col-6">

                        <div class="project-process-card">

                            <span>02</span>

                            <h4>
                                System Design
                            </h4>

                            <p>
                                Develop the right technical solution.
                            </p>

                        </div>

                    </div>


                    <div class="col-6">

                        <div class="project-process-card">

                            <span>03</span>

                            <h4>
                                Installation
                            </h4>

                            <p>
                                Install and configure the equipment.
                            </p>

                        </div>

                    </div>


                    <div class="col-6">

                        <div class="project-process-card">

                            <span>04</span>

                            <h4>
                                Support
                            </h4>

                            <p>
                                Maintain and support the system.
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
            HAVE A PROJECT?
        </span>

        <h2 class="display-5 fw-bold mb-4">
            Let's build the right solution for your facility.
        </h2>

        <p class="lead text-white-50 mb-4">
            Tell us about your project and our team will help
            you determine the right approach.
        </p>

        <a
            href="{{ url('/contact') }}"
            class="btn btn-damcom"
        >
            START YOUR PROJECT
        </a>

    </div>

</section>

@endsection