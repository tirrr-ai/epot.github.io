<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/koneksi.php';

$sql = "SELECT 
            SUM(CASE WHEN paslon = 1 THEN 1 ELSE 0 END) AS paslon_1,
            SUM(CASE WHEN paslon = 2 THEN 1 ELSE 0 END) AS paslon_2,
            SUM(CASE WHEN paslon = 3 THEN 1 ELSE 0 END) AS paslon_3,
            SUM(CASE WHEN paslon = 0 THEN 1 ELSE 0 END) AS belum_memilih,
            COUNT(*) AS total_dpt
        FROM epot";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Gagal mengambil data hasil suara.'
    ]);
    exit;
}

$row = $result->fetch_assoc();
$totalDpt = max(1, (int)$row['total_dpt']);

$p1 = (int)$row['paslon_1'];
$p2 = (int)$row['paslon_2'];
$p3 = (int)$row['paslon_3'];
$bm = (int)$row['belum_memilih'];

echo json_encode([
    'status'    => 'success',
    'total_dpt' => (int)$row['total_dpt'],
    'data'      => [
        [
            'key'            => 'paslon_1',
            'label'          => 'Paslon 1',
            'jumlah'         => $p1,
            'persentase'     => round(($p1 / $totalDpt) * 100, 1),
            'isBelumMemilih' => false
        ],
        [
            'key'            => 'paslon_2',
            'label'          => 'Paslon 2',
            'jumlah'         => $p2,
            'persentase'     => round(($p2 / $totalDpt) * 100, 1),
            'isBelumMemilih' => false
        ],
        [
            'key'            => 'paslon_3',
            'label'          => 'Paslon 3',
            'jumlah'         => $p3,
            'persentase'     => round(($p3 / $totalDpt) * 100, 1),
            'isBelumMemilih' => false
        ],
        [
            'key'            => 'belum_memilih',
            'label'          => 'Golput',
            'jumlah'         => $bm,
            'persentase'     => round(($bm / $totalDpt) * 100, 1),
            'isBelumMemilih' => true
        ]
    ]
]);

$conn->close();
?>