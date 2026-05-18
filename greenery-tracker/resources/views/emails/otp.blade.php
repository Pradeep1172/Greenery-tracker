<!DOCTYPE html>
<html>
<head>
    <title>Your OTP Code</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4fdf8; padding: 40px; color: #333;">
    <div style="max-w-xl; margin: 0 auto; background: white; padding: 40px; border-radius: 12px; border-top: 4px solid #22c55e; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h2 style="color: #166534; margin-top: 0;">GreeneryTracker Verification</h2>
        <p style="font-size: 16px; line-height: 1.5; color: #4b5563;">Hello,</p>
        <p style="font-size: 16px; line-height: 1.5; color: #4b5563;">Please use the following 6-digit code to verify your email address. This code will expire in 2 minutes.</p>
        
        <div style="background-color: #f0fdf4; padding: 20px; border-radius: 8px; text-align: center; margin: 30px 0; border: 1px solid #bbf7d0;">
            <span style="font-size: 32px; font-weight: bold; color: #16a34a; letter-spacing: 5px;">{{ $otp }}</span>
        </div>
        
        <p style="font-size: 14px; color: #6b7280; border-top: 1px solid #e5e7eb; padding-top: 20px; margin-top: 40px;">
            If you did not request this code, you can safely ignore this email.
        </p>
    </div>
</body>
</html>
