<?php
require_once __DIR__ . "/../db.php";

class Contact {
    public static function all() {
        $db = getDB();
        $stmt = $db->prepare(
            "SELECT id, user_id, emri, mbiemri, email, telefoni, message, created_at
             FROM kontakti
             ORDER BY created_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function findById($id) {
        $db = getDB();
        $stmt = $db->prepare(
            "SELECT id, user_id, emri, mbiemri, email, telefoni, message, created_at
             FROM kontakti
             WHERE id = :id
             LIMIT 1"
        );
        $stmt->execute(["id" => $id]);
        return $stmt->fetch();
    }

    public static function create($data) {
        $db = getDB();
        $stmt = $db->prepare(
            "INSERT INTO kontakti (user_id, emri, mbiemri, email, telefoni, message, ip_address)
             VALUES (:user_id, :emri, :mbiemri, :email, :telefoni, :message, :ip_address)"
        );
        return $stmt->execute([
            "user_id" => $data["user_id"],
            "emri" => $data["emri"],
            "mbiemri" => $data["mbiemri"],
            "email" => $data["email"],
            "telefoni" => $data["telefoni"],
            "message" => $data["message"],
            "ip_address" => $data["ip_address"] ?? null
        ]);
    }

    public static function update($id, $data) {
        $db = getDB();
        $stmt = $db->prepare(
            "UPDATE kontakti
             SET emri = :emri,
                 mbiemri = :mbiemri,
                 email = :email,
                 telefoni = :telefoni,
                 message = :message
             WHERE id = :id"
        );
        return $stmt->execute([
            "id" => $id,
            "emri" => $data["emri"],
            "mbiemri" => $data["mbiemri"],
            "email" => $data["email"],
            "telefoni" => $data["telefoni"],
            "message" => $data["message"]
        ]);
    }

    public static function deleteById($id) {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM kontakti WHERE id = :id");
        return $stmt->execute(["id" => $id]);
    }
}
?>