<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Hanya izinkan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Metode tidak diizinkan."]);
    exit;
}

$uploads_dir = "uploads/";

// Ambil nama berkas dari form
$filename = isset($_POST['filename']) ? trim($_POST['filename']) : '';

if ($filename === '') {
    echo json_encode(["success" => false, "message" => "Nama berkas tidak boleh kosong."]);
    exit;
}

// Keamanan: hapus path traversal (../, ..\, dll)
$filename = basename($filename);

// Tolak nama yang mencurigakan
if ($filename === '' || $filename === '.' || $filename === '..') {
    echo json_encode(["success" => false, "message" => "Nama berkas tidak valid."]);
    exit;
}

$filePath = $uploads_dir . $filename;

// Pastikan file benar-benar ada di dalam uploads/
$realUploads = realpath($uploads_dir);
$realFile    = realpath($filePath);

if ($realFile === false || strpos($realFile, $realUploads) !== 0) {
    echo json_encode(["success" => false, "message" => "Berkas tidak ditemukan atau akses ditolak."]);
    exit;
}

if (!is_file($realFile)) {
    echo json_encode(["success" => false, "message" => "Berkas tidak ditemukan."]);
    exit;
}

// Hapus berkas
if (unlink($realFile)) {
    echo json_encode([
        "success"  => true,
        "message"  => "Berkas '$filename' berhasil dihapus.",
        "filename" => $filename,
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal menghapus berkas. Periksa izin folder."]);
}
?>
