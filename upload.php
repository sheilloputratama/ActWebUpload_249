<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$target_dir = "uploads/";

// Pastikan folder uploads/ ada
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
}

// Validasi: file harus dikirim
if (!isset($_FILES["fileToUpload"]) || $_FILES["fileToUpload"]["error"] === UPLOAD_ERR_NO_FILE) {
    echo json_encode(["success" => false, "message" => "Tidak ada berkas yang dikirim."]);
    exit;
}

$file       = $_FILES["fileToUpload"];
$fileError  = $file["error"];
$fileSize   = $file["size"];
$fileName   = basename($file["name"]);
$fileType   = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

// Cek error upload PHP
if ($fileError !== UPLOAD_ERR_OK) {
    $phpErrors = [
        UPLOAD_ERR_INI_SIZE   => "Berkas melebihi batas upload_max_filesize di php.ini.",
        UPLOAD_ERR_FORM_SIZE  => "Berkas melebihi batas MAX_FILE_SIZE di form.",
        UPLOAD_ERR_PARTIAL    => "Berkas hanya terunggah sebagian.",
        UPLOAD_ERR_NO_TMP_DIR => "Folder sementara tidak ditemukan.",
        UPLOAD_ERR_CANT_WRITE => "Gagal menulis berkas ke disk.",
        UPLOAD_ERR_EXTENSION  => "Ekstensi PHP menghentikan unggahan.",
    ];
    $msg = $phpErrors[$fileError] ?? "Kesalahan unggahan tidak diketahui (kode: $fileError).";
    echo json_encode(["success" => false, "message" => $msg]);
    exit;
}

// Sanitasi nama berkas: hapus karakter berbahaya
$fileName = preg_replace('/[^a-zA-Z0-9._\- ]/', '_', $fileName);
$fileName = trim($fileName);

if ($fileName === '' || $fileName === '.') {
    echo json_encode(["success" => false, "message" => "Nama berkas tidak valid."]);
    exit;
}

// Tolak ekstensi berbahaya (keamanan dasar)
$blockedExtensions = ['php', 'php3', 'php4', 'php5', 'phtml', 'phar', 'exe', 'sh', 'bat', 'cmd', 'com', 'msi', 'vbs', 'js','pdf','doc','docx','xls','xlsx','ppt','pptx'];
if (in_array($fileType, $blockedExtensions)) {
    echo json_encode(["success" => false, "message" => "Tipe berkas '$fileType' tidak diizinkan."]);
    exit;
}

// Batas ukuran: 50 MB
$maxSize = 50 * 1024 * 1024;
if ($fileSize > $maxSize) {
    echo json_encode(["success" => false, "message" => "Berkas terlalu besar. Maks 50 MB."]);
    exit;
}

// Jika nama berkas sudah ada, tambahkan suffix unik
$target_file = $target_dir . $fileName;
if (file_exists($target_file)) {
    $info        = pathinfo($fileName);
    $baseName    = $info['filename'];
    $ext         = isset($info['extension']) ? '.' . $info['extension'] : '';
    $fileName    = $baseName . '_' . time() . $ext;
    $target_file = $target_dir . $fileName;
}

// Pindahkan berkas
if (move_uploaded_file($file["tmp_name"], $target_file)) {
    echo json_encode([
        "success"  => true,
        "message"  => "Berkas '$fileName' berhasil diunggah.",
        "filename" => $fileName,
        "size"     => $fileSize,
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal memindahkan berkas ke server."]);
}
?>
