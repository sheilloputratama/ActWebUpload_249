<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$uploads_dir = "uploads/";

if (!is_dir($uploads_dir)) {
    echo json_encode(["success" => true, "files" => [], "total_size" => 0]);
    exit;
}

$files = [];
$scanItems = scandir($uploads_dir);

foreach ($scanItems as $item) {
    if ($item === '.' || $item === '..') continue;

    $filePath = $uploads_dir . $item;

    // Lewati direktori dan file tersembunyi
    if (!is_file($filePath) || str_starts_with($item, '.')) continue;

    $files[] = [
        "name"     => $item,
        "size"     => filesize($filePath),
        "modified" => filemtime($filePath),
        "type"     => mime_content_type($filePath) ?: 'application/octet-stream',
    ];
}

// Urutkan: berkas terbaru di atas
usort($files, fn($a, $b) => $b['modified'] - $a['modified']);

$totalSize = array_sum(array_column($files, 'size'));

echo json_encode([
    "success"    => true,
    "files"      => $files,
    "count"      => count($files),
    "total_size" => $totalSize,
]);
?>
