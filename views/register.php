<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Account</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://rsms.me/">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-slate-100 via-zinc-100 to-gray-200 flex min-h-screen flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-slate-900">Create Account</h2>
        <p class="mt-2 text-center text-sm text-slate-600">Join the system and set up your dynamic dashboard profile</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white/90 backdrop-blur-md px-4 py-10 shadow-xl sm:rounded-2xl sm:px-10 border border-white/60">
            
            <?php if (!empty($message)): ?>
                <div class="mb-5 p-3 rounded-xl text-sm font-medium <?= strpos($message, 'Error') !== false || strpos($message, 'failed') !== false ? 'bg-rose-50 border border-rose-100 text-rose-700' : 'bg-emerald-50 border border-emerald-100 text-emerald-800' ?>">
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?route=register" class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Choose Username</label>
                    <div class="mt-1 relative rounded-md shadow-xs">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                        </div>
                        <input type="text" name="username" required autocomplete="username"
                               class="block w-full rounded-xl border border-slate-200 pl-10 pr-3 py-2.5 text-slate-900 placeholder-slate-400 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 sm:text-sm transition-all duration-200 bg-slate-50/50"
                               placeholder="e.g., developer_pro">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Secure Password</label>
                    <div class="mt-1 relative rounded-md shadow-xs">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <input type="password" name="password" required autocomplete="new-password"
                               class="block w-full rounded-xl border border-slate-200 pl-10 pr-3 py-2.5 text-slate-900 placeholder-slate-400 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 sm:text-sm transition-all duration-200 bg-slate-50/50"
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="flex w-full justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-indigo-700 active:scale-98 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 cursor-pointer transition-all duration-200">
                        Create Account
                    </button>
                </div>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-6 text-center">
                <p class="text-sm text-slate-600">
                    Already have an account? 
                    <a href="index.php?route=login" class="font-semibold text-indigo-600 hover:text-indigo-500 transition-colors">Sign in here</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>