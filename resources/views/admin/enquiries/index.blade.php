```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiries | DAMCOM Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            background:#f5f6f8;
            font-family:Inter,Arial,sans-serif;
        }

        .sidebar{
            width:250px;
            min-height:100vh;
            background:#111;
            position:fixed;
            left:0;
            top:0;
            padding:25px 15px;
        }

        .sidebar-logo{
            padding:10px 15px 25px;
            border-bottom:1px solid #333;
            margin-bottom:25px;
        }

        .sidebar-logo img{
            max-width:150px;
        }

        .sidebar-link{
            display:flex;
            align-items:center;
            gap:12px;
            color:#bdbdbd;
            text-decoration:none;
            padding:13px 15px;
            border-radius:8px;
            margin-bottom:5px;
        }

        .sidebar-link:hover,
        .sidebar-link.active{
            background:#262626;
            color:#fff;
        }

        .main{
            margin-left:250px;
            min-height:100vh;
        }

        .topbar{
            background:#fff;
            border-bottom:1px solid #e5e5e5;
            padding:18px 30px;
        }

        .content{
            padding:30px;
        }

        .filter-card,
        .table-card{
            background:#fff;
            border-radius:14px;
            box-shadow:0 3px 15px rgba(0,0,0,.05);
            border:none;
        }

        .badge-unread{
            background:#111;
        }

        .badge-read{
            background:#6c757d;
        }
    </style>

</head>

<body>

<aside class="sidebar">

    <div class="sidebar-logo">
        <a href="{{ route('home') }}">
            <img src="{{ asset('images/logo/damcom-logo.png') }}" alt="DAMCOM">
        </a>
    </div>

    <nav>

        <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <a href="{{ route('admin.enquiries.index') }}" class="sidebar-link active">
            <i class="bi bi-envelope"></i>
            Enquiries
        </a>

        <a href="{{ route('admin.products.index') }}" class="sidebar-link">
            <i class="bi bi-box-seam"></i>
            Products
        </a>

        <a href="{{ route('home') }}" class="sidebar-link">
            <i class="bi bi-globe"></i>
            View Website
        </a>

    </nav>

    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf

        <button class="sidebar-link border-0 bg-transparent w-100 text-start">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </button>
    </form>

</aside>

<div class="main">

<header class="topbar">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h5 class="fw-bold mb-1">Enquiries</h5>
            <small class="text-muted">Manage customer enquiries</small>
        </div>

        <div>{{ Auth::user()->name }}</div>

    </div>

</header>

<main class="content">

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="mb-4">

    <h2 class="fw-bold mb-1">Customer Enquiries</h2>

    <p class="text-muted mb-0">
        View and manage enquiries submitted through the DAMCOM website.
    </p>

</div>

<div class="filter-card p-4 mb-4">

<form method="GET" action="{{ route('admin.enquiries.index') }}">

<div class="row g-3 align-items-end">

<div class="col-lg-5">

<label class="form-label fw-semibold">Search</label>

<input
type="text"
name="search"
class="form-control"
placeholder="Search by name, email or phone..."
value="{{ request('search') }}"
>

</div>

<div class="col-lg-3">

<label class="form-label fw-semibold">Service</label>

<select name="service" class="form-select">

<option value="">All Services</option>

@foreach($services as $service)

<option value="{{ $service }}"
{{ request('service')==$service?'selected':'' }}>
{{ $service }}
</option>

@endforeach

</select>

</div>

<div class="col-lg-2">

<label class="form-label fw-semibold">Status</label>

<select name="status" class="form-select">

<option value="">All</option>

<option value="unread"
{{ request('status')=='unread'?'selected':'' }}>
Unread
</option>

<option value="read"
{{ request('status')=='read'?'selected':'' }}>
Read
</option>

</select>

</div>

<div class="col-lg-2 d-flex gap-2">

<button class="btn btn-dark flex-grow-1">
<i class="bi bi-search"></i>
Search
</button>

<a href="{{ route('admin.enquiries.index') }}"
class="btn btn-outline-secondary">
<i class="bi bi-x-lg"></i>
</a>

</div>

</div>

</form>

</div>

<div class="table-card">

<div class="table-responsive">

<table class="table table-hover align-middle mb-0">

<thead class="table-light">

<tr>

<th>Name</th>
<th>Service</th>
<th>Phone</th>
<th>Status</th>
<th>Date</th>
<th width="180">Actions</th>

</tr>

</thead>

<tbody>

@forelse($enquiries as $enquiry)

<tr>

<td>

<div class="fw-semibold">{{ $enquiry->name }}</div>

<small class="text-muted">{{ $enquiry->email }}</small>

</td>

<td>{{ $enquiry->service }}</td>

<td>{{ $enquiry->phone }}</td>

<td>

@if($enquiry->is_read)

<span class="badge badge-read">Read</span>

@else

<span class="badge badge-unread">Unread</span>

@endif

</td>

<td>{{ $enquiry->created_at->format('d M Y') }}</td>

<td>

<div class="d-flex gap-2">

<a href="{{ route('admin.enquiries.show',$enquiry) }}"
class="btn btn-outline-dark btn-sm">

<i class="bi bi-eye"></i>

View

</a>

<form
action="{{ route('admin.enquiries.destroy',$enquiry) }}"
method="POST"
onsubmit="return confirm('Delete this enquiry?');">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</button>

</form>

</div>

</td>

</tr>

@empty

<tr>

<td colspan="6" class="text-center py-5">

<i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>

<h5>No enquiries found</h5>

<p class="text-muted mb-0">
Website enquiries will appear here.
</p>

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@if($enquiries->hasPages())

<div class="mt-4 d-flex justify-content-center">

{{ $enquiries->links() }}

</div>

@endif

</main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
```
