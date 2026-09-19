<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Contact Us message</title>
</head>
<body style="margin:0;padding:0;background:#f7f5f8;font-family:Arial,Helvetica,sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f7f5f8;padding:40px 20px;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.08);">

                    <!-- Header -->
                    <tr>
                        <td align="center" style="background:linear-gradient(135deg,#550273,#6D20EC);padding:40px 30px;">
                            <h1 style="margin:0;color:#ffffff;font-size:32px;font-weight:700;">
                                Purl Studios
                            </h1>
                            <p style="margin:10px 0 0;color:#e9dff0;font-size:14px;">
                                New message from the Contact Us form
                            </p>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding:40px 40px 20px;">

                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #eeeeee;color:#999;font-size:13px;width:140px;">Name</td>
                                    <td style="padding:10px 0;border-bottom:1px solid #eeeeee;color:#222;font-size:15px;">{{ $fullName }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #eeeeee;color:#999;font-size:13px;">Email</td>
                                    <td style="padding:10px 0;border-bottom:1px solid #eeeeee;color:#222;font-size:15px;">
                                        <a href="mailto:{{ $email }}" style="color:#6D20EC;">{{ $email }}</a>
                                    </td>
                                </tr>
                                @if (!empty($companyName))
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #eeeeee;color:#999;font-size:13px;">Company</td>
                                    <td style="padding:10px 0;border-bottom:1px solid #eeeeee;color:#222;font-size:15px;">{{ $companyName }}</td>
                                </tr>
                                @endif
                            </table>

                            <p style="margin:0 0 10px;color:#999;font-size:13px;">Message</p>
                            <div style="background:#faf6fc;border:1px solid #ECECEC;border-radius:14px;padding:20px;color:#333;font-size:15px;line-height:1.7;white-space:pre-wrap;">{{ $messageBody }}</div>

                            <p style="margin:24px 0 0;color:#999;font-size:13px;">
                                Reply directly to this email to respond to {{ $fullName }}.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="border-top:1px solid #eeeeee;padding:25px;text-align:center;color:#999;font-size:12px;">
                            © {{ date('Y') }} Purl Studios. Sent from the Contact Us form on purlstudios.com.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
