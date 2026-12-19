<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; color: #111827; line-height: 1.5; padding: 20px;">
    <h2 style="margin-bottom: 16px;">Reset your password</h2>

    <p>Hello {{ $user->name }},</p>
    <p>Click the button below to set a new password for your account:</p>

    <p style="margin: 24px 0;">
        <a href="{{ $url }}"
           style="background-color: #7ee100; color: #ffffff; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;">
            Reset password
        </a>
    </p>

    <p style="font-size: 13px; color: #6b7280;">
        This link expires in 60 minutes. If you didn't request this, ignore this email.
    </p>
</body>
</html>
