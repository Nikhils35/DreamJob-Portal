<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Job Notification Email</title>
</head>
<body style="width:100vw; margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, Helvetica, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">

                <!-- Main Card -->
                <table width="90%" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; margin:40px 0; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.08);">

                    <!-- Header -->
                    <tr>
                        <td style="padding:20px; background:#0d6efd; color:#ffffff; border-radius:8px 8px 0 0;">
                            <h2 style="margin:0; font-size:22px;">Job Application</h2>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:25px; color:#333333; font-size:15px; line-height:1.6;">

                            <p>Hello <strong>{{ $mailData['employer']->name }}</strong>,</p>

                            <p>
                                I hope this email finds you well.  
                                I am writing to express my interest in the <strong>{{ $mailData['job']->title }}</strong> position at your company.
                            </p>

                            <p style="margin-top:25px;">
                                Thank you for your time and consideration.
                            </p>

                            <p style="margin-top:30px;">
                                <strong>Best Regards,</strong><br>
                                {{ $mailData['user']->name }}<br>
                                Phone: {{ $mailData['user']->mobile }}<br>
                                Email: {{ $mailData['user']->email }}
                            </p>

                            <!-- Button -->
                            <!-- <div style="margin-top:30px;">
                                <a href="mailto:your@email.com"
                                   style="background:#0d6efd; color:#ffffff; text-decoration:none;
                                   padding:10px 20px; border-radius:5px; display:inline-block;">
                                    Contact Me
                                </a>
                            </div> -->

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:15px; background:#f1f1f1; text-align:center; font-size:13px; color:#777;">
                            © 2026 CareerVibe | All Rights Reserved
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
