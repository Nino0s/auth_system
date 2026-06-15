<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>2FA Verification</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Two-Factor Authentication</h2>
        <p class="text-sm text-gray-600 mb-4 text-center">
            Open your authenticator app and enter the 6-digit code.
        </p>
        
        <form action="index.php?route=verify_2fa_process" method="POST">
            <div class="mb-4">
                <input 
                    type="text" 
                    name="otp_code" 
                    required 
                    maxlength="6" 
                    pattern="\d{6}" 
                    placeholder="000000"
                    class="w-full px-3 py-2 border rounded text-center text-xl tracking-widest focus:ring-2 focus:ring-indigo-500"
                >
            </div>
            <button 
                type="submit" 
                class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition"
            >
                Verify Code
            </button>
        </form>
        
        <div class="mt-4 text-center">
            <a href="index.php?route=logout" class="text-sm text-red-500 hover:underline">Cancel and Logout</a>
        </div>
    </div>
</body>
</html>