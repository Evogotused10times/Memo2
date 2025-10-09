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
  public function index()
{
    return Inertia::render('Admin/Applications', [
        'applications'   => \App\Models\Application::latest()->paginate(10),
        'availablePlots' => \App\Models\Plot::where('status', 'vacant')->orderBy('id')->get(['id','lot_number']),
    ]);
}



    public function show(Application $application) {
        return Inertia::render('Admin/Applications/Show', [
            'application'=>$application->load('assignedPlot'),
            'plots' => Plot::all(['id','section_id','lot_number','status','geojson'])
        ]);
    }

    public function approve(Request $request, Application $application)
{
    $request->validate([
        'assigned_plot_id' => 'nullable|exists:plots,id',
        'admin_notes'      => 'nullable|string|max:255',
    ]);

    $plotId = $request->assigned_plot_id;

    // If Lawn, allow auto-assign when nothing selected
    if ($application->service_type === 'Lawn Lot' && ! $plotId) {
        $plotId = Plot::query()
            ->where('status', 'vacant')
            ->whereHas('section', fn($q) => $q->where('type', 'lawn')) // if you tag sections
            ->orderBy('id')
            ->value('id');
    }

    // If Mausoleum/Garden/Ossuary, a specific plot is expected
    if (in_array($application->service_type, ['Mausoleum','Garden Lot','Ossuary']) && ! $plotId) {
        return back()->withErrors(['assigned_plot_id' => 'Please choose a plot for this service type.']);
    }

    // Update plot if selected/auto-selected
    if ($plotId) {
        $plot = Plot::findOrFail($plotId);
        $plot->update([
            'status'         => 'occupied',
            'occupant_name'  => $application->deceased_name,
            'occupant_contact' => $application->applicant_phone,
        ]);
    }

    $application->update([
        'status'          => 'approved',
        'assigned_plot_id'=> $plotId,
        'admin_notes'     => $request->admin_notes,
    ]);

    // (Optional) notify applicant via mail/notification

    return back()->with('success','Application approved.');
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

