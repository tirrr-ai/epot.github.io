<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Metode permintaan tidak diizinkan.']);
    exit;
}

if (!isset($_SESSION['voter_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Silakan login kembali.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$paslon = filter_var($input['paslon'] ?? null, FILTER_VALIDATE_INT);
if (!in_array($paslon, [1, 2, 3], true)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Pilihan kandidat tidak valid.']);
    exit;
}

require_once __DIR__ . '/koneksi.php';

$voterId = (int) $_SESSION['voter_id'];
$stmt = $conn->prepare('UPDATE epot SET paslon = ? WHERE id = ? AND paslon = 0');
$stmt->bind_param('ii', $paslon, $voterId);
$stmt->execute();

if ($stmt->affected_rows === 1) {
    echo json_encode(['status' => 'success', 'message' => 'Suara Anda berhasil direkam!']);
} else {
    http_response_code(409);
    echo json_encode(['status' => 'error', 'message' => 'Suara gagal disimpan atau sudah digunakan.']);
}

$stmt->close();
$conn->close();
?>
