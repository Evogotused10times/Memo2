<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Application Status Update</title>
</head>
<body>
    <h2>Dear {{ $application->applicant_name }},</h2>

    <p>Your application has been <strong>{{ ucfirst($application->status) }}</strong>.</p>

    @if($application->admin_notes)
        <p><strong>Notes from the admin:</strong> {{ $application->admin_notes }}</p>
    @endif

    <p>Service Type: {{ $application->service_type }}</p>

    @if($application->status === 'approved' && $application->assigned_plot_id)
        <p>Your assigned plot ID: {{ $application->assigned_plot_id }}</p>
    @endif

    <p>Thank you,<br> Bethany Memorial Admin</p>
</body>
</html>
