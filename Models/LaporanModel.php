<?php

class LaporanModel {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public static function tentukanStatus($jumlah) {
        if ($jumlah >= 1 && $jumlah <= 2) {
            return 'Ringan';
        } elseif ($jumlah >= 3 && $jumlah <= 5) {
            return 'Sedang';
        } else {
            return 'Berat';
        }
    }

    public function getAll() {
        $result = $this->db->query("SELECT l.*, u.nama as nama_user FROM laporan l JOIN users u ON l.user_id = u.id ORDER BY l.waktu_laporan DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getByUser($user_id) {
        $stmt = $this->db->prepare("SELECT l.*, u.nama as nama_user FROM laporan l JOIN users u ON l.user_id = u.id WHERE l.user_id = ? ORDER BY l.waktu_laporan DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM laporan WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($user_id, $lokasi, $waktu, $jumlah, $deskripsi, $foto) {
        $status = self::tentukanStatus($jumlah);
        $stmt = $this->db->prepare("INSERT INTO laporan (user_id, lokasi_fasilitas, waktu_laporan, jumlah_fasilitas_rusak, status_kerusakan, deskripsi, foto_bukti) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issiiss", $user_id, $lokasi, $waktu, $jumlah, $status, $deskripsi, $foto);
        if ($stmt->execute()) {
            return $this->db->insert_id;
        }
        return false;
    }

    public function update($id, $lokasi, $waktu, $jumlah, $deskripsi, $foto) {
        $status = self::tentukanStatus($jumlah);
        $stmt = $this->db->prepare("UPDATE laporan SET lokasi_fasilitas=?, waktu_laporan=?, jumlah_fasilitas_rusak=?, status_kerusakan=?, deskripsi=?, foto_bukti=? WHERE id=?");
        $stmt->bind_param("ssisssi", $lokasi, $waktu, $jumlah, $status, $deskripsi, $foto, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM laporan WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

 
    public function countByUser($user_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM laporan WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }

    public function countByUserAndStatus($user_id, $status) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM laporan WHERE user_id = ? AND status_kerusakan = ?");
        $stmt->bind_param("is", $user_id, $status);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }

    public function getLatestByUser($user_id, $limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM laporan WHERE user_id = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->bind_param("ii", $user_id, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
