<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Product | DAMCOM Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            background: #f5f6f8;
            font-family: Arial, sans-serif;
        }

        .admin-wrapper {
            min-height: 100vh;
        }

        /* =====================================================
           SIDEBAR
        ===================================================== */

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #111827;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 15px;
        }

        .sidebar-logo {
            margin-bottom: 35px;
            padding: 0 15px;
        }

        .sidebar-logo img {
            width: 130px;
            height: auto;
            display: block;
            object-fit: contain;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #d1d5db;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #1f2937;
            color: #fff;
        }

        .sidebar-link i {
            font-size: 18px;
        }

        /* =====================================================
           MAIN CONTENT
        ===================================================== */

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        /* =====================================================
           CARDS
        ===================================================== */

        .card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        /* =====================================================
           FORM
        ===================================================== */

        .form-label {
            font-weight: 600;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #111827;
            box-shadow: 0 0 0 0.2rem rgba(17, 24, 39, 0.1);
        }

        /* =====================================================
           CURRENT IMAGE
        ===================================================== */

        .current-image {
            width: 100%;
            height: 300px;
            object-fit: contain;
            background: #f8f9fa;
            border-radius: 10px;
        }

        /* =====================================================
           UPDATE BUTTON
        ===================================================== */

        .btn-update {
            background: #111827;
            color: #fff;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
        }

        .btn-update:hover {
            background: #000;
            color: #fff;
        }

        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 768px) {

            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

        }

    </style>

</head>


<body>

<div class="admin-wrapper">


    {{-- =====================================================
       SIDEBAR
    ====================================================== --}}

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
                class="sidebar-link active"
            >

                <i class="bi bi-box-seam"></i>

                Products

            </a>


            {{-- Projects --}}

            <a
                href="{{ route('admin.projects.index') }}"
                class="sidebar-link"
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


        {{-- =================================================
           LOGOUT
        ================================================== --}}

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


    {{-- =====================================================
       MAIN CONTENT
    ====================================================== --}}

    <main class="main-content">


        {{-- =================================================
           HEADER
        ================================================== --}}

        <div class="page-header d-flex justify-content-between align-items-center">

            <div>

                <h1 class="fw-bold mb-1">
                    Edit Product
                </h1>

                <p class="text-muted mb-0">
                    Update the product information below.
                </p>

            </div>


            <a
                href="{{ route('admin.products.index') }}"
                class="btn btn-outline-secondary"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Back to Products

            </a>

        </div>


        {{-- =================================================
           VALIDATION ERRORS
        ================================================== --}}

        @if ($errors->any())

            <div class="alert alert-danger">

                <strong>
                    Please fix the following:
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


        {{-- =================================================
           SUCCESS MESSAGE
        ================================================== --}}

        @if (session('success'))

            <div class="alert alert-success">

                <i class="bi bi-check-circle me-2"></i>

                {{ session('success') }}

            </div>

        @endif


        <div class="row g-4">


            {{-- =================================================
               EDIT FORM
            ================================================== --}}

            <div class="col-lg-8">

                <div class="card">

                    <div class="card-body p-4">

                        <form
                            action="{{ route('admin.products.update', $product->id) }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            @csrf

                            @method('PUT')


                            {{-- PRODUCT NAME --}}

                            <div class="mb-4">

                                <label
                                    for="name"
                                    class="form-label"
                                >

                                    Product Name

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name', $product->name) }}"
                                    required
                                >

                            </div>


                            {{-- CATEGORY --}}

                            <div class="mb-4">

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
                                    class="form-control"
                                    value="{{ old('category', $product->category) }}"
                                >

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
                                    class="form-control"
                                    rows="6"
                                >{{ old('description', $product->description) }}</textarea>

                            </div>


                            {{-- IMAGE --}}

                            <div class="mb-4">

                                <label
                                    for="image"
                                    class="form-label"
                                >

                                    Replace Product Image

                                </label>


                                <input
                                    type="file"
                                    id="image"
                                    name="image"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >


                                <div class="form-text">

                                    JPG, JPEG, PNG or WEBP.
                                    Maximum 5MB.

                                </div>

                            </div>


                            {{-- FEATURED --}}

                            <div class="form-check mb-4">

                                <input
                                    type="checkbox"
                                    id="featured"
                                    name="featured"
                                    value="1"
                                    class="form-check-input"
                                    {{ old('featured', $product->featured) ? 'checked' : '' }}
                                >


                                <label
                                    for="featured"
                                    class="form-check-label"
                                >

                                    Show this product on the homepage

                                </label>

                            </div>


                            {{-- BUTTONS --}}

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-update"
                                >

                                    <i class="bi bi-check-lg me-1"></i>

                                    Update Product

                                </button>


                                <a
                                    href="{{ route('admin.products.index') }}"
                                    class="btn btn-outline-secondary"
                                >

                                    Cancel

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>


            {{-- =================================================
               CURRENT PRODUCT
            ================================================== --}}

            <div class="col-lg-4">

                <div class="card">

                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">
                            Current Product
                        </h5>


                        @if ($product->image)

                            <img
                                src="{{ asset('images/products/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="current-image mb-3"
                            >


                            <p class="small text-muted mb-0">

                                <strong>
                                    Image:
                                </strong>

                                {{ $product->image }}

                            </p>

                        @else

                            <div
                                class="current-image d-flex align-items-center justify-content-center"
                            >

                                <div class="text-center text-muted">

                                    <i class="bi bi-image fs-1"></i>

                                    <p class="mt-2 mb-0">
                                        No image uploaded
                                    </p>

                                </div>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- =================================================
                   PRODUCT DETAILS
                ================================================== --}}

                <div class="card mt-4">

                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">
                            Product Details
                        </h5>


                        <div class="mb-3">

                            <small class="text-muted">
                                Product ID
                            </small>

                            <div class="fw-semibold">
                                #{{ $product->id }}
                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                Created
                            </small>

                            <div class="fw-semibold">
                                {{ $product->created_at?->format('d M Y') }}
                            </div>

                        </div>


                        <div>

                            <small class="text-muted">
                                Last Updated
                            </small>

                            <div class="fw-semibold">
                                {{ $product->updated_at?->format('d M Y') }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

</body>

</html>

