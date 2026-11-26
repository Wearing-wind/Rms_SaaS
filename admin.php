<?php
// 404 Not Found Page for /admin.php
http_response_code(404);
require_once __DIR__ . '/helpers/Icon.php';
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-zinc-950 text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Page Not Found - Sovryx</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/elevation.css">
</head>
<body class="h-full flex items-center justify-center p-4 text-center antialiased" style="font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', system-ui, sans-serif;">
    <div class="max-w-md w-full bg-zinc-900 border border-zinc-800/80 p-8 rounded-3xl space-y-4 shadow-2xl">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center">
            <?= Icon::svg('alert-triangle', 'w-7 h-7') ?>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-white">404 — Page Not Found</h1>
        <p class="text-sm text-zinc-400 leading-relaxed">The requested URL <code class="bg-zinc-950 px-2 py-0.5 rounded text-rose-400 font-mono text-xs">/admin.php</code> was not found on this server.</p>
        <div class="pt-2">
            <a href="index.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-amber-500 hover:bg-amber-400 text-zinc-950 font-semibold text-xs transition-colors active:scale-95">
                <?= Icon::svg('home', 'w-4 h-4') ?>
                Go to Home Portal
            </a>
        </div>
    </div>
</body>
</html>
