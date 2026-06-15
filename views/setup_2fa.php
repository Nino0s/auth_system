<?php
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

// Ensure we have a secret to display
if (!isset($_SESSION['temp_2fa_secret'])) {
    header("Location: index.php?route=setup_2fa");
    exit;
}

// 1. Create the OTP object
$otp = \OTPHP\TOTP::create($_SESSION['temp_2fa_secret']);
$otp->setLabel($_SESSION['username'] ?? 'User');
$otp->setIssuer('YourAppName'); 

// 2. Generate URI and Render QR
$qrCodeUrl = $otp->getProvisioningUri();
$options = new QROptions(['outputType' => QRCode::OUTPUT_MARKUP_SVG, 'eccLevel' => QRCode::ECC_L]);
$qrImage = (new QRCode($options))->render($qrCodeUrl);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Setup 2FA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

<div class="bg-white p-8 rounded-2xl shadow-xl max-w-sm w-full text-center">
    <h2 class="text-2xl font-bold mb-4">Set up 2FA</h2>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="bg-rose-50 text-rose-700 p-3 rounded-lg mb-4 text-sm border border-rose-200">
            Invalid code. Please try again.
        </div>
    <?php endif; ?>

    <p class="text-sm text-gray-600 mb-6">Scan this QR code with your Authenticator App:</p>

    <div class="flex justify-center mb-6">
        <div class="border-4 border-gray-100 p-2 rounded-xl"><?= $qrImage ?></div>
    </div>

    <div class="bg-gray-100 p-3 rounded-lg mb-6">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Manual Key</p>
        <code class="text-lg font-mono font-bold tracking-widest"><?= $_SESSION['temp_2fa_secret'] ?></code>
    </div>

    <form action="index.php?route=setup_2fa_verify" method="POST">
        <input type="text" name="otp_code" placeholder="Enter 6-digit code" required
               class="w-full p-3 border rounded-xl mb-4 text-center text-lg tracking-widest focus:ring-2 focus:ring-indigo-500 outline-none">
        
        <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
            Verify & Enable
        </button>
    </form>
</div>

</body>
</html>