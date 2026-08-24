
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Projects | DAMCOM Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

        body {
            background: #f5f6f8;
            font-family: Inter, Arial, sans-serif;
            color: #111;
        }

        /* =====================================================
           SIDEBAR
        ===================================================== */

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #111;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 15px;
            z-index: 1000;
        }

        .sidebar-logo {
            padding: 10px 15px 25px;
            border-bottom: 1px solid #333;
            margin-bottom: 25px;
        }

        .sidebar-logo img {
            display: block;
            width: auto;
            max-width: 150px;
            max-height: 55px;
            object-fit: contain;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            color: #bdbdbd;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all .2s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #262626;
            color: #fff;
        }

        .sidebar-link i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        /* =====================================================
           MAIN
        ===================================================== */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
            padding: 18px 30px;
        }

        .content {
            padding: 30px;
        }

        /* =====================================================
           PAGE HEADER
        ===================================================== */

        .page-title {
            font-weight: 700;
            letter-spacing: -.3px;
        }

        .btn-add-project {
            background: #111;
            color: #fff;
            border: 1px solid #111;
            padding: 10px 18px;
            border-radius: 8px;
        }

        .btn-add-project:hover {
            background: #262626;
            color: #fff;
            border-color: #262626;
        }

        /* =====================================================
           PROJECT CARD
        ===================================================== */

        .project-card {
            background: #fff;
            border: 0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .05);
            height: 100%;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .project-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .project-image-wrapper {
            position: relative;
            width: 100%;
            height: 220px;
            background: #f1f1f1;
            overflow: hidden;
        }

        .project-image {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .project-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            background: #f1f1f1;
        }

        .featured-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #111;
            color: #fff;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .project-body {
            padding: 20px;
        }

        .project-category {
            font-size: 12px;
            text-transform: uppercase;
            color: #777;
            font-weight: 600;
            letter-spacing: .5px;
            margin-bottom: 5px;
        }

        .project-location {
            color: #777;
            font-size: 13px;
        }

        .project-description {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        /* =====================================================
           BUTTONS
        ===================================================== */

        .project-action {
            min-width: 75px;
        }

        /* =====================================================
           EMPTY STATE
        ===================================================== */

        .empty-state {
            background: #fff;
            border-radius: 14px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .05);
        }

        /* =====================================================
           ALERT
        ===================================================== */

        .alert {
            border-radius: 10px;
        }

        /* =====================================================
           PAGINATION
        ===================================================== */

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: #111;
        }

        .pagination .active .page-link {
            background: #111;
            border-color: #111;
            color: #fff;
        }

        /* =====================================================
           MOBILE
        ===================================================== */

        @media (max-width: 992px) {

            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
            }

        }

        @media (max-width: 768px) {

            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 15px;
            }

            .sidebar-logo {
                margin-bottom: 15px;
                padding-bottom: 15px;
            }

            .sidebar-logo img {
                max-width: 130px;
                max-height: 45px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 15px 20px;
            }

            .content {
                padding: 20px;
            }

            .page-header {
                align-items: flex-start !important;
                gap: 15px;
                flex-direction: column;
            }

            .project-image-wrapper {
                height: 230px;
            }

        }

    </style>

</head>


<body>


{{-- =========================================================
SIDEBAR
========================================================= --}}

<aside class="sidebar">

    <div class="sidebar-logo">

        <a href="{{ route('home') }}">

            <img
                src="{{ asset('images/logo/damcom-logo.png') }}"
                alt="DAMCOM Logo"
            >

        </a>

    </div>


    <nav>

        {{-- Dashboard --}}
        <a
            href="{{ route('admin.dashboard') }}"
            class="sidebar-link"
        >

            <i class="bi bi-grid"></i>

            <span>
                Dashboard
            </span>

        </a>


        {{-- Enquiries --}}
        <a
            href="{{ route('admin.enquiries.index') }}"
            class="sidebar-link"
        >

            <i class="bi bi-envelope"></i>

            <span>
                Enquiries
            </span>

        </a>


        {{-- Products --}}
        <a
            href="{{ route('admin.products.index') }}"
            class="sidebar-link"
        >

            <i class="bi bi-box-seam"></i>

            <span>
                Products
            </span>

        </a>


        {{-- Projects --}}
        <a
            href="{{ route('admin.projects.index') }}"
            class="sidebar-link active"
        >

            <i class="bi bi-buildings"></i>

            <span>
                Projects
            </span>

        </a>


        {{-- View Website --}}
        <a
            href="{{ route('home') }}"
            class="sidebar-link"
        >

            <i class="bi bi-globe"></i>

            <span>
                View Website
            </span>

        </a>

    </nav>


    {{-- Logout --}}
    <form
        method="POST"
        action="{{ route('logout') }}"
        class="mt-4"
    >

        @csrf

        <button
            type="submit"
            class="sidebar-link border-0 bg-transparent text-start"
        >

            <i class="bi bi-box-arrow-right"></i>

            <span>
                Logout
            </span>

        </button>

    </form>

</aside>



{{-- =========================================================
MAIN
========================================================= --}}

