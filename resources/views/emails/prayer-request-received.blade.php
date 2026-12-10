<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>New Prayer Request</title></head>
<body style="font-family: Arial, sans-serif; background: #FAF7F2; padding: 40px 20px; margin: 0;">
<div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 40px 30px;">
    <h2 style="color: #111111; margin-top: 0;">New Prayer Request</h2>
    <p style="color: #555555;"><strong>From:</strong> {{ $prayer->name }}</p>
    <p style="color: #555555;"><strong>Email:</strong> {{ $prayer->email ?? 'Not provided' }}</p>
    <p style="color: #555555;"><strong>Anonymous:</strong> {{ $prayer->is_anonymous ? 'Yes' : 'No' }}</p>
    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
    <p style="color: #333; line-height: 1.6;">{{ $prayer->request }}</p>
    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
    <p style="color: #999; font-size: 12px;">Received on {{ $prayer->created_at->format('M d, Y \a\t H:i') }}</p>
    <p style="color: #999; font-size: 12px;">Status: Pending approval</p>
</div>
</body>
</html>
