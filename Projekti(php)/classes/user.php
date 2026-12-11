<?php
require_once __DIR__ . "/../db.php";

class User {
    public static function clean($value) {
        return trim((string)$value);
    }

    public static function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function findByEmail($email) {
        $db = getDB();
        $stmt = $db->prepare(
            "SELECT id, emri, mbiemri, email, password_hash, telefoni, qyteti, role
             FROM users
             WHERE email = :email
             LIMIT 1"
        );
        $stmt->execute(["email" => $email]);
        return $stmt->fetch();
    }

    public static function emailExists($email) {
        return self::findByEmail($email) !== false;
    }

    public static function all() {
        $db = getDB();
        $stmt = $db->prepare(
            "SELECT id, emri, mbiemri, email, telefoni, qyteti, role, created_at
             FROM users
             ORDER BY created_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function countByRole($role) {
        $db = getDB();
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE role = :role");
        $stmt->execute(["role" => $role]);
        return (int)$stmt->fetchColumn();
    }

    public static function findById($id) {
        $db = getDB();
        $stmt = $db->prepare(
            "SELECT id, emri, mbiemri, email, telefoni, qyteti, role
             FROM users
             WHERE id = :id
             LIMIT 1"
        );
        $stmt->execute(["id" => $id]);
        return $stmt->fetch();
    }

    public static function deleteById($id) {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(["id" => $id]);
    }

    // --- METODA E RE E SHTUAR PËR NDRYSHIMIN E ROLIT ---
    public static function updateRole($id, $newRole) {
        $db = getDB();
        $stmt = $db->prepare(
            "UPDATE users 
             SET role = :role 
             WHERE id = :id"
        );
        return $stmt->execute([
            "id" => (int)$id,
            "role" => $newRole
        ]);
    }

    public static function create($data) {
        $db = getDB();
        $stmt = $db->prepare(
            "INSERT INTO users
                (emri, mbiemri, email, password_hash, telefoni, qyteti, license_photo, role)
             VALUES
                (:emri, :mbiemri, :email, :password_hash, :telefoni, :qyteti, :license_photo, :role)"
        );

        return $stmt->execute([
            "emri" => $data["emri"],
            "mbiemri" => $data["mbiemri"],
            "email" => $data["email"],
            "password_hash" => password_hash($data["password"], PASSWORD_DEFAULT),
            "telefoni" => $data["telefoni"],
            "qyteti" => $data["qyteti"],
            "license_photo" => $data["license_photo"] ?? null,
            "role" => $data["role"] ?? "user"
        ]);
    }

    public static function update($id, $data) {
        $db = getDB();
        $stmt = $db->prepare(
            "UPDATE users
             SET emri = :emri,
                 mbiemri = :mbiemri,
                 email = :email,
                 telefoni = :telefoni,
                 qyteti = :qyteti,
                 role = :role
             WHERE id = :id"
        );

        return $stmt->execute([
            "id" => $id,
            "emri" => $data["emri"],
            "mbiemri" => $data["mbiemri"],
            "email" => $data["email"],
            "telefoni" => $data["telefoni"],
            "qyteti" => $data["qyteti"],
            "role" => $data["role"] ?? "user"
        ]);
    }

    public static function authenticate($email, $password) {
        $user = self::findByEmail($email);

        if (!$user || !password_verify($password, $user["password_hash"])) {
            self::logLogin(null, $email, false);
            return false;
        }

        self::logLogin((int)$user["id"], $email, true);
        unset($user["password_hash"]);
        return $user;
    }

    public static function logLogin($userId, $email, $success) {
        try {
            $db = getDB();
            $stmt = $db->prepare(
                "INSERT INTO login_logs (user_id, email, success, ip_address)
                 VALUES (:user_id, :email, :success, :ip_address)"
            );
            $stmt->execute([
                "user_id" => $userId,
                "email" => $email,
                "success" => $success ? 1 : 0,
                "ip_address" => $_SERVER["REMOTE_ADDR"] ?? null
            ]);
        } catch (PDOException $e) {
            // Login nuk duhet te bllokohet nese log-u deshton.
        }
    }

    public static function createRememberToken($userId) {
        $selector = bin2hex(random_bytes(8));
        $validator = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", time() + (86400 * 7));

        $db = getDB();
        $stmt = $db->prepare(
            "INSERT INTO remember_tokens (user_id, selector, validator_hash, expires_at)
             VALUES (:user_id, :selector, :validator_hash, :expires_at)"
        );
        $stmt->execute([
            "user_id" => $userId,
            "selector" => $selector,
            "validator_hash" => hash("sha256", $validator),
            "expires_at" => $expires
        ]);

        return $selector . ":" . $validator;
    }

    public static function findByRememberToken($cookieValue) {
        if (!$cookieValue || strpos($cookieValue, ":") === false) {
            return false;
        }

        [$selector, $validator] = explode(":", $cookieValue, 2);

        $db = getDB();
        $stmt = $db->prepare(
            "SELECT u.id, u.emri, u.mbiemri, u.email, u.telefoni, u.qyteti, u.role, rt.validator_hash
             FROM remember_tokens rt
             INNER JOIN users u ON u.id = rt.user_id
             WHERE rt.selector = :selector
               AND rt.expires_at > NOW()
             LIMIT 1"
        );
        $stmt->execute(["selector" => $selector]);
        $row = $stmt->fetch();

        if (!$row || !hash_equals($row["validator_hash"], hash("sha256", $validator))) {
            self::deleteRememberToken($cookieValue);
            return false;
        }

        unset($row["validator_hash"]);
        return $row;
    }

    public static function deleteRememberToken($cookieValue) {
        if (!$cookieValue || strpos($cookieValue, ":") === false) {
            return;
        }

        [$selector] = explode(":", $cookieValue, 2);
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM remember_tokens WHERE selector = :selector");
        $stmt->execute(["selector" => $selector]);
    }
}
?>