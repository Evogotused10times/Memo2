<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Plot;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Mail\ApplicationStatusToApplicant;
use Illuminate\Support\Facades\Mail;

class ApplicationAdminController extends Controller {
    public function index() {
        $apps = Application::latest()->paginate(20);
        return Inertia::render('Admin/Applications', ['applications'=>$apps]);
    }

    public function show(Application $application) {
        return Inertia::render('Admin/Applications/Show', [
            'application'=>$application->load('assignedPlot'),
            'plots' => Plot::all(['id','section_id','lot_number','status','geojson'])
        ]);
    }

    public function approve(Request $request, Application $application) {
        $data = $request->validate([
            'assigned_plot_id'=>'required|exists:plots,id',
            'admin_notes'=>'nullable|string'
        ]);

        // assign plot & mark as occupied
        $plot = Plot::find($data['assigned_plot_id']);
        $plot->update([
            'status'=>'occupied',
            'occupant_name'=>$application->deceased_name,
            'occupant_contact'=>$application->applicant_phone,
        ]);

        $application->update([
            'status'=>'approved',
            'assigned_plot_id'=>$plot->id,
            'admin_notes'=>$data['admin_notes'] ?? null,
        ]);

        // notify applicant by email
        Mail::to($application->applicant_email)
            ->send(new \App\Mail\ApplicationStatusToApplicant($application));

        return back()->with('success','Application approved and plot assigned.');
    }

    public function deny(Request $request, Application $application) {
        $data = $request->validate(['admin_notes'=>'nullable|string']);
        $application->update(['status'=>'denied','admin_notes'=>$data['admin_notes'] ?? null]);

        Mail::to($application->applicant_email)
            ->send(new \App\Mail\ApplicationStatusToApplicant($application));

        return back()->with('success','Application denied; applicant has been notified.');
    }

    public function updateStatus(Request $request, Application $application)
{
    $request->validate([
        'status' => 'required|in:approved,denied',
    ]);

    $application->status = $request->status;
    $application->save();

    return redirect()->back()->with('success', 'Application status updated successfully.');
}
public function store(Request $request)
{
    $data = $request->validate([
        'applicant_name'=>'required|string|max:255',
        'applicant_email'=>'required|email',
        'service_type'=>'required|in:Lawn Lot,Garden Lot,Mausoleum,Ossuary',
        'status'=>'nullable|string',
        'remarks'=>'nullable|string',
    ]);

    Application::create($data);

    return back()->with('success', 'Application created successfully.');
}

public function update(Request $request, Application $application)
{
    $data = $request->validate([
        'applicant_name'=>'required|string|max:255',
        'applicant_email'=>'required|email',
        'service_type'=>'required|in:Lawn Lot,Garden Lot,Mausoleum,Ossuary',
        'status'=>'nullable|string',
        'remarks'=>'nullable|string',
    ]);

    $application->update($data);

    return back()->with('success', 'Application updated successfully.');
}

public function destroy(Application $application)
{
    $application->delete();

    return back()->with('success', 'Application deleted successfully.');
}

}

