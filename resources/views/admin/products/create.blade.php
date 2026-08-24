<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Add Product | DAMCOM Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Add Product
            </h2>

            <p class="text-muted mb-0">
                Add a new product to the DAMCOM website.
            </p>

        </div>

        <a
            href="{{ route('admin.products.index') }}"
            class="btn btn-outline-dark"
        >
            ← Back to Products
        </a>

    </div>


    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <form
                method="POST"
                action="{{ route('admin.products.store') }}"
                enctype="multipart/form-data"
            >

                @csrf


                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Product Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control"
                            placeholder="e.g. Boom Barrier"
                            required
                        >

                        @error('name')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Category
                        </label>

                        <input
                            type="text"
                            name="category"
                            value="{{ old('category') }}"
                            class="form-control"
                            placeholder="e.g. Access Control"
                            required
                        >

                        @error('category')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            class="form-control"
                            placeholder="Describe the product..."
                            required
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Product Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept="image/*"
                            required
                        >

                        <div class="form-text">
                            JPG, JPEG, PNG or WEBP. Maximum 2MB.
                        </div>

                        @error('image')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6 d-flex align-items-center">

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
                                class="form-check-label fw-semibold"
                                for="featured"
                            >
                                Featured Product
                            </label>

                        </div>

                    </div>

                </div>


                <hr class="my-4">


                <div class="d-flex justify-content-end gap-2">

                    <a
                        href="{{ route('admin.products.index') }}"
                        class="btn btn-light"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn btn-dark"
                    >
                        Add Product
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>

</html>