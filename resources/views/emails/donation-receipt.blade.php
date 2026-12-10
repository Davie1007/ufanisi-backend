<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Donation Receipt</title></head>
<body style="font-family: Arial, sans-serif; background: #FAF7F2; padding: 40px 20px; margin: 0;">
<div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <div style="background: #f0398f; padding: 30px; text-align: center;">
        <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Ufanisi Foundation</h1>
    </div>
    <div style="padding: 40px 30px;">
        <h2 style="color: #111111; margin-top: 0;">Asante Sana! 🙏</h2>
        <p style="color: #555555; line-height: 1.6;">Dear {{ $donation->name ?? 'Friend' }},</p>
        <p style="color: #555555; line-height: 1.6;">Thank you for your generous donation to Ufanisi Foundation. Your support directly impacts the lives of children in our care.</p>

        <table style="width: 100%; margin: 30px 0; border-collapse: collapse;">
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #eee; color: #888; font-size: 14px;">Amount</td>
                <td style="padding: 10px 0; border-bottom: 1px solid #eee; text-align: right; font-weight: bold; color: #111;">KES {{ number_format($donation->amount, 2) }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #eee; color: #888; font-size: 14px;">M-Pesa Receipt</td>
                <td style="padding: 10px 0; border-bottom: 1px solid #eee; text-align: right; font-weight: bold; color: #111;">{{ $donation->mpesa_receipt ?? 'Pending' }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; color: #888; font-size: 14px;">Date</td>
                <td style="padding: 10px 0; text-align: right; font-weight: bold; color: #111;">{{ $donation->created_at->format('M d, Y') }}</td>
            </tr>
        </table>

        <p style="color: #555555; line-height: 1.6;">Your donation is making a difference. May God bless you abundantly.</p>
        <p style="color: #555555; line-height: 1.6;">In Christ,<br>The Ufanisi Foundation Team</p>
    </div>
    <div style="background: #FAF7F2; padding: 20px; text-align: center; font-size: 12px; color: #999999;">
        © {{ date('Y') }} Ufanisi Foundation. All rights reserved.<br>
        "Service to humanity is service to God"
    </div>
</div>
</body>
</html>
