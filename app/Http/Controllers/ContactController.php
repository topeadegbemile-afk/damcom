<?php

namespace App\Http\Controllers;

use App\Mail\ContactEnquiryMail;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'service' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $enquiry = ContactEnquiry::create($validated);

        Mail::to(config('mail.admin_email'))->send(
            new ContactEnquiryMail($enquiry)
        );

        return redirect()
            ->route('contact')
            ->with(
                'success',
                'Thank you for contacting DAMCOM. Our team will get back to you shortly.'
            );
    }
}