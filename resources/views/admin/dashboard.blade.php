
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>DAMCOM Admin Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f6f8;
        }

        .admin-sidebar {
            width: 250px;
            min-height: 100vh;
            background: #111111;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            padding: 25px 15px;
        }

        .admin-logo {
            padding: 10px 15px 30px;
            border-bottom: 1px solid #333;
            margin-bottom: 25px;
        }

        .admin-logo img {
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
            transition: 0.2s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #262626;
            color: #ffffff;
        }

        .admin-main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .admin-navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e5e5;
            padding: 18px 30px;
        }

        .admin-content {
            padding: 30px;
        }

        .stat-card {
            background: #ffffff;
            border: 0;
            border-radius: 14px;
            padding: 25px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #777;
            font-size: 14px;
        }

        .dashboard-card {
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
            border: 0;
        }

        .table th {
            font-size: 13px;
            color: #666;
            font-weight: 600;
        }

        .table td {
            vertical-align: middle;
        }

        @media (max-width: 991px) {

            .admin-sidebar {
                width: 220px;
            }

            .admin-main {
                margin-left: 220px;
            }

        }

        @media (max-width: 767px) {

            .admin-sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .admin-main {
                margin-left: 0;
            }

        }

    </style>

</head>

<body>

    <!-- SIDEBAR -->

    <aside class="admin-sidebar">

        <div class="admin-logo">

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
                class="sidebar-link active"
            >

                <i class="bi bi-grid"></i>

                Dashboard

            </a>


       <a href="{{ route('admin.enquiries.index') }}" class="sidebar-link">
    <i class="bi bi-envelope"></i>
    Enquiries
</a>


            <a href="{{ route('admin.products.index') }}" class="sidebar-link">

    <i class="bi bi-box-seam"></i>

    Products

</a>

            <a href="#" class="sidebar-link">

                <i class="bi bi-building"></i>

                Projects

            </a>


            <a href="{{ route('home') }}" class="sidebar-link">

                <i class="bi bi-globe"></i>

                View Website

            </a>

        </nav>


        <div class="mt-4">

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button
                    type="submit"
                    class="sidebar-link border-0 bg-transparent w-100 text-start"
                >

                    <i class="bi bi-box-arrow-right"></i>

                    Logout

                </button>

            </form>

        </div>

    </aside>


    <!-- MAIN -->

    <div class="admin-main">


        <!-- TOP NAVBAR -->

        <header class="admin-navbar">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="fw-bold mb-1">
                        Dashboard
                    </h5>

                    <small class="text-muted">
                        DAMCOM Administration
                    </small>

                </div>


                <div class="text-end">

                    <div class="fw-semibold">
                        {{ Auth::user()->name }}
                    </div>

                    <small class="text-muted">
                        Administrator
                    </small>

                </div>

            </div>

        </header>


        <!-- CONTENT -->

        <main class="admin-content">


            <div class="mb-4">

                <h2 class="fw-bold">
                    Welcome back, {{ Auth::user()->name }}
                </h2>

                <p class="text-muted mb-0">
                    Here's what's happening with your DAMCOM website.
                </p>

            </div>


            <!-- STATISTICS -->

            <div class="row g-4 mb-5">


                <div class="col-md-4">

                    <div class="stat-card">

                        <div class="stat-icon">

                            <i class="bi bi-envelope"></i>

                        </div>

                        <div class="stat-number">
                            {{ $totalEnquiries }}
                        </div>

                        <div class="stat-label">
                            Total Enquiries
                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="stat-card">

                        <div class="stat-icon">

                            <i class="bi bi-calendar-event"></i>

                        </div>

                        <div class="stat-number">
                            {{ $todayEnquiries }}
                        </div>

                        <div class="stat-label">
                            Enquiries Today
                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="stat-card">

                        <div class="stat-icon">

                            <i class="bi bi-shield-check"></i>

                        </div>

                        <div class="stat-number">
                            24/7
                        </div>

                        <div class="stat-label">
                            Technical Support
                        </div>

                    </div>

                </div>

            </div>


            <!-- LATEST ENQUIRIES -->

            <div class="dashboard-card">

                <div class="p-4 border-bottom">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h5 class="fw-bold mb-1">
                                Recent Enquiries
                            </h5>

                            <small class="text-muted">
                                Latest requests submitted through the website
                            </small>

                        </div>

                        <a href="#" class="btn btn-dark btn-sm">
                            View All
                        </a>

                    </div>

                </div>


                <div class="table-responsive">

                    <table class="table mb-0">

                        <thead>

                            <tr>

                                <th class="px-4 py-3">
                                    Name
                                </th>

                                <th class="py-3">
                                    Email
                                </th>

                                <th class="py-3">
                                    Subject
                                </th>

                                <th class="py-3">
                                    Date
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($latestEnquiries as $enquiry)

                                <tr>

                                    <td class="px-4 py-3 fw-semibold">

                                        {{ $enquiry->name }}

                                    </td>

                                    <td>

                                        {{ $enquiry->email }}

                                    </td>

                                    <td>

                                        {{ $enquiry->subject ?? 'General Enquiry' }}

                                    </td>

                                    <td>

                                        {{ $enquiry->created_at->format('d M Y') }}

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="4"
                                        class="text-center py-5 text-muted"
                                    >

                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                                        No enquiries yet.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


        </main>

    </div>


    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>

