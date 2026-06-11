<?php

class LaporanController {
    private $laporanModel;

    public function __construct() {
        $this->laporanModel = new LaporanModel();
    }

    public function index() {
        $user_id  = $_SESSION['user']['id'];
        $laporans = $this->laporanModel->getByUser($user_id);
        require_once __DIR__ . '/../Views/laporan/index.php';
    }

    public function tambah() {
        $errors = [];
        $old    = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $lokasi  = trim($_POST['lokasi_fasilitas'] ?? '');
            $waktu   = trim($_POST['waktu_laporan'] ?? '');
            $jumlah  = intval($_POST['jumlah_fasilitas_rusak'] ?? 0);
            $deskripsi = trim($_POST['deskripsi'] ?? '');
            $user_id = $_SESSION['user']['id'];
            $old = compact('lokasi','waktu','jumlah','deskripsi');

            if (empty($lokasi)) $errors['lokasi'] = 'Lokasi wajib diisi.';
            if (empty($waktu)) $errors['waktu'] = 'Waktu laporan wajib diisi.';
            if ($jumlah < 1) $errors['jumlah'] = 'Jumlah fasilitas rusak minimal 1.';
            if (empty($deskripsi)) $errors['deskripsi'] = 'Deskripsi wajib diisi.';

            $foto = '';
            if (empty($_FILES['foto_bukti']['name'])) {
                $errors['foto'] = 'Foto bukti wajib diupload.';
            } else {
                $uploadResult = $this->uploadFoto($_FILES['foto_bukti']);
                if ($uploadResult['success']) {
                    $foto = $uploadResult['filename'];
                } else {
                    $errors['foto'] = $uploadResult['message'];
                }
            }

            if (empty($errors)) {
                $this->laporanModel->create($user_id, $lokasi, $waktu, $jumlah, $deskripsi, $foto);
                $_SESSION['success'] = 'Laporan berhasil ditambahkan.';
                header('Location: ' . BASE_URL . '?page=laporan');
                exit;
            }
        }

        require_once __DIR__ . '/../Views/laporan/tambah.php';
    }

    public function edit() {
        $id      = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $laporan = $this->laporanModel->getById($id);
        $errors  = [];

        if (!$laporan || $laporan['user_id'] != $_SESSION['user']['id']) {
            header('Location: ' . BASE_URL . '?page=laporan');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $lokasi    = trim($_POST['lokasi_fasilitas'] ?? '');
            $waktu     = trim($_POST['waktu_laporan'] ?? '');
            $jumlah    = intval($_POST['jumlah_fasilitas_rusak'] ?? 0);
            $deskripsi = trim($_POST['deskripsi'] ?? '');

            if (empty($lokasi)) $errors['lokasi'] = 'Lokasi wajib diisi.';
            if (empty($waktu)) $errors['waktu'] = 'Waktu laporan wajib diisi.';
            if ($jumlah < 1) $errors['jumlah'] = 'Jumlah fasilitas rusak minimal 1.';
            if (empty($deskripsi)) $errors['deskripsi'] = 'Deskripsi wajib diisi.';

            $foto = $laporan['foto_bukti']; 

            if (!empty($_FILES['foto_bukti']['name'])) {
                $uploadResult = $this->uploadFoto($_FILES['foto_bukti']);
                if ($uploadResult['success']) {
                    
                    $oldPath = UPLOAD_DIR . $laporan['foto_bukti'];
                    if (file_exists($oldPath)) unlink($oldPath);
                    $foto = $uploadResult['filename'];
                } else {
                    $errors['foto'] = $uploadResult['message'];
                }
            }

            if (empty($errors)) {
                $this->laporanModel->update($id, $lokasi, $waktu, $jumlah, $deskripsi, $foto);
                $_SESSION['success'] = 'Laporan berhasil diperbarui.';
                header('Location: ' . BASE_URL . '?page=laporan');
                exit;
            }

        
            $laporan = array_merge($laporan, [
                'lokasi_fasilitas'    => $lokasi,
                'waktu_laporan'       => $waktu,
                'jumlah_fasilitas_rusak' => $jumlah,
                'deskripsi'           => $deskripsi,
            ]);
        }

        require_once __DIR__ . '/../Views/laporan/edit.php';
    }

    public function hapus() {
        $id      = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $laporan = $this->laporanModel->getById($id);

        if ($laporan && $laporan['user_id'] == $_SESSION['user']['id']) {
            
            $filePath = UPLOAD_DIR . $laporan['foto_bukti'];
            if (file_exists($filePath)) unlink($filePath);
            $this->laporanModel->delete($id);
            $_SESSION['success'] = 'Laporan berhasil dihapus.';
        }

        header('Location: ' . BASE_URL . '?page=laporan');
        exit;
    }

    private function uploadFoto($file) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        $allowedExts  = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($file['type'], $allowedTypes) || !in_array($ext, $allowedExts)) {
            return ['success' => false, 'message' => 'Format file harus JPG, JPEG, atau PNG.'];
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            return ['success' => false, 'message' => 'Ukuran file maksimal 5MB.'];
        }

        $filename = uniqid('foto_', true) . '.' . $ext;
        $dest     = UPLOAD_DIR . $filename;

        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return ['success' => true, 'filename' => $filename];
        }
        return ['success' => false, 'message' => 'Gagal mengupload file.'];
    }
}
