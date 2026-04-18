<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Reset Your Password</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f5; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f4f4f5;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 600px;">
                    {{-- Header --}}
                    <tr>
                        <td style="background-color: #1e293b; padding: 32px 40px; border-radius: 8px 8px 0 0; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px; font-weight: 700; letter-spacing: 2px;">VLK</h1>
                            <p style="margin: 4px 0 0; color: #94a3b8; font-size: 13px;">Virtual Learning Kit</p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="background-color: #ffffff; padding: 40px;">
                            <h2 style="margin: 0 0 8px; color: #1e293b; font-size: 22px; font-weight: 600;">Reset Your Password</h2>
                            <p style="margin: 0 0 24px; color: #64748b; font-size: 15px; line-height: 24px;">
                                You have requested to reset your password. Use the button below to set up a new password for your account. If you did not request this, you can safely ignore this email and the link will expire on its own.
                            </p>

                            {{-- CTA Button --}}
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 auto;">
                                <tr>
                                    <td style="border-radius: 6px; background-color: #2563eb;">
                                        <a href="{{ $url }}" target="_blank" style="display: inline-block; padding: 14px 32px; color: #ffffff; font-size: 15px; font-weight: 600; text-decoration: none;">Reset Password</a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 28px 0 0; color: #94a3b8; font-size: 13px; line-height: 20px;">
                                If the button above does not work, copy and paste the following link into your browser:
                            </p>
                            <p style="margin: 8px 0 0; word-break: break-all;">
                                <a href="{{ $url }}" target="_blank" style="color: #2563eb; font-size: 13px; text-decoration: underline;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color: #f8fafc; padding: 24px 40px; border-radius: 0 0 8px 8px; border-top: 1px solid #e2e8f0; text-align: center;">
                            <p style="margin: 0; color: #94a3b8; font-size: 13px;">Thanks,<br><strong style="color: #64748b;">Visual Learning Kids Team</strong></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
