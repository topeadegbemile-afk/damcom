<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>New DAMCOM Contact Enquiry</title>
</head>

<body style="margin:0; padding:0; background:#f5f5f5; font-family:Arial, Helvetica, sans-serif;">

    <div style="max-width:700px; margin:40px auto; background:#ffffff; border:1px solid #e5e5e5;">

        <div style="background:#262626; padding:30px; text-align:center;">

            <h1 style="margin:0; color:#ffffff; font-size:28px;">
                DAMCOM
            </h1>

            <p style="margin:8px 0 0; color:#cccccc;">
                New Contact Enquiry
            </p>

        </div>


        <div style="padding:35px;">

            <h2 style="margin-top:0; color:#262626;">
                New enquiry received
            </h2>

            <p style="color:#666666;">
                Someone has submitted a new enquiry through the DAMCOM website.
            </p>


            <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse; margin-top:25px;">

                <tr>
                    <td style="font-weight:bold; border-bottom:1px solid #eeeeee;">
                        Full Name
                    </td>

                    <td style="border-bottom:1px solid #eeeeee;">
                        {{ $enquiry->name }}
                    </td>
                </tr>


                <tr>
                    <td style="font-weight:bold; border-bottom:1px solid #eeeeee;">
                        Company
                    </td>

                    <td style="border-bottom:1px solid #eeeeee;">
                        {{ $enquiry->company ?: 'Not provided' }}
                    </td>
                </tr>


                <tr>
                    <td style="font-weight:bold; border-bottom:1px solid #eeeeee;">
                        Phone
                    </td>

                    <td style="border-bottom:1px solid #eeeeee;">
                        {{ $enquiry->phone }}
                    </td>
                </tr>


                <tr>
                    <td style="font-weight:bold; border-bottom:1px solid #eeeeee;">
                        Email
                    </td>

                    <td style="border-bottom:1px solid #eeeeee;">
                        {{ $enquiry->email }}
                    </td>
                </tr>


                <tr>
                    <td style="font-weight:bold; border-bottom:1px solid #eeeeee;">
                        Service
                    </td>

                    <td style="border-bottom:1px solid #eeeeee;">
                        {{ $enquiry->service }}
                    </td>
                </tr>

            </table>


            <div style="margin-top:30px;">

                <h3 style="color:#262626;">
                    Project Message
                </h3>

                <div style="background:#f7f7f7; padding:20px; border-left:4px solid #262626;">

                    {!! nl2br(e($enquiry->message)) !!}

                </div>

            </div>


            <div style="margin-top:35px; padding-top:20px; border-top:1px solid #eeeeee;">

                <p style="margin:0; color:#999999; font-size:13px;">
                    This enquiry was submitted through the DAMCOM website.
                </p>

            </div>

        </div>

    </div>

</body>
</html>