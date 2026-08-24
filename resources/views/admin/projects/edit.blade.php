<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Project | DAMCOM Admin</title>

    {{-- Bootstrap --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Bootstrap Icons --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

        body {
            background: #f5f6f8;
            font-family: Inter, Arial, sans-serif;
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
        }

        .sidebar-logo {
            padding: 10px 15px 25px;
            border-bottom: 1px solid #333;
            margin-bottom: 25px;
        }

        .sidebar-logo img {
            max-width: 150px;
            height: auto;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #bdbdbd;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: .2s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #262626;
            color: #fff;
        }

        .sidebar-link i {
            font-size: 18px;
        }

        /* =====================================================
           MAIN
        ===================================================== */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* =====================================================
           TOPBAR
        ===================================================== */

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
            padding: 18px 30px;
        }

        /* =====================================================
           CONTENT
        ===================================================== */

        .content {
            padding: 30px;
        }

        /* =====================================================
           FORM CARD
        ===================================================== */

        .form-card {
            background: #fff;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .05);
        }

        .form-label {
            font-weight: 600;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 11px 14px;
            border: 1px solid #ddd;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #111;
            box-shadow: 0 0 0 .15rem rgba(0, 0, 0, .08);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        /* =====================================================
           CURRENT IMAGE
        ===================================================== */

        .current-image {
            width: 100%;
            max-width: 500px;
            height: 280px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e5e5e5;
        }

        .image-preview-box {
            background: #f8f8f8;
            border-radius: 12px;
            padding: 15px;
        }

        /* =====================================================
           BUTTONS
        ===================================================== */

        .btn-dark {
            padding: 10px 22px;
            border-radius: 8px;
        }

        .btn-outline-dark {
            padding: 10px 22px;
            border-radius: 8px;
        }

        /* =====================================================
           MOBILE
        ===================================================== */

        @media (max-width: 991px) {

            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
            }

        }

        @media (max-width: 767px) {

            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 20px;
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

            Dashboard

        </a>


        {{-- Enquiries --}}

        <a
            href="{{ route('admin.enquiries.index') }}"
            class="sidebar-link"
        >

            <i class="bi bi-envelope"></i>

            Enquiries

        </a>


        {{-- Products --}}

        <a
            href="{{ route('admin.products.index') }}"
            class="sidebar-link"
        >

            <i class="bi bi-box-seam"></i>

            Products

        </a>


        {{-- Projects --}}

        <a
            href="{{ route('admin.projects.index') }}"
            class="sidebar-link active"
        >

            <i class="bi bi-buildings"></i>

            Projects

        </a>


        {{-- View Website --}}

        <a
            href="{{ route('home') }}"
            class="sidebar-link"
        >

            <i class="bi bi-globe"></i>

            View Website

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
            class="sidebar-link border-0 bg-transparent w-100 text-start"
        >

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </button>

    </form>

</aside>



{{-- =========================================================
MAIN
========================================================= --}}

<div class="main">


    {{-- =====================================================
    TOPBAR
    ===================================================== --}}

    <header class="topbar">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h5 class="fw-bold mb-1">
                    Edit Project
                </h5>

                <small class="text-muted">
                    Update project information and images
                </small>

            </div>


            <div>

                {{ Auth::user()->name }}

            </div>

        </div>

    </header>



    {{-- =====================================================
    CONTENT
    ===================================================== --}}

    <main class="content">


        {{-- Validation Errors --}}

        @if ($errors->any())

            <div class="alert alert-danger">

                <strong>
                    Please correct the following errors:
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif



        {{-- Success Message --}}

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif



        {{-- =================================================
        PAGE HEADER
        ================================================= --}}

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">
                    Edit Project
                </h2>

                <p class="text-muted mb-0">
                    Update the details for {{ $project->name }}.
                </p>

            </div>


            <a
                href="{{ route('admin.projects.index') }}"
                class="btn btn-outline-dark"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Back to Projects

            </a>

        </div>



        {{-- =================================================
        FORM
        ================================================= --}}

        <div class="form-card">


            <form
                action="{{ route('admin.projects.update', $project) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                @method('PUT')



                {{-- PROJECT NAME --}}

                <div class="mb-4">

                    <label
                        for="name"
                        class="form-label"
                    >
                        Project Name
                    </label>


                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $project->name) }}"
                        placeholder="Enter project name"
                        required
                    >


                    @error('name')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                </div>



                {{-- LOCATION + CATEGORY --}}

                <div class="row">


                    {{-- LOCATION --}}

                    <div class="col-md-6 mb-4">

                        <label
                            for="location"
                            class="form-label"
                        >
                            Location
                        </label>


                        <input
                            type="text"
                            id="location"
                            name="location"
                            class="form-control @error('location') is-invalid @enderror"
                            value="{{ old('location', $project->location) }}"
                            placeholder="e.g. Lagos, Nigeria"
                        >


                        @error('location')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- CATEGORY --}}

                    <div class="col-md-6 mb-4">

                        <label
                            for="category"
                            class="form-label"
                        >
                            Category
                        </label>


                        <input
                            type="text"
                            id="category"
                            name="category"
                            class="form-control @error('category') is-invalid @enderror"
                            value="{{ old('category', $project->category) }}"
                            placeholder="e.g. Estate Access Control"
                        >


                        @error('category')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>



                {{-- DESCRIPTION --}}

                <div class="mb-4">

                    <label
                        for="description"
                        class="form-label"
                    >
                        Description
                    </label>


                    <textarea
                        id="description"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Describe the project..."
                    >{{ old('description', $project->description) }}</textarea>


                    @error('description')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                </div>



                {{-- CURRENT IMAGE --}}

                <div class="mb-4">

                    <label class="form-label d-block">
                        Current Project Image
                    </label>


                    @if($project->image)

                        <div class="image-preview-box">

                            <img
                                src="{{ asset('images/projects/' . $project->image) }}"
                                alt="{{ $project->name }}"
                                class="current-image"
                            >

                            <div class="mt-2 text-muted small">

                                Current image:
                                {{ $project->image }}

                            </div>

                        </div>

                    @else

                        <div class="alert alert-light border">

                            <i class="bi bi-image me-1"></i>

                            No project image uploaded.

                        </div>

                    @endif

                </div>



                {{-- NEW IMAGE --}}

                <div class="mb-4">

                    <label
                        for="image"
                        class="form-label"
                    >
                        Replace Project Image
                    </label>


                    <input
                        type="file"
                        id="image"
                        name="image"
                        class="form-control @error('image') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp"
                    >


                    <small class="text-muted d-block mt-2">

                        Leave this empty if you want to keep the current image.

                        Maximum size: 5MB.

                    </small>


                    @error('image')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                </div>



                {{-- BUTTONS --}}

                <div class="d-flex gap-2 pt-3 border-top">


                    <button
                        type="submit"
                        class="btn btn-dark"
                    >

                        <i class="bi bi-check-lg me-1"></i>

                        Update Project

                    </button>


                    <a
                        href="{{ route('admin.projects.index') }}"
                        class="btn btn-outline-dark"
                    >

                        Cancel

                    </a>

                </div>


            </form>

        </div>


    </main>

</div>



{{-- Bootstrap JS --}}

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>

