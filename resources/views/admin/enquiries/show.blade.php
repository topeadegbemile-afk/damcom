```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiry Details | DAMCOM Admin</title>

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

        .card-custom{
            background:#fff;
            border:0;
            border-radius:16px;
            box-shadow:0 3px 15px rgba(0,0,0,.05);
        }

        .info-label{
            font-size:12px;
            text-transform:uppercase;
            color:#777;
            letter-spacing:.5px;
            margin-bottom:4px;
        }

        .info-value{
            font-weight:600;
            margin-bottom:20px;
        }

        .message-box{
            background:#f8f9fa;
            border-radius:12px;
            padding:20px;
            white-space:pre-wrap;
            line-height:1.7;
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

            <h5 class="fw-bold mb-1">Enquiry Details</h5>

            <small class="text-muted">
                Customer enquiry information
            </small>

        </div>

        <div>{{ Auth::user()->name }}</div>

    </div>

</header>

<main class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">{{ $enquiry->name }}</h2>

        <p class="text-muted mb-0">
            Submitted on {{ $enquiry->created_at->format('d M Y • h:i A') }}
        </p>

    </div>

    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left"></i>
        Back
    </a>

</div>

<div class="card-custom p-4">

<div class="row">

<div class="col-md-6">

<div class="info-label">Name</div>
<div class="info-value">{{ $enquiry->name }}</div>

<div class="info-label">Company</div>
<div class="info-value">{{ $enquiry->company ?: 'Not provided' }}</div>

<div class="info-label">Service</div>
<div class="info-value">{{ $enquiry->service }}</div>

</div>

<div class="col-md-6">

<div class="info-label">Email</div>
<div class="info-value">
<a href="mailto:{{ $enquiry->email }}">
{{ $enquiry->email }}
</a>
</div>

<div class="info-label">Phone</div>
<div class="info-value">
<a href="tel:{{ $enquiry->phone }}">
{{ $enquiry->phone }}
</a>
</div>

<div class="info-label">Status</div>

<div class="info-value">

@if($enquiry->is_read)

<span class="badge bg-secondary">Read</span>

@else

<span class="badge bg-dark">Unread</span>

@endif

</div>

</div>

</div>

<hr class="my-4">

<div class="info-label mb-3">Message</div>

<div class="message-box">

{{ $enquiry->message }}

</div>

<div class="d-flex justify-content-between flex-wrap gap-3 mt-4">

<div class="d-flex gap-2">

<a href="mailto:{{ $enquiry->email }}"
class="btn btn-dark">

<i class="bi bi-envelope"></i>

Email Customer

</a>

<a href="tel:{{ $enquiry->phone }}"
class="btn btn-outline-dark">

<i class="bi bi-telephone"></i>

Call

</a>

</div>

<form
action="{{ route('admin.enquiries.destroy',$enquiry) }}"
method="POST"
onsubmit="return confirm('Delete this enquiry?');">

@csrf
@method('DELETE')

<button class="btn btn-danger">

<i class="bi bi-trash"></i>

Delete

</button>

</form>

</div>

</div>

</main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
```
