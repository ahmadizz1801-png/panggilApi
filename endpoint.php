<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Jawab preflight CORS (jika ada)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

include("cnn.php"); // mesti sediakan $conn

$cari = trim($_POST['cari'] ?? '');

// Jika tiada input
if ($cari === '') {
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'code'    => 400,
        'message' => 'Parameter cari diperlukan.',
        'data'    => null
    ]);
    exit;
}

// Prepared statement (selamat daripada SQL injection)
$sql  = "SELECT * FROM `ahmad` WHERE `ic` LIKE ? OR `nama` LIKE ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'code'    => 500,
        'message' => 'Database query failed: ' . mysqli_error($conn),
        'data'    => null
    ]);
    mysqli_close($conn);
    exit;
}

$like = "%" . $cari . "%";
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

http_response_code(200);
echo json_encode([
    'status'  => 'success',
    'code'    => 200,
    'message' => count($data) > 0 ? 'Data retrieved successfully.' : 'No Data Found.',
    'data'    => $data
]);

mysqli_stmt_close($stmt);
mysqli_close($conn);