<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CareerApplicationMail;

class CareersController extends Controller
{
    public function index()
    {
        return view('careers');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'position' => ['required', 'string', 'max:255'],
            'experience' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:3000'],
            'cv' => [
                'required',
                'file',
                'mimes:pdf',
                'max:2048',
            ],
            'consent' => ['accepted'],
        ], [
            'cv.required' => 'Please upload your CV.',
            'cv.mimes' => 'Your CV must be in PDF format.',
            'cv.max' => 'Your CV must not exceed 2MB.',
            'consent.accepted' => 'You must agree to the recruitment processing statement.',
        ]);

        $cv = $request->file('cv');

        Mail::to(config('mail.admin_email', 'info@damcom.com.ng'))
            ->send(
                new CareerApplicationMail(
                    $validated,
                    $cv->getRealPath(),
                    $cv->getClientOriginalName()
                )
            );

        return redirect()
            ->route('careers')
            ->with('success', 'Thank you for your application. Your CV has been submitted successfully.');
    }
}