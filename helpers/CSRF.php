<?php
// helpers/CSRF.php - Cross-Site Request Forgery Protection Middleware

class CSRF {
    
    /**
     * Generate or return existing CSRF token for the session
     */
    public static function generateToken() {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Get HTML input field containing CSRF Token
     */
    public static function getField() {
        $token = self::generateToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Verify CSRF token from request
     */
    public static function verifyToken($token = null) {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
        
        if ($token === null) {
            $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;

            if (empty($token) && function_exists('getallheaders')) {
                foreach (getallheaders() as $hKey => $hVal) {
                    if (strcasecmp($hKey, 'X-CSRF-Token') === 0 || strcasecmp($hKey, 'X-XSRF-Token') === 0) {
                        $token = $hVal;
                        break;
                    }
                }
            }

            if (empty($token) && isset($_SERVER['CONTENT_TYPE']) && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
                $rawBody = file_get_contents('php://input');
                if ($rawBody !== false && $rawBody !== '') {
                    $decoded = json_decode($rawBody, true);
                    if (is_array($decoded) && !empty($decoded['csrf_token'])) {
                        $token = $decoded['csrf_token'];
                    }
                }
            }
        }

        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Enforce CSRF verification or exit with 403 Forbidden
     */
    public static function requireValidToken() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!self::verifyToken()) {
                http_response_code(403);
                $uri = $_SERVER['REQUEST_URI'] ?? '';
                $isJson = (strpos($uri, '/api/') !== false) ||
                          (strpos($uri, 'action=') !== false) ||
                          (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
                          (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);
                
                if ($isJson) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'CSRF verification failed. Request denied.']);
                    exit;
                }

                $shieldIcon = Icon::svg('shield', 'w-7 h-7 text-rose-400');
                die('<!DOCTYPE html><html lang="en" class="h-full bg-zinc-950 text-white"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>403 Security Check Failed</title><script src="https://cdn.tailwindcss.com"></script></head><body class="h-full flex items-center justify-center p-4 text-center font-sans antialiased"><div class="max-w-md w-full bg-zinc-900 border border-zinc-800 p-8 rounded-2xl space-y-4"><div class="w-14 h-14 rounded-2xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center mx-auto">' . $shieldIcon . '</div><h1 class="text-xl font-bold text-white tracking-tight">403 Security Check Failed</h1><p class="text-xs text-zinc-400 leading-relaxed">Invalid or missing CSRF token. Please refresh the page and try again.</p></div></body></html>');
            }
        }
    }
}
