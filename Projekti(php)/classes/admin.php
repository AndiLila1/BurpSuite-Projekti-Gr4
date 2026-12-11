<?php
require_once __DIR__ . "/user.php";

class Admin extends User {
    public static function isAdmin($user) {
        return isset($user["role"]) && $user["role"] === "admin";
    }

    public static function requireAdminRole($user) {
        return self::isAdmin($user);
    }
}
?>
