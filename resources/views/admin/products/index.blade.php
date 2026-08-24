```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Products | DAMCOM Admin</title>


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


        /* SIDEBAR */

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
            border: none;
        }


        .sidebar-link:hover,
        .sidebar-link.active {
            background: #262626;
            color: #fff;
        }


        /* MAIN */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }


        /* TOPBAR */

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
            padding: 18px 30px;
        }


        /* CONTENT */

        .content {
            padding: 30px;
        }


        /* PRODUCT CARD */

        .product-card {
            background: #fff;
            border: 0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
            height: 100%;
        }


        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
            background: #f1f1f1;
        }


        .product-body {
            padding: 20px;
        }


        .product-category {
            font-size: 12px;
            text-transform: uppercase;
            color: #777;
            font-weight: 600;
            letter-spacing: .5px;
            margin-bottom: 5px;
        }


        .product-description {
            color: #777;
            font-size: 14px;
        }


        /* FILTER CARD */

        .filter-card {
            background: #fff;
            border: 0;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }


        .filter-card .form-control,
        .filter-card .form-select {
            min-height: 44px;
            border-radius: 8px;
        }


        .filter-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }


        /* PAGINATION */

        .pagination {
            margin-bottom: 0;
        }


        /* MOBILE */

        @media (max-width: 768px) {

            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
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


    {{-- TOPBAR --}}

    <header class="topbar">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h5 class="fw-bold mb-1">
                    Products
                </h5>

                <small class="text-muted">
                    Manage DAMCOM products and equipment
                </small>

            </div>


            <div>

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

            <div class="alert alert-success alert-dismissible fade show">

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

        @if(session('error'))

            <div class="alert alert-danger alert-dismissible fade show">

                <i class="bi bi-exclamation-circle me-2"></i>

                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                ></button>

            </div>

        @endif



        {{-- =================================================
        PAGE HEADER
        ================================================== --}}

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">
                    Products
                </h2>

                <p class="text-muted mb-0">
                    Add and manage products displayed on the website.
                </p>

            </div>


            <a
                href="{{ route('admin.products.create') }}"
                class="btn btn-dark"
            >

                <i class="bi bi-plus-lg me-1"></i>

                Add Product

            </a>

        </div>



        {{-- =================================================
        SEARCH & FILTER
        ================================================== --}}

        <div class="filter-card p-4 mb-4">

            <form
                method="GET"
                action="{{ route('admin.products.index') }}"
            >

                <div class="row g-3 align-items-end">


                    {{-- SEARCH --}}

                    <div class="col-lg-5">

                        <label
                            for="search"
                            class="filter-label"
                        >

                            Search Product

                        </label>


                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="bi bi-search"></i>

                            </span>


                            <input
                                type="text"
                                id="search"
                                name="search"
                                class="form-control"
                                placeholder="Search by product name..."
                                value="{{ request('search') }}"
                            >

                        </div>

                    </div>



                    {{-- CATEGORY --}}

                    <div class="col-lg-3">

                        <label
                            for="category"
                            class="filter-label"
                        >

                            Category

                        </label>


                        <select
                            id="category"
                            name="category"
                            class="form-select"
                        >

                            <option value="">
                                All Categories
                            </option>


                            @foreach($categories as $category)

                                <option
                                    value="{{ $category }}"
                                    {{ request('category') === $category ? 'selected' : '' }}
                                >

                                    {{ $category }}

                                </option>

                            @endforeach


                        </select>

                    </div>



                    {{-- FEATURED STATUS --}}

                    <div class="col-lg-2">

                        <label
                            for="featured"
                            class="filter-label"
                        >

                            Status

                        </label>


                        <select
                            id="featured"
                            name="featured"
                            class="form-select"
                        >

                            <option value="">
                                All Products
                            </option>


                            <option
                                value="1"
                                {{ request('featured') === '1' ? 'selected' : '' }}
                            >

                                Featured

                            </option>


                            <option
                                value="0"
                                {{ request('featured') === '0' ? 'selected' : '' }}
                            >

                                Not Featured

                            </option>

                        </select>

                    </div>



                    {{-- BUTTONS --}}

                    <div class="col-lg-2">

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-dark flex-grow-1"
                            >

                                <i class="bi bi-search me-1"></i>

                                Search

                            </button>


                            <a
                                href="{{ route('admin.products.index') }}"
                                class="btn btn-outline-secondary"
                                title="Clear filters"
                            >

                                <i class="bi bi-x-lg"></i>

                            </a>

                        </div>

                    </div>


                </div>

            </form>

        </div>



        {{-- =================================================
        ACTIVE FILTERS
        ================================================== --}}

        @if(request()->filled('search') ||
            request()->filled('category') ||
            request()->filled('featured'))

            <div class="mb-4">

                <small class="text-muted">

                    Showing filtered results

                    @if(request('search'))

                        for
                        <strong>
                            "{{ request('search') }}"
                        </strong>

                    @endif

                </small>

            </div>

        @endif



        {{-- =================================================
        PRODUCT GRID
        ================================================== --}}

        <div class="row g-4">


            @forelse($products as $product)


                <div class="col-md-6 col-lg-4">


                    <div class="product-card">


                        {{-- PRODUCT IMAGE --}}

                        @if($product->image)

                            <img
                                src="{{ asset('images/products/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="product-image"
                                loading="lazy"
                            >

                        @else

                            <div
                                class="product-image d-flex align-items-center justify-content-center"
                            >

                                <div class="text-center text-muted">

                                    <i class="bi bi-image fs-1"></i>

                                    <p class="mb-0 mt-2">
                                        No Image
                                    </p>

                                </div>

                            </div>

                        @endif



                        {{-- PRODUCT BODY --}}

                        <div class="product-body">


                            <div class="d-flex justify-content-between align-items-start mb-2">


                                <div>


                                    {{-- CATEGORY --}}

                                    @if($product->category)

                                        <div class="product-category">

                                            {{ $product->category }}

                                        </div>

                                    @endif


                                    {{-- NAME --}}

                                    <h5 class="fw-bold mb-1">

                                        {{ $product->name }}

                                    </h5>


                                </div>



                                {{-- FEATURED BADGE --}}

                                @if($product->featured)

                                    <span class="badge bg-dark">

                                        <i class="bi bi-star-fill me-1"></i>

                                        Featured

                                    </span>

                                @endif


                            </div>



                            {{-- DESCRIPTION --}}

                            <p class="product-description mb-3">

                                {{ Str::limit($product->description, 100) }}

                            </p>



                            {{-- ACTIONS --}}

                            <div class="d-flex gap-2">


                                {{-- EDIT --}}

                                <a
                                    href="{{ route('admin.products.edit', $product) }}"
                                    class="btn btn-outline-dark btn-sm"
                                >

                                    <i class="bi bi-pencil"></i>

                                    Edit

                                </a>



                                {{-- DELETE --}}

                                <form
                                    action="{{ route('admin.products.destroy', $product->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete {{ addslashes($product->name) }}? This action cannot be undone.');"
                                >

                                    @csrf

                                    @method('DELETE')


                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger"
                                    >

                                        <i class="bi bi-trash"></i>

                                        Delete

                                    </button>

                                </form>


                            </div>


                        </div>


                    </div>


                </div>


            @empty


                {{-- NO PRODUCTS --}}

                <div class="col-12">

                    <div class="bg-white rounded-4 p-5 text-center shadow-sm">


                        <i class="bi bi-box-seam fs-1 text-muted"></i>


                        @if(request()->filled('search') ||
                            request()->filled('category') ||
                            request()->filled('featured'))

                            <h4 class="mt-3">

                                No Matching Products

                            </h4>


                            <p class="text-muted">

                                No products match your current search or filters.

                            </p>


                            <a
                                href="{{ route('admin.products.index') }}"
                                class="btn btn-outline-dark"
                            >

                                Clear Filters

                            </a>

                        @else

                            <h4 class="mt-3">

                                No Products Yet

                            </h4>


                            <p class="text-muted">

                                Start by adding your first DAMCOM product.

                            </p>


                            <a
                                href="{{ route('admin.products.create') }}"
                                class="btn btn-dark"
                            >

                                Add First Product

                            </a>

                        @endif


                    </div>

                </div>


            @endforelse


        </div>



        {{-- =================================================
        PAGINATION
        ================================================== --}}

        @if($products->hasPages())

            <div class="mt-5 d-flex justify-content-center">

                {{ $products->links() }}

            </div>

        @endif


    </main>


</div>



{{-- BOOTSTRAP JS --}}

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>
```
