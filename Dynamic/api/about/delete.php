<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Logging Function 
function log_action($action, $section, $status, $message = '') {
    $log_file = '../../logs.txt';
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[$timestamp] [$action] [$section] [$status] $message" . PHP_EOL;
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

header('Content-Type: application/json');

// check authentication
if (!isLoggedIn()) {
    log_action('DELETE', 'about', 'FAIL', 'Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    log_action('DELETE', 'about', 'FAIL', 'Invalid request method');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    log_action('DELETE', 'about', 'FAIL', "Invalid ID: $id");
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit();
}

// get image path before deleting
$query = "SELECT image FROM about WHERE id = $id";
$result = mysqli_query($conn, $query);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    log_action('DELETE', 'about', 'FAIL', "Item not found with ID: $id");
    echo json_encode(['success' => false, 'message' => 'Item not found']);
    exit();
}

// delete image file if exists
if ($item['image'] && file_exists('../../' . $item['image'])) {
    unlink('../../' . $item['image']);
}

// delete from database
$delete_query = "DELETE FROM about WHERE id = $id";

if (mysqli_query($conn, $delete_query)) {
    log_action('DELETE', 'about', 'SUCCESS', "Entry with ID: $id deleted");
    echo json_encode([
        'success' => true,
        'message' => 'Entry deleted successfully'
    ]);
} else {
    $error_message = mysqli_error($conn);
    log_action('DELETE', 'about', 'FAIL', "Database error for ID: $id - $error_message");
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $error_message
    ]);
}
?>