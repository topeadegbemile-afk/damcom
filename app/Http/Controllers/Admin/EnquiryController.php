<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    /**
     * Display all enquiries.
     */
    public function index(Request $request)
    {
        $query = ContactEnquiry::query();

        // Search
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('company', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('service', 'like', '%' . $search . '%');

            });
        }


        // Read / Unread filter
        if ($request->filled('status')) {

            if ($request->status === 'read') {

                $query->where('is_read', true);

            } elseif ($request->status === 'unread') {

                $query->where('is_read', false);

            }
        }


        // Service filter
        if ($request->filled('service')) {

            $query->where('service', $request->service);

        }


        $enquiries = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();


        // Get available services
        $services = ContactEnquiry::whereNotNull('service')
            ->where('service', '!=', '')
            ->distinct()
            ->orderBy('service')
            ->pluck('service');


        return view(
            'admin.enquiries.index',
            compact(
                'enquiries',
                'services'
            )
        );
    }


    /**
     * Display a single enquiry.
     */
    public function show(ContactEnquiry $enquiry)
    {
        // Mark as read
        if (!$enquiry->is_read) {

            $enquiry->update([
                'is_read' => true,
            ]);

        }


        return view(
            'admin.enquiries.show',
            compact('enquiry')
        );
    }


    /**
     * Delete an enquiry.
     */
    public function destroy(ContactEnquiry $enquiry)
    {
        $enquiry->delete();


        return redirect()
            ->route('admin.enquiries.index')
            ->with(
                'success',
                'Enquiry deleted successfully.'
            );
    }
}

