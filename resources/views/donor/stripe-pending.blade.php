<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processing | AmanahFund</title>
</head>
<body style="font-family:Arial,sans-serif;background:#f6f8f7;color:#18332b;text-align:center;padding:80px 20px;">

    <h1>Thank You!</h1>

    <p>Your payment has been submitted.</p>

    <p>
        We are verifying your payment. Your donation will only be
        confirmed after Stripe sends successful payment confirmation.
    </p>

    <a href="{{ route('dashboard') }}"
       style="display:inline-block;margin-top:20px;background:#087f68;color:white;padding:12px 22px;border-radius:8px;text-decoration:none;">
        Return to Dashboard
    </a>

</body>
</html>