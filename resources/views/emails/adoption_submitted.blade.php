<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Adoption Request Received</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f6f6f6; padding: 30px;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 8px;">
        <h2 style="color: #2c3e50;">🐾 Thank you, {{ $adoption->applicant_name }}!</h2>

        <p>
            We have seen your adoption request for
            <strong>{{ $adoption->animal->name }}</strong>.
        </p>

        <p>
            Your application has been successfully submitted and is currently under review by our team.
        </p>

        <p style="background:#f0f8ff; padding:15px; border-radius:6px;">
            <strong>Status:</strong> Pending review<br>
            <strong>Animal:</strong> {{ $adoption->animal->name }}<br>
        </p>

        <p>
            If shortlisted, our staff will contact you via this email or phone.
        </p>

        <p style="margin-top:30px;">
            Warm regards,<br>
            <strong>PAWS Animal Adoption Centre</strong>
        </p>

        <hr style="margin-top:30px;">
        <p style="font-size: 12px; color: #888;">
            This is an automated email. Please do not reply directly.
        </p>
    </div>
</body>
</html>