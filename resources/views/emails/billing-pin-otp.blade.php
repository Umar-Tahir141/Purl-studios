<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Purl Studios Billing PIN Verification</title>
</head>
<body style="margin:0;padding:0;background:#f7f5f8;font-family:Arial,Helvetica,sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f7f5f8;padding:40px 20px;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.08);">

                    <!-- Header -->
                    <tr>
                        <td align="center"
                            style="background:linear-gradient(135deg,#550273,#844986);padding:40px 30px;">

                            <h1 style="margin:0;color:#ffffff;font-size:32px;font-weight:700;">
                                Purl Studios
                            </h1>

                            <p style="margin:10px 0 0;color:#e9dff0;font-size:14px;">
                                Billing PIN Verification
                            </p>

                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding:40px 40px 20px;">

                            <h2 style="margin:0 0 15px;color:#222;font-size:24px;">
                                Confirm It's You
                            </h2>

                            <p style="margin:0 0 20px;color:#666;font-size:15px;line-height:1.7;">
                                Someone requested to set or change the Billing PIN on your
                                Purl Studios account. This PIN controls who can view your
                                billing and invoices, so please use the verification code
                                below to confirm this was you.
                            </p>

                            <!-- OTP Box -->
                            <div style="
                                background:#faf6fc;
                                border:2px dashed #844986;
                                border-radius:14px;
                                padding:25px;
                                text-align:center;
                                margin:30px 0;
                            ">
                                <div style="
                                    color:#550273;
                                    font-size:38px;
                                    font-weight:700;
                                    letter-spacing:10px;
                                ">
                                    {{ $otp }}
                                </div>
                            </div>

                            <p style="margin:0 0 15px;color:#666;font-size:14px;">
                                This code will expire in <strong>10 minutes</strong>.
                            </p>

                            <p style="margin:0;color:#666;font-size:14px;line-height:1.7;">
                                If you didn't request this, you can safely ignore this email —
                                your Billing PIN will not be changed.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="
                            border-top:1px solid #eeeeee;
                            padding:25px;
                            text-align:center;
                            color:#999;
                            font-size:12px;
                        ">
                            © {{ date('Y') }} Purl Studios. All rights reserved.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
