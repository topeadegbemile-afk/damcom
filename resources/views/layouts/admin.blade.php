<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalEnquiries' => ContactEnquiry::count(),
            'todayEnquiries' => ContactEnquiry::whereDate('created_at', today())->count(),
            'latestEnquiries' => ContactEnquiry::latest()->take(5)->get(),
        ]);
    }
}