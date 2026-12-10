<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Volunteer Welcome</title></head>
<body style="font-family: Arial, sans-serif; background: #FAF7F2; padding: 40px 20px; margin: 0;">
<div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <div style="background: #f0398f; padding: 30px; text-align: center;">
        <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Ufanisi Foundation</h1>
    </div>
    <div style="padding: 40px 30px;">
        <h2 style="color: #111111; margin-top: 0;">Thank You for Volunteering! 🙋</h2>
        <p style="color: #555555; line-height: 1.6;">We received your volunteer sign-up and are thrilled to have you join our community of changemakers.</p>
        <p style="color: #555555; line-height: 1.6;"><strong>You indicated you would like to help with:</strong></p>
        <ul style="color: #555555; line-height: 1.8;">
            @foreach ($volunteer->roles as $role)
            <li>{{ $role }}</li>
            @endforeach
        </ul>
        <p style="color: #555555; line-height: 1.6;">We will be in touch shortly with details about our next community visit. Please keep an eye on your inbox.</p>
        <p style="color: #555555; line-height: 1.6;">In Christ,<br>The Ufanisi Foundation Team</p>
    </div>
    <div style="background: #FAF7F2; padding: 20px; text-align: center; font-size: 12px; color: #999999;">
        © {{ date('Y') }} Ufanisi Foundation. All rights reserved.
    </div>
</div>
</body>
</html>
