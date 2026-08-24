<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Project | DAMCOM Admin</title>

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
        }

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
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #262626;
            color: #fff;
        }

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

        .form-card {
            background: #fff;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .05);
        }

        .form-label {
            font-weight: 600;
        }

        .image-preview {
            width: 100%;
            max-width: 500px;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            background: #f1f1f1;
            display: none;
        }
    </style>
</head>

<body>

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

        <a
            href="{{ route('admin.dashboard') }}"
            class="sidebar-link"
        >
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <a
            href="{{ route('admin.enquiries.index') }}"
            class="sidebar-link"
        >
            <i class="bi bi-envelope"></i>
            Enquiries
        </a>

        <a
            href="{{ route('admin.products.index') }}"
            class="sidebar-link"
        >
            <i class="bi bi-box-seam"></i>
            Products
        </a>

        <a
            href="{{ route('admin.projects.index') }}"
            class="sidebar-link active"
        >
            <i class="bi bi-building"></i>
            Projects
        </a>

        <a
            href="{{ route('home') }}"
            class="sidebar-link"
        >
            <i class="bi bi-globe"></i>
            View Website
        </a>

    </nav>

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


<div class="main">

    <header class="topbar">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h5 class="fw-bold mb-1">
                    Add Project
                </h5>

                <small class="text-muted">
                    Add a new DAMCOM project
                </small>

            </div>

            <div>
                {{ Auth::user()->name }}
            </div>

        </div>

    </header>


    <main class="content">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">
                    Add Project
                </h2>

                <p class="text-muted mb-0">
                    Add a project that will appear on the DAMCOM website.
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


        @if ($errors->any())

            <div class="alert alert-danger">

                <strong>Please correct the following:</strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <div class="form-card">

            <form
                action="{{ route('admin.projects.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf


                <div class="row g-4">

                    {{-- Project Name --}}

                    <div class="col-md-6">

                        <label
                            for="name"
                            class="form-label"
                        >
                            Project Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="e.g. Medina Estate"
                            required
                        >

                    </div>


                    {{-- Location --}}

                    <div class="col-md-6">

                        <label
                            for="location"
                            class="form-label"
                        >
                            Location
                        </label>

                        <input
                            type="text"
                            name="location"
                            id="location"
                            class="form-control"
                            value="{{ old('location') }}"
                            placeholder="e.g. Lagos, Nigeria"
                        >

                    </div>


                    {{-- Category --}}

                    <div class="col-md-6">

                        <label
                            for="category"
                            class="form-label"
                        >
                            Category
                        </label>

                        <input
                            type="text"
                            name="category"
                            id="category"
                            class="form-control"
                            value="{{ old('category') }}"
                            placeholder="e.g. Estate Access Control"
                        >

                    </div>


                    {{-- Image --}}

                    <div class="col-md-6">

                        <label
                            for="image"
                            class="form-label"
                        >
                            Project Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-muted">
                            JPG, JPEG, PNG or WEBP. Maximum 5MB.
                        </small>

                    </div>


                    {{-- Image Preview --}}

                    <div class="col-12">

                        <img
                            id="imagePreview"
                            class="image-preview"
                            alt="Project image preview"
                        >

                    </div>


                    {{-- Description --}}

                    <div class="col-12">

                        <label
                            for="description"
                            class="form-label"
                        >
                            Project Description
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="6"
                            class="form-control"
                            placeholder="Describe the project, solution installed and outcome..."
                        >{{ old('description') }}</textarea>

                    </div>


                    {{-- Featured --}}

                    <div class="col-12">

                        <div class="form-check">

                            <input
                                type="checkbox"
                                name="featured"
                                value="1"
                                class="form-check-input"
                                id="featured"
                                {{ old('featured') ? 'checked' : '' }}
                            >

                            <label
                                class="form-check-label"
                                for="featured"
                            >
                                Mark this project as featured
                            </label>

                        </div>

                    </div>


                    {{-- Buttons --}}

                    <div class="col-12">

                        <hr>

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-dark"
                            >
                                <i class="bi bi-check-lg me-1"></i>
                                Save Project
                            </button>

                            <a
                                href="{{ route('admin.projects.index') }}"
                                class="btn btn-outline-secondary"
                            >
                                Cancel
                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </main>

</div>


<script>

    document
        .getElementById('image')
        .addEventListener('change', function(event) {

            const file = event.target.files[0];

            const preview = document.getElementById('imagePreview');

            if (file) {

                const reader = new FileReader();

                reader.onload = function(e) {

                    preview.src = e.target.result;
                    preview.style.display = 'block';

                };

                reader.readAsDataURL(file);

            } else {

                preview.src = '';
                preview.style.display = 'none';

            }

        });

</script>

</body>

</html>