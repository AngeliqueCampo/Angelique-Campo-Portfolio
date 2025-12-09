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

if (!isLoggedIn()) {
    log_action('DELETE', 'skills', 'FAIL', 'Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    log_action('DELETE', 'skills', 'FAIL', 'Invalid request method');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    log_action('DELETE', 'skills', 'FAIL', "Invalid ID: $id");
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit();
}

// get icon path before deleting
$query = "SELECT icon FROM skills WHERE id = $id";
$result = mysqli_query($conn, $query);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    log_action('DELETE', 'skills', 'FAIL', "Item not found with ID: $id");
    echo json_encode(['success' => false, 'message' => 'Item not found']);
    exit();
}

// delete icon file if exists
if ($item['icon'] && file_exists('../../' . $item['icon'])) {
    unlink('../../' . $item['icon']);
}

// delete from database
$delete_query = "DELETE FROM skills WHERE id = $id";

if (mysqli_query($conn, $delete_query)) {
    log_action('DELETE', 'skills', 'SUCCESS', "Entry with ID: $id deleted");
    echo json_encode([
        'success' => true,
        'message' => 'Entry deleted successfully'
    ]);
} else {
    $error_message = mysqli_error($conn);
    log_action('DELETE', 'skills', 'FAIL', "Database error for ID: $id - $error_message");
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $error_message
    ]);
}
?>