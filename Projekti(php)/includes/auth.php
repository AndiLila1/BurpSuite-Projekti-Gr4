<?php
require_once __DIR__ . "/security.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../classes/user.php";

function loginFromRememberCookie() {
    if (isset($_SESSION["user"]) || !isset($_COOKIE["remember_token"])) {
        return;
    }

    try {
        $user = User::findByRememberToken($_COOKIE["remember_token"]);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id" => $user["id"],
                "emri" => $user["emri"],
                "mbiemri" => $user["mbiemri"],
                "email" => $user["email"],
                "telefoni" => $user["telefoni"],
                "qyteti" => $user["qyteti"],
                "role" => $user["role"]
            ];
        }
    } catch (PDOException $e) {
        return;
    }
}

function requireLogin() {
    loginFromRememberCookie();

    if (!isset($_SESSION["user"])) {
        header("Location: Kyqu.php");
        exit;
    }
}

function currentUser() {
    loginFromRememberCookie();

    return $_SESSION["user"] ?? null;
}
function requireAdmin() {
    requireLogin();

    if (($_SESSION["user"]["role"] ?? "") !== "admin") {
        http_response_code(403);
        echo "Nuk keni akses!";
        exit;
    }
}
?>
