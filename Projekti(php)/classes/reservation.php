<?php
require_once __DIR__ . "/../db.php";

class Reservation {
    public static function all() {
        $db = getDB();
        $stmt = $db->prepare(
            "SELECT r.id, r.user_id, r.vetura_id, r.lokacioni_pranimit, r.lokacioni_dorezimit,
                    r.data_pranimit, r.data_dorezimit, r.ditet, r.cmimi_total, r.statusi,
                    u.emri AS user_emri, u.mbiemri AS user_mbiemri, u.email AS user_email,
                    v.marka AS vehicle_marka, v.modeli AS vehicle_modeli
             FROM rezervimet r
             LEFT JOIN users u ON r.user_id = u.id
             LEFT JOIN veturat v ON r.vetura_id = v.id
             ORDER BY r.created_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function updateStatus($id, $status) {
        $allowed = ['pending', 'accepted', 'refused'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $db = getDB();
        $stmt = $db->prepare("UPDATE rezervimet SET statusi = :statusi WHERE id = :id");
        return $stmt->execute(['id' => $id, 'statusi' => $status]);
    }

    public static function deleteById($id) {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM rezervimet WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function deleteRefused() {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM rezervimet WHERE statusi = :statusi");
        return $stmt->execute(['statusi' => 'refused']);
    }
}
