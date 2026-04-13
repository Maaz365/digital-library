<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact Admin</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">

                <!-- Main Container -->
                <table width="600" cellpadding="0" cellspacing="0" 
                       style="background:#ffffff; margin:40px 0; border-radius:10px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1);">

                    <!-- Header -->
                    <tr>
                        <td style="background:#111827; color:#ffffff; padding:20px; text-align:center;">
                            <h2 style="margin:0;">📩 New Contact Message</h2>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px; color:#333;">

                            <p style="font-size:16px;">
                                Hello Admin,
                            </p>

                            <p style="font-size:15px;">
                                You have received a new message from an <strong>inactive user</strong>.
                            </p>

                            <!-- User Info -->
                            <div style="background:#f9fafb; padding:15px; border-radius:8px; margin:20px 0;">
                                <p><strong>Name:</strong> {{ $user->name }}</p>
                                <p><strong>Email:</strong> {{ $user->email }}</p>
                            </div>

                            <!-- Message -->
                            <div style="background:#eef2ff; padding:15px; border-left:4px solid #4f46e5; border-radius:5px;">
                                <p style="margin:0;">
                                    {{ $messageText }}
                                </p>
                            </div>

                            <p style="margin-top:25px;">
                                Please respond to the user if necessary.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f1f1f1; text-align:center; padding:15px; font-size:13px; color:#777;">
                            © {{ date('Y') }} Your System — All rights reserved
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>