<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome to Ufanisi Foundation</title>
</head>
<body style="font-family: Arial, sans-serif; background: #FAF7F2; padding: 40px 20px; margin: 0;">
<div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <div style="background: #f0398f; padding: 30px; text-align: center;">
        <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Ufanisi Foundation</h1>
    </div>
    <div style="padding: 40px 30px;">
        <h2 style="color: #111111; margin-top: 0;">Karibu, {{ $name }}! 🎉</h2>
        <p style="color: #555555; line-height: 1.6;">
            Thank you for subscribing to our newsletter. You will now receive monthly updates on:
        </p>
        <ul style="color: #555555; line-height: 1.8;">
            <li>Impact stories from the children we serve</li>
            <li>Upcoming community visit dates</li>
            <li>Financial transparency reports</li>
            <li>Ways you can get involved</li>
        </ul>
        <p style="color: #555555; line-height: 1.6;">
            To confirm your subscription and ensure we have the right email, please click the button below:
        </p>
        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ $verifyUrl }}" style="display: inline-block; background: #f0398f; color: #ffffff; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: bold;">Confirm Subscription</a>
        </p>
        <p style="color: #999999; font-size: 12px; line-height: 1.6;">
            If you didn't sign up for this newsletter, you can safely ignore this email.
            <a href="{{ $unsubscribeUrl }}" style="color: #999999;">Click here to unsubscribe</a>.
        </p>
    </div>
    <div style="background: #FAF7F2; padding: 20px; text-align: center; font-size: 12px; color: #999999;">
        © {{ date('Y') }} Ufanisi Foundation. All rights reserved.<br>
        "Service to humanity is service to God"
    </div>
</div>
</body>
</html>
