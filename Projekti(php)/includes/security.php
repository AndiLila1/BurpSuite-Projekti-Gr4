<?php
/**
 * Fortifikim i sigurisë (Grupi 46 – rregullim pas testimit me Burp Suite).
 * Shtон header-at e sigurisë, fsheh teknologjinë dhe forcon cookie-n e sesionit.
 * Përfshihet sa më herët (para session_start dhe para çdo output-i).
 */

// 1) Header-at e sigurisë + fshehja e teknologjisë (V4, V5)
if (!headers_sent()) {
    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; "
        . "style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; "
        . "frame-ancestors 'none'");
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

// 2) Cookie i sesionit: HttpOnly + SameSite (V7)
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
}
