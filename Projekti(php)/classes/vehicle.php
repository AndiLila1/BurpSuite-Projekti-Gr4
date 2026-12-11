<?php
require_once __DIR__ . "/../db.php";

class Vehicle {
    public static function all() {
        $db = getDB();
        $stmt = $db->prepare(
            "SELECT id, marka, modeli, kategoria, fuqia, karburanti, cmimi_ditor, modeli_viti, foto_kryesore, disponueshme, created_at
             FROM veturat
             ORDER BY created_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function findById($id) {
        $db = getDB();
        $stmt = $db->prepare(
            "SELECT id, marka, modeli, kategoria, fuqia, karburanti, cmimi_ditor, modeli_viti, foto_kryesore, disponueshme
             FROM veturat
             WHERE id = :id
             LIMIT 1"
        );
        $stmt->execute(["id" => $id]);
        return $stmt->fetch();
    }

    public static function create(array $data) {
        $db = getDB();
        $stmt = $db->prepare(
            "INSERT INTO veturat (marka, modeli, kategoria, fuqia, karburanti, cmimi_ditor, modeli_viti, foto_kryesore, disponueshme)
             VALUES (:marka, :modeli, :kategoria, :fuqia, :karburanti, :cmimi_ditor, :modeli_viti, :foto_kryesore, :disponueshme)"
        );
        return $stmt->execute([
            "marka" => $data["marka"],
            "modeli" => $data["modeli"],
            "kategoria" => $data["kategoria"],
            "fuqia" => $data["fuqia"],
            "karburanti" => $data["karburanti"],
            "cmimi_ditor" => $data["cmimi_ditor"] ?? $data["cmimi"] ?? null,
            "modeli_viti" => $data["modeli_viti"] ?? null,
            "foto_kryesore" => $data["foto_kryesore"] ?? $data["image_path"] ?? null,
            "disponueshme" => isset($data["disponueshme"]) ? (int) $data["disponueshme"] : 1
        ]);
    }

    public static function deleteById($id) {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM veturat WHERE id = :id");
        return $stmt->execute(["id" => $id]);
    }

    public static function update($id, array $data) {
        $db = getDB();
        $stmt = $db->prepare(
            "UPDATE veturat
             SET marka = :marka,
                 modeli = :modeli,
                 kategoria = :kategoria,
                 fuqia = :fuqia,
                 karburanti = :karburanti,
                 cmimi_ditor = :cmimi_ditor,
                 modeli_viti = :modeli_viti,
                 foto_kryesore = :foto_kryesore,
                 disponueshme = :disponueshme
             WHERE id = :id"
        );
        return $stmt->execute([
            "id" => $id,
            "marka" => $data["marka"],
            "modeli" => $data["modeli"],
            "kategoria" => $data["kategoria"],
            "fuqia" => $data["fuqia"],
            "karburanti" => $data["karburanti"],
            "cmimi_ditor" => $data["cmimi_ditor"],
            "modeli_viti" => $data["modeli_viti"] ?? null,
            "foto_kryesore" => $data["foto_kryesore"] ?? null,
            "disponueshme" => isset($data["disponueshme"]) ? (int) $data["disponueshme"] : 1
        ]);
    }
}
