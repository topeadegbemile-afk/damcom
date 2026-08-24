<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>New Career Application</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f5f6f8; padding: 30px;">

    <div style="
        max-width: 700px;
        margin: 0 auto;
        background: #ffffff;
        padding: 35px;
        border-radius: 10px;
    ">

        <h2 style="margin-top: 0;">
            New Career Application
        </h2>

        <p>
            A new career application has been submitted through the DAMCOM website.
        </p>

        <hr>

        <p>
            <strong>Full Name:</strong><br>
            {{ $application['name'] }}
        </p>

        <p>
            <strong>Email Address:</strong><br>
            {{ $application['email'] }}
        </p>

        <p>
            <strong>Phone Number:</strong><br>
            {{ $application['phone'] }}
        </p>

        <p>
            <strong>Position Applying For:</strong><br>
            {{ $application['position'] }}
        </p>

        @if (!empty($application['experience']))
            <p>
                <strong>Years of Experience:</strong><br>
                {{ $application['experience'] }}
            </p>
        @endif

        @if (!empty($application['message']))
            <p>
                <strong>Short Message:</strong><br>
                {!! nl2br(e($application['message'])) !!}
            </p>
        @endif

        <hr>

        <p style="color: #666;">
            The applicant's CV is attached to this email as a PDF.
        </p>

    </div>

</body>

</html>