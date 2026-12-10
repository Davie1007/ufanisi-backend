<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Welcome Member</title></head>
<body style="font-family: Arial, sans-serif; background: #FAF7F2; padding: 40px 20px; margin: 0;">
<div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <div style="background: #f0398f; padding: 30px; text-align: center;">
        <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Ufanisi Foundation</h1>
    </div>
    <div style="padding: 40px 30px;">
        <h2 style="color: #111111; margin-top: 0;">Karibu, {{ $member->name }}! 🎉</h2>
        <p style="color: #555555; line-height: 1.6;">You are now an official member of the Ufanisi Foundation family.</p>
        <p style="color: #555555; line-height: 1.6;">As a member, you are part of a community committed to serving children in need. Your KES 100 membership fee helps us provide food, shelter, and education to orphans and abandoned children.</p>

        <div style="background: #fdf2f7; border-left: 4px solid #f0398f; padding: 20px; margin: 30px 0; border-radius: 8px;">
            <p style="margin: 0; color: #111; font-weight: bold;">Your Member Benefits:</p>
            <ul style="color: #555555; line-height: 1.8; margin: 10px 0 0;">
                <li>Your name on our Wall of Honor</li>
                <li>Invitations to community visits</li>
                <li>Monthly impact updates</li>
                <li>Priority volunteer opportunities</li>
            </ul>
        </div>

        <p style="color: #555555; line-height: 1.6;">Thank you for joining us. Together, we can change lives.</p>
        <p style="color: #555555; line-height: 1.6;">In Christ,<br>The Ufanisi Foundation Team</p>
    </div>
    <div style="background: #FAF7F2; padding: 20px; text-align: center; font-size: 12px; color: #999999;">
        © {{ date('Y') }} Ufanisi Foundation. All rights reserved.
    </div>
</div>
</body>
</html>
