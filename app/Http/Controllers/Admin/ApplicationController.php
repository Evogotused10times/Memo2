<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Mail\ApplicationSubmittedToAdmin;
use App\Mail\ApplicationStatusToApplicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class ApplicationController extends Controller {

    public function create() {
        // show the Inertia application form page (frontend will show examples/help text)
        return Inertia::render('Public/Apply');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'applicant_name'=>'required|string|max:255',
            'applicant_email'=>'required|email',
            'applicant_phone'=>'nullable|string|max:50',
            'applicant_address'=>'nullable|string',
            'facebook_messenger'=>'nullable|string',
            'next_of_kin'=>'nullable|string|max:255',
            'next_of_kin_contact'=>'nullable|string|max:255',
            'deceased_name'=>'required|string|max:255',
            'deceased_dod'=>'nullable|date',
            'deceased_age'=>'nullable|string',
            'service_type'=>'required|in:Lawn Lot,Garden Lot,Mausoleum,Ossuary',
            'preferred_plots'=>'nullable|array',
            'preferred_plots.*.lot_number'=>'nullable|string',
            'terms'=>'nullable|string',
            'remarks'=>'nullable|string',
        ]);

        $app = Application::create($data);

        // Send email to admin(s). Option: notify using Laravel Notifications or Mail.
        // Simple: Mail to a configured admin address + send acknowledgement to applicant.
        Mail::to(config('memorabeth.admin_email'))->send(new \App\Mail\ApplicationSubmittedToAdmin($app));

        // acknowledgement to applicant
        Mail::to($app->applicant_email)->send(new \App\Mail\ApplicationSubmissionReceived($app));

        // Return an Inertia redirect with flash message — the frontend will show a popup (SweetAlert)
        return redirect()->route('landing')->with('success', 'Application submitted. Check your email for confirmation.');
    }
}

