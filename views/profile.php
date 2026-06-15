<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://rsms.me/">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-slate-100 via-zinc-100 to-gray-200 min-h-screen">
    
    <nav class="bg-white/80 backdrop-blur-md shadow-xs border-b border-slate-200/60 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 justify-between">
                <div class="flex items-center space-x-8">
                    <span class="text-xl font-black tracking-tight text-indigo-600">AuthSystem</span>
                    <a href="index.php?route=dashboard" class="border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-slate-500 hover:text-slate-800 h-full inline-flex items-center transition-all">Dashboard</a>
                    <a href="index.php?route=profile" class="border-b-2 border-indigo-500 px-1 pt-1 text-sm font-semibold text-slate-900 h-full inline-flex items-center">Profile Settings</a>
                </div>
                <div class="flex items-center">
                    <a href="index.php?route=logout" class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-200 hover:bg-slate-50 hover:text-slate-900 transition-all cursor-pointer">Sign Out</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-10">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="bg-white/90 backdrop-blur-md shadow-xl sm:rounded-2xl border border-white/60 p-8 sm:p-10">
                
                <div class="border-b border-slate-100 pb-6 mb-6">
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Profile Metasystem</h1>
                    <p class="text-sm text-slate-500 mt-1">Configure your identity details and draft your analytical biography summary statement.</p>
                </div>

                <?php if (!empty($message)): ?>
                    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm font-semibold text-emerald-800 flex items-center gap-2">
                        <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?route=profile" class="space-y-6">
                    <div>
                        <label for="full_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Full Public Identity Name</label>
                        <div class="mt-2">
                            <input type="text" name="full_name" id="full_name" value="<?= htmlspecialchars($profile['full_name'] ?? '') ?>" placeholder="e.g. Duwayne Johnson" class="block w-full rounded-xl border border-slate-200 bg-white/50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 outline-hidden transition-all">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label for="userBioField" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Analytical Bio Statement</label>
                            <span class="text-xs text-indigo-500 font-mono font-bold bg-indigo-50 px-2 py-0.5 rounded-md">[AI Processing Layer Ready]</span>
                        </div>
                        <div class="mt-2">
                            <textarea name="bio" rows="4" id="userBioField" placeholder="Write an overview highlighting your structural platform contributions or specialized operations..." class="block w-full rounded-xl border border-slate-200 bg-white/50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 outline-hidden transition-all resize-none"><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
                        </div>
                        <p class="mt-2 text-xs text-slate-400">This layout acts as local text input data parameters for context analysis processing features.</p>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-slate-100 gap-3">
                        <a href="index.php?route=dashboard" class="rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-200 hover:bg-slate-50 transition-all cursor-pointer">
                            Back to Dashboard
                        </a>
                        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-indigo-700 active:scale-98 transition-all cursor-pointer">
                            Save Profile Changes
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </main>
</body>
</html>