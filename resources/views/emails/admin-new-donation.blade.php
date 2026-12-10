<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>New Donation Received</title></head>
<body style="font-family: Arial, sans-serif; background: #FAF7F2; padding: 40px 20px; margin: 0;">
<div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 40px 30px;">
    <h2 style="color: #111111; margin-top: 0;">💰 New Donation Received</h2>
    <p style="color: #555555;"><strong>Amount:</strong> KES {{ number_format($donation->amount, 2) }}</p>
    <p style="color: #555555;"><strong>Donor:</strong> {{ $donation->name ?? 'Anonymous' }}</p>
    <p style="color: #555555;"><strong>Phone:</strong> {{ $donation->phone_number }}</p>
    <p style="color: #555555;"><strong>Type:</strong> {{ $donation->type }}</p>
    <p style="color: #555555;"><strong>Receipt:</strong> {{ $donation->mpesa_receipt }}</p>
    <p style="color: #999; font-size: 12px; margin-top: 20px;">Received on {{ $donation->created_at->format('M d, Y \a\t H:i') }}</p>
</div>
</body>
</html>
