<?php
$userRole = $_SESSION['role'] ?? 'user';
$username = $_SESSION['username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecosystem Dashboard</title>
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
                    <a href="index.php?route=dashboard" class="border-b-2 border-indigo-500 px-1 pt-1 text-sm font-semibold text-slate-900 h-full inline-flex items-center">Dashboard</a>
                    <a href="index.php?route=profile" class="border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-slate-500 hover:text-slate-800 h-full inline-flex items-center transition-all">Profile Settings</a>
                </div>
                <div class="flex items-center">
                    <a href="index.php?route=logout" class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-200 hover:bg-slate-50 hover:text-slate-900 transition-all cursor-pointer">Sign Out</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-10">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <div class="bg-white/90 backdrop-blur-md shadow-xl sm:rounded-2xl border border-white/60 p-8 sm:p-10">
                
                <div class="flex items-center justify-between border-b border-slate-100 pb-6 mb-6">
                    <div class="flex items-center space-x-4">
                        <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-lg shadow-inner uppercase">
                            <?= htmlspecialchars(substr($username, 0, 2)) ?>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Welcome, <?= htmlspecialchars($username) ?>!</h1>
                                <?php if ($userRole === 'admin'): ?>
                                    <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-bold text-indigo-700 ring-1 ring-inset ring-indigo-700/10 tracking-wide uppercase">Administrator</span>
                                <?php else: ?>
                                    <span class="inline-flex items-center rounded-md bg-slate-50 px-2 py-1 text-xs font-bold text-slate-600 ring-1 ring-inset ring-slate-500/10 tracking-wide uppercase">Standard User</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-slate-500 mt-0.5">Secure authentication identity matrix validation operational environment.</p>
                        </div>
                    </div>
                </div>

                <?php if ($userRole === 'admin'): ?>
                    
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
                        <div class="overflow-hidden rounded-2xl bg-gradient-to-br from-white to-slate-50/50 p-6 shadow-xs border border-slate-100">
                            <dt class="truncate text-xs font-bold uppercase tracking-wider text-slate-400">Total System Nodes</dt>
                            <dd class="mt-2 text-3xl font-black tracking-tight text-slate-900"><?= intval($systemStats['total_users'] ?? 0) ?></dd>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-gradient-to-br from-white to-slate-50/50 p-6 shadow-xs border border-slate-100">
                            <dt class="truncate text-xs font-bold uppercase tracking-wider text-slate-400">Privileged Accounts</dt>
                            <dd class="mt-2 text-3xl font-black tracking-tight text-indigo-600"><?= intval($systemStats['total_admins'] ?? 0) ?></dd>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-gradient-to-br from-white to-slate-50/50 p-6 shadow-xs border border-slate-100">
                            <dt class="truncate text-xs font-bold uppercase tracking-wider text-slate-400">Ecosystem Access Audits</dt>
                            <dd class="mt-2 text-3xl font-black tracking-tight text-emerald-600"><?= intval($systemStats['total_logs'] ?? 0) ?></dd>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        
                        <div class="lg:col-span-2 space-y-6">
                            <div class="border border-slate-200/70 rounded-2xl bg-white overflow-hidden shadow-xs">
                                <div class="bg-slate-50/70 border-b border-slate-100 px-6 py-4">
                                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Identity Management Matrix</h3>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-slate-100 text-left">
                                        <thead class="bg-slate-50/40 text-xs font-bold uppercase tracking-wider text-slate-400">
                                            <tr>
                                                <th class="px-6 py-3">User Index String</th>
                                                <th class="px-6 py-3">Clearance Access Level</th>
                                                <th class="px-6 py-3 text-right">Operational Actions Matrix</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700 font-medium">
                                            <?php if (!empty($allUsers)): foreach ($allUsers as $u): ?>
                                                <tr class="hover:bg-slate-50/50 transition-colors">
                                                    <td class="px-6 py-4 font-bold text-slate-900"><?= htmlspecialchars($u['username']) ?></td>
                                                    <td class="px-6 py-4">
                                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-bold ring-1 ring-inset <?= $u['role'] === 'admin' ? 'bg-indigo-50 text-indigo-700 ring-indigo-600/10' : 'bg-slate-50 text-slate-600 ring-slate-500/10' ?>">
                                                            <?= htmlspecialchars($u['role']) ?>
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 text-right space-x-2">
                                                        <?php if ($u['id'] !== ($_SESSION['user_id'] ?? 0)): ?>
                                                            <form action="index.php?route=update_role" method="POST" class="inline">
                                                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                                                <input type="hidden" name="current_role" value="<?= $u['role'] ?>">
                                                                <button type="submit" class="text-xs font-bold text-indigo-600 hover:text-indigo-900 bg-indigo-50/60 px-2.5 py-1.5 rounded-lg transition-all cursor-pointer">Toggle Clearance</button>
                                                            </form>
                                                            <form action="index.php?route=delete_user" method="POST" class="inline" onsubmit="return confirm('Confirm hardware layer removal payload instruction sequence?');">
                                                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                                                <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-900 bg-rose-50/60 px-2.5 py-1.5 rounded-lg transition-all cursor-pointer">Purge Node</button>
                                                            </form>
                                                        <?php else: ?>
                                                            <span class="text-xs text-slate-400 font-mono italic pr-2">Self Vector</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; else: ?>
                                                <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400 font-medium">No registered ledger accounts mapped.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-1">
                            <div class="border border-slate-200/70 rounded-2xl bg-white overflow-hidden shadow-xs">
                                <div class="bg-slate-50/70 border-b border-slate-100 px-6 py-4">
                                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Security Access Ledger</h3>
                                </div>
                                <div class="p-6">
                                    <div class="flow-root">
                                        <ul class="-mb-8">
                                            <?php if (!empty($recentLogins)): foreach ($recentLogins as $index => $log): ?>
                                                <li>
                                                    <div class="relative pb-8">
                                                        <?php if ($index !== count($recentLogins) - 1): ?>
                                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-100" aria-hidden="true"></span>
                                                        <?php endif; ?>
                                                        <div class="relative flex space-x-3">
                                                            <div>
                                                                <span class="h-8 w-8 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center ring-8 ring-white">
                                                                    <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4" /></svg>
                                                                </span>
                                                            </div>
                                                            <div class="flex-1 min-w-0 pt-1.5">
                                                                <p class="text-xs font-bold text-slate-800">Vector Link: <span class="text-indigo-600"><?= htmlspecialchars($log['username_attempted']) ?></span></p>
                                                                <p class="text-[11px] font-semibold text-slate-400 mt-0.5"><?= htmlspecialchars($log['ip_address']) ?> • <?= htmlspecialchars($log['attempt_time']) ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            <?php endforeach; else: ?>
                                                <p class="text-xs text-slate-400 font-medium py-4 text-center">No authentication log cycles capture traces detected.</p>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                <?php else: ?>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        
                        <div class="lg:col-span-1 space-y-6">
                            <div class="border border-slate-200/70 rounded-2xl bg-gradient-to-b from-white to-slate-50/30 overflow-hidden shadow-xs p-6">
                                <h3 class="text-sm font-black text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-3 mb-4">Profile Metasystem</h3>
                                <p class="text-xs font-medium text-slate-500 leading-relaxed">Your assigned credentials are verified on the localized network storage grid layer structure framework matrices.</p>
                                <div class="mt-5">
                                    <a href="index.php?route=profile" class="inline-flex w-full justify-center items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-bold text-white shadow-xs hover:bg-indigo-700 transition-all active:scale-98 cursor-pointer">Manage Settings Layer</a>
                                </div>
                            </div>

                            <div class="border border-slate-200/70 rounded-2xl bg-gradient-to-b from-white to-slate-50/30 overflow-hidden shadow-xs p-6">
                                <h3 class="text-sm font-black text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-3 mb-4">AI Processing Layer</h3>
                                <p class="text-xs font-medium text-slate-400 leading-relaxed italic">Feature Processing Core Deployment Pending Integration Protocols Matrix.</p>
                            </div>
                        </div>

                        <div class="lg:col-span-2">
                            <div class="border border-slate-200/70 rounded-2xl bg-white overflow-hidden shadow-xs">
                                <div class="bg-slate-50/70 border-b border-slate-100 px-6 py-4">
                                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Recent Security Access Audits</h3>
                                </div>
                                <div class="p-6">
                                    <div class="flow-root">
                                        <ul class="-mb-8">
                                            <?php if (!empty($recentLogins)): foreach ($recentLogins as $index => $log): ?>
                                                <li>
                                                    <div class="relative pb-8">
                                                        <?php if ($index !== count($recentLogins) - 1): ?>
                                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-100" aria-hidden="true"></span>
                                                        <?php endif; ?>
                                                        <div class="relative flex space-x-3">
                                                            <div>
                                                                <span class="h-8 w-8 rounded-full bg-indigo-50 border border-indigo-100 flex items-center justify-center ring-8 ring-white">
                                                                    <svg class="h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4" /></svg>
                                                                </span>
                                                            </div>
                                                            <div class="flex-1 min-w-0 pt-1.5 flex justify-between items-center">
                                                                <div>
                                                                    <p class="text-xs font-bold text-slate-800">Authentication Event Vector Confirmed</p>
                                                                    <p class="text-[11px] font-semibold text-slate-400 mt-0.5">Assigned Target IP Boundary: <?= htmlspecialchars($log['ip_address']) ?></p>
                                                                </div>
                                                                <span class="text-[11px] font-mono font-bold text-slate-400 bg-slate-50 border border-slate-100 px-2 py-1 rounded-md"><?= htmlspecialchars($log['attempt_time']) ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            <?php endforeach; else: ?>
                                                <p class="text-xs text-slate-400 font-medium py-4 text-center">No structural personal ledger instances tracked.</p>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                <?php endif; ?>

            </div>
        </div>
    </main>
</body>
</html>