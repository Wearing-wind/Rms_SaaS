<?php
// admin/includes/header.php - Shared Page Head Component
// Usage: $pageTitle = 'Inventory'; include 'includes/header.php';
$pageTitle = ($pageTitle ?? 'Admin') . ' • RMS SaaS';
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-[#090A0F] text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#090A0F">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RMS SaaS">
    <meta name="csrf-token" content="<?php echo htmlspecialchars(CSRF::generateToken(), ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="manifest" href="../manifest.json">
    <link rel="apple-touch-icon" href="../images/icon-180.png">
    <link rel="icon" type="image/png" href="../images/favicon.png">
    <link rel="stylesheet" href="../css/modern.css">
    <link rel="stylesheet" href="../css/elevation.css">
    <script src="../js/icons.js"></script>
    <script src="../js/pwa-app.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      window.RMS_CSRF_TOKEN = '<?php echo htmlspecialchars(CSRF::generateToken(), ENT_QUOTES, 'UTF-8'); ?>';
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              brand: {
                50: '#fff7ed',
                100: '#ffedd5',
                400: '#fb923c',
                500: '#f97316',
                600: '#ea580c',
                700: '#c2410c'
              },
              amber: { 500: '#f59e0b', 600: '#d97706' },
              surface: {
                0: '#090A0F',
                1: '#0D0F17',
                2: '#131622',
                3: '#1A1E2E'
              }
            },
            fontFamily: {
              sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Text"', '"SF Pro Display"', '"Segoe UI"', 'system-ui', 'sans-serif'],
              mono: ['ui-monospace', '"SF Mono"', 'Menlo', 'Consolas', 'monospace']
            }
          }
        }
      }
    </script>
    <style>
        body {
            overscroll-behavior-y: contain;
            -webkit-tap-highlight-color: transparent;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'SF Pro Display', 'Segoe UI', system-ui, sans-serif;
            background-color: #090A0F;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @keyframes pulseGlow {
            0% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0.35); }
            70% { box-shadow: 0 0 0 8px rgba(249, 115, 22, 0); }
            100% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0); }
        }
        .pulse-alert { animation: pulseGlow 1.6s infinite; }
    </style>
</head>
<body class="min-h-full pb-20 md:pb-8 font-sans antialiased selection:bg-amber-500/30 selection:text-white bg-[#090A0F] text-zinc-100">
