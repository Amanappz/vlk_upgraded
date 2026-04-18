<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Contact Us Inquiry</title>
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
                            <h2 style="margin: 0 0 20px; color: #1e293b; font-size: 22px; font-weight: 600;">New Contact Us Inquiry</h2>

                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 16px;">
                                <tr>
                                    <td style="padding: 12px 16px; background-color: #f8fafc; border-radius: 6px; margin-bottom: 8px;">
                                        <p style="margin: 0 0 4px; color: #94a3b8; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Customer Name</p>
                                        <p style="margin: 0; color: #1e293b; font-size: 15px;">{{ $data['first_name'] }} {{ $data['last_name'] }}</p>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 16px;">
                                <tr>
                                    <td style="padding: 12px 16px; background-color: #f8fafc; border-radius: 6px;">
                                        <p style="margin: 0 0 4px; color: #94a3b8; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Address</p>
                                        <p style="margin: 0; color: #1e293b; font-size: 15px;">{{ $data['address_1'] }} {{ $data['address_2'] }}, {{ $data['city'] }}, {{ $data['state'] }}, {{ $data['pin_code'] }}</p>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 0;">
                                <tr>
                                    <td style="padding: 12px 16px; background-color: #f8fafc; border-radius: 6px;">
                                        <p style="margin: 0 0 4px; color: #94a3b8; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Message</p>
                                        <p style="margin: 0; color: #1e293b; font-size: 15px; line-height: 22px;">{{ $data['message'] }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color: #f8fafc; padding: 24px 40px; border-radius: 0 0 8px 8px; border-top: 1px solid #e2e8f0; text-align: center;">
                            <p style="margin: 0; color: #94a3b8; font-size: 13px;">This is an automated message from<br><strong style="color: #64748b;">Visual Learning Kids</strong></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
