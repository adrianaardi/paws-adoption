<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Adoption Request Submitted</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">

    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; padding: 24px;">
        
        <h2 style="color: #198754; text-align: center;">
            🐾 Adoption Request Received
        </h2>

        <p>Hi <strong>{{ $adoption->applicant_name }}</strong>,</p>

        <p>
            Thank you for your interest in adopting one of our animals at
            <strong>PAWS Animal Adoption Center</strong>.
        </p>

        <p>
            We have successfully received your adoption request for:
        </p>

        <p style="background-color: #f1f3f5; padding: 12px; border-radius: 6px;">
            🐶 <strong>Animal:</strong> {{ $adoption->animal->name ?? 'Selected Animal' }}<br>
            📄 <strong>Status:</strong> Pending review
        </p>

        <p>
            Our team will review your request and contact you if you are shortlisted.
            Please be patient as this process may take some time.
        </p>

        <p style="margin-top: 24px;">
            Thank you for your kindness and support ❤️
        </p>

        <p>
            Warm regards,<br>
            <strong>PAWS Adoption Team</strong>
        </p>

        <hr style="margin-top: 30px;">

        <p style="font-size: 12px; color: #6c757d; text-align: center;">
            This is an automated message. Please do not reply to this email.
        </p>

    </div>

</body>
</html>