<?php
// api/parameter.php
require_once __DIR__ . '/../autoload/autoloads.php';
header('Content-Type: application/json');

if (!isset($_GET['jenis_id'])) {
    echo json_encode([]);
    exit;
}

$jenis_id = intval($_GET['jenis_id']);
$conn = (new Database())->getConnection();
$sql = "SELECT id, nama_parameter, satuan, nilai_min, nilai_max FROM parameter_pemeriksaan WHERE jenis_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $jenis_id);
$stmt->execute();
$result = $stmt->get_result();
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
