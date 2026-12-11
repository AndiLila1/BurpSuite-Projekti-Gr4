<?php
require_once __DIR__ . "/../includes/security.php";
session_start();
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../classes/vehicle.php";
require_once __DIR__ . "/../includes/csrf.php";

requireAdmin();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Metodë e papranueshme']);
    exit;
}

csrf_verify(true); // V8: token-i vjen nga fusha csrf_token ose header-i X-CSRF-Token

$action = $_POST['action'] ?? '';
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($action === 'delete' && $id > 0) {
    if (Vehicle::deleteById($id)) {
        echo json_encode(['success' => true]);
        exit;
    }

    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Fshirja dështoi.']);
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'error' => 'Kërkesë e pavlefshme.']);
exit;
