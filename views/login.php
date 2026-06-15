<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://rsms.me/">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-slate-100 via-zinc-100 to-gray-200 flex min-h-screen flex-col justify-center py-12 sm:px-6 lg:px-8">
    
    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white/90 backdrop-blur-md px-4 py-10 shadow-xl sm:rounded-2xl sm:px-10 border border-white/60">
            <div id="message" class="hidden mb-5 p-3 rounded-xl text-sm font-medium transition-all duration-300 transform scale-98"></div>

            <form id="ajaxLoginForm" class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Username</label>
                    <input type="text" name="username" required class="block w-full rounded-xl border border-slate-200 pl-3 py-2.5 bg-slate-50/50">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Password</label>
                    <input type="password" name="password" required class="block w-full rounded-xl border border-slate-200 pl-3 py-2.5 bg-slate-50/50">
                </div>
                <button type="submit" class="flex w-full justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white">Sign In</button>
            </form>
        </div>
    </div>

    <script>
    const loginForm = document.getElementById('ajaxLoginForm');
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const messageDiv = document.getElementById('message');
        messageDiv.className = 'mb-5 p-3 rounded-xl text-sm font-medium bg-indigo-50 border border-indigo-100 text-indigo-800 block animate-pulse';
        messageDiv.innerText = 'Verifying...';

        const formData = new FormData(this);
        fetch('index.php?route=login', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                window.location.href = data.redirect;
            } else {
                messageDiv.className = 'mb-5 p-3 rounded-xl text-sm font-medium bg-rose-50 border border-rose-100 text-rose-700 block';
                messageDiv.innerText = data.message || 'Invalid credentials.';
            }
        })
        .catch(() => {
            messageDiv.className = 'mb-5 p-3 rounded-xl text-sm font-medium bg-rose-50 border border-rose-100 text-rose-700 block';
            messageDiv.innerText = 'A network error occurred.';
        });
    });
    </script>
</body>
</html>