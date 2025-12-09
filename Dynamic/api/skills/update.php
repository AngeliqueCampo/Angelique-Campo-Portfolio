<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$id = intval($_POST['id'] ?? 0);
$category = mysqli_real_escape_string($conn, trim($_POST['category'] ?? ''));
$skill_name = mysqli_real_escape_string($conn, trim($_POST['skill_name'] ?? ''));
$icon = mysqli_real_escape_string($conn, trim($_POST['icon'] ?? ''));

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit();
}

// update database
$query = "UPDATE skills SET 
          category = '$category',
          skill_name = '$skill_name',
          icon = '$icon'
          WHERE id = $id";

if (mysqli_query($conn, $query)) {
    echo json_encode([
        'success' => true,
        'message' => 'Entry updated successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . mysqli_error($conn)
    ]);
}
?>