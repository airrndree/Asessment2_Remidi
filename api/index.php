<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../Models/LaporanModel.php';
require_once __DIR__ . '/../Models/UserModel.php';

$method     = $_SERVER['REQUEST_METHOD'];
$requestUri = $_SERVER['REQUEST_URI'];

$basePath   = '/smartcampus_facility/api';
$path       = parse_url($requestUri, PHP_URL_PATH);
$path       = str_replace($basePath, '', $path);
$segments   = array_filter(explode('/', trim($path, '/')));
$segments   = array_values($segments);

$resource   = $segments[0] ?? '';
$id         = isset($segments[1]) ? intval($segments[1]) : null;

$model = new LaporanModel();

function respond($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function getBody() {
    $raw = file_get_contents('php://input');
    return json_decode($raw, true) ?? $_POST;
}

if ($resource !== 'laporan') {
    respond(['error' => 'Endpoint tidak ditemukan'], 404);
}

switch ($method) {

    case 'GET':
        if ($id) {
            $laporan = $model->getById($id);
            if (!$laporan) respond(['error' => 'Laporan tidak ditemukan'], 404);
            respond(['status' => 'success', 'data' => $laporan]);
        } else {
            $data = $model->getAll();
            respond(['status' => 'success', 'total' => count($data), 'data' => $data]);
        }
        break;

    case 'POST':
       
        $lokasi  = trim($_POST['lokasi_fasilitas'] ?? '');
        $waktu   = trim($_POST['waktu_laporan'] ?? '');
        $jumlah  = intval($_POST['jumlah_fasilitas_rusak'] ?? 0);
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $user_id   = intval($_POST['user_id'] ?? 0);

        if (!$lokasi || !$waktu || $jumlah < 1 || !$deskripsi || !$user_id) {
            respond(['error' => 'Field lokasi_fasilitas, waktu_laporan, jumlah_fasilitas_rusak, deskripsi, user_id wajib diisi'], 422);
        }

        
        $foto = 'default.jpg';
        if (!empty($_FILES['foto_bukti']['name'])) {
            $allowedExts = ['jpg','jpeg','png'];
            $ext = strtolower(pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExts)) {
                respond(['error' => 'Format file harus JPG, JPEG, atau PNG'], 422);
            }
            $filename = uniqid('api_', true) . '.' . $ext;
            $dest     = UPLOAD_DIR . $filename;
            if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
            if (move_uploaded_file($_FILES['foto_bukti']['tmp_name'], $dest)) {
                $foto = $filename;
            }
        }

        $newId = $model->create($user_id, $lokasi, $waktu, $jumlah, $deskripsi, $foto);
        if (!$newId) respond(['error' => 'Gagal menyimpan laporan'], 500);

        $created = $model->getById($newId);
        respond(['status' => 'success', 'message' => 'Laporan berhasil ditambahkan', 'data' => $created], 201);
        break;

    
    case 'PUT':
    case 'PATCH':
        if (!$id) respond(['error' => 'ID laporan diperlukan'], 400);
        $existing = $model->getById($id);
        if (!$existing) respond(['error' => 'Laporan tidak ditemukan'], 404);

       
        $body    = getBody();
        $lokasi  = trim($body['lokasi_fasilitas'] ?? $existing['lokasi_fasilitas']);
        $waktu   = trim($body['waktu_laporan'] ?? $existing['waktu_laporan']);
        $jumlah  = intval($body['jumlah_fasilitas_rusak'] ?? $existing['jumlah_fasilitas_rusak']);
        $deskripsi = trim($body['deskripsi'] ?? $existing['deskripsi']);
        $foto    = $existing['foto_bukti'];

        if ($jumlah < 1) respond(['error' => 'Jumlah fasilitas rusak minimal 1'], 422);

        $model->update($id, $lokasi, $waktu, $jumlah, $deskripsi, $foto);
        $updated = $model->getById($id);
        respond(['status' => 'success', 'message' => 'Laporan berhasil diperbarui', 'data' => $updated]);
        break;

    case 'DELETE':
        if (!$id) respond(['error' => 'ID laporan diperlukan'], 400);
        $existing = $model->getById($id);
        if (!$existing) respond(['error' => 'Laporan tidak ditemukan'], 404);

      
        $filePath = UPLOAD_DIR . $existing['foto_bukti'];
        if (file_exists($filePath) && $existing['foto_bukti'] !== 'default.jpg') {
            unlink($filePath);
        }
        $model->delete($id);
        respond(['status' => 'success', 'message' => 'Laporan berhasil dihapus']);
        break;

    default:
        respond(['error' => 'Method tidak didukung'], 405);
}