<div class="main">


    {{-- =====================================================
       TOPBAR
    ====================================================== --}}

    <header class="topbar">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h5 class="fw-bold mb-1">
                    Projects
                </h5>

                <small class="text-muted">
                    Manage DAMCOM projects and installations
                </small>

            </div>


            <div class="text-muted">

                {{ Auth::user()->name }}

            </div>

        </div>

    </header>



    {{-- =====================================================
       CONTENT
    ====================================================== --}}

    <main class="content">


        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))

            <div
                class="alert alert-success alert-dismissible fade show"
                role="alert"
            >

                <i class="bi bi-check-circle me-2"></i>

                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>

            </div>

        @endif



        {{-- ERROR MESSAGE --}}

        @if(session('error'))

            <div
                class="alert alert-danger alert-dismissible fade show"
                role="alert"
            >

                <i class="bi bi-exclamation-triangle me-2"></i>

                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>

            </div>

        @endif



        {{-- PAGE HEADER --}}

        <div class="page-header d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="page-title mb-1">
                    Projects
                </h2>

                <p class="text-muted mb-0">
                    Add and manage projects displayed on the website.
                </p>

            </div>


            <a
                href="{{ route('admin.projects.create') }}"
                class="btn btn-add-project"
            >

                <i class="bi bi-plus-lg me-1"></i>

                Add Project

            </a>

        </div>



        {{-- =================================================
           PROJECT GRID
        ================================================== --}}

        <div class="row g-4">


            @forelse($projects as $project)

                <div class="col-12 col-md-6 col-lg-4">


                    <div class="project-card">


                        {{-- IMAGE --}}

                        <div class="project-image-wrapper">

                            @if($project->image)

                                <img
                                    src="{{ asset('images/projects/' . $project->image) }}"
                                    alt="{{ $project->name }}"
                                    class="project-image"
                                    loading="lazy"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <div
                                    class="project-placeholder"
                                    style="display: none;"
                                >

                                    <div class="text-center">

                                        <i class="bi bi-image fs-1"></i>

                                        <div class="small mt-2">
                                            Image unavailable
                                        </div>

                                    </div>

                                </div>

                            @else

                                <div class="project-placeholder">

                                    <div class="text-center">

                                        <i class="bi bi-buildings fs-1"></i>

                                        <div class="small mt-2">
                                            No image uploaded
                                        </div>

                                    </div>

                                </div>

                            @endif


                            {{-- FEATURED --}}

                            @if($project->featured)

                                <span class="featured-badge">

                                    <i class="bi bi-star-fill me-1"></i>

                                    Featured

                                </span>

                            @endif

                        </div>



                        {{-- =================================================
                           PROJECT BODY
                        ================================================== --}}

                        <div class="project-body">


                            {{-- CATEGORY --}}

                            @if($project->category)

                                <div class="project-category">

                                    {{ $project->category }}

                                </div>

                            @endif


                            {{-- PROJECT NAME --}}

                            <h5 class="fw-bold mb-2">

                                {{ $project->name }}

                            </h5>



                            {{-- LOCATION --}}

                            @if($project->location)

                                <div class="project-location mb-2">

                                    <i class="bi bi-geo-alt me-1"></i>

                                    {{ $project->location }}

                                </div>

                            @endif



                            {{-- DESCRIPTION --}}

                            @if($project->description)

                                <p class="project-description mb-3">

                                    {{ Str::limit($project->description, 100) }}

                                </p>

                            @else

                                <p class="project-description mb-3 text-muted">

                                    No description provided.

                                </p>

                            @endif



                            {{-- ACTIONS --}}

                            <div class="d-flex gap-2 flex-wrap">


                                {{-- EDIT --}}

                                <a
                                    href="{{ route('admin.projects.edit', $project) }}"
                                    class="btn btn-outline-dark btn-sm project-action"
                                >

                                    <i class="bi bi-pencil me-1"></i>

                                    Edit

                                </a>



                                {{-- DELETE --}}

                                <form
                                    action="{{ route('admin.projects.destroy', $project) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this project? This action cannot be undone.');"
                                >

                                    @csrf

                                    @method('DELETE')


                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm project-action"
                                    >

                                        <i class="bi bi-trash me-1"></i>

                                        Delete

                                    </button>

                                </form>

                            </div>


                        </div>


                    </div>


                </div>


            @empty


                {{-- =================================================
                   EMPTY STATE
                ================================================== --}}

                <div class="col-12">

                    <div class="empty-state">

                        <i class="bi bi-buildings fs-1 text-muted"></i>


                        <h4 class="mt-3">
                            No Projects Yet
                        </h4>


                        <p class="text-muted mb-4">
                            Start by adding your first DAMCOM project.
                        </p>


                        <a
                            href="{{ route('admin.projects.create') }}"
                            class="btn btn-dark"
                        >

                            <i class="bi bi-plus-lg me-1"></i>

                            Add First Project

                        </a>

                    </div>

                </div>

            @endforelse


        </div>



        {{-- =================================================
           PAGINATION
        ================================================== --}}

        @if($projects instanceof \Illuminate\Pagination\LengthAwarePaginator)

            <div class="d-flex justify-content-center mt-5">

                {{ $projects->links() }}

            </div>

        @endif


    </main>


</div>



<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>

