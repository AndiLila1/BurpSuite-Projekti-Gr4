<?php
/**
 * Mbrojtje nga CSRF (rregullimi i V8) – Grupi 46.
 *
 * Çdo sesion merr një token të rastësishëm 256-bit. Token-i vendoset si fushë e fshehur
 * në çdo formë POST (ose dërgohet në header-in X-CSRF-Token për kërkesat AJAX) dhe
 * verifikohet në server me hash_equals() para se të ekzekutohet veprimi.
 *
 * Përfshihet PAS includes/security.php, që cookie-t e sesionit të kenë HttpOnly/SameSite.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Ndalon çdo kërkesë POST pa token të vlefshëm (403). Kërkesat GET nuk preken.
 * Kur $json = true, përgjigjja kthehet si JSON (për endpoint-et AJAX).
 */
function csrf_verify(bool $json = false): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return;
    }

    $sent = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    $valid = is_string($sent)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $sent);

    if (!$valid) {
        error_log('CSRF: kërkesë e refuzuar në ' . ($_SERVER['REQUEST_URI'] ?? '?'));
        http_response_code(403);
        if ($json) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Token CSRF mungon ose është i pavlefshëm.']);
        } else {
            echo 'Kërkesa u refuzua: token CSRF mungon ose është i pavlefshëm.';
        }
        exit;
    }
}
