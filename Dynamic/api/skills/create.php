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
    log_action('CREATE', 'skills', 'FAIL', 'Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    log_action('CREATE', 'skills', 'FAIL', 'Invalid request method');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$category = mysqli_real_escape_string($conn, trim($_POST['category'] ?? ''));
$skill_name = mysqli_real_escape_string($conn, trim($_POST['skill_name'] ?? ''));
$icon = mysqli_real_escape_string($conn, trim($_POST['icon'] ?? ''));

// get next display order
$order_query = "SELECT MAX(display_order) as max_order FROM skills";
$order_result = mysqli_query($conn, $order_query);
$order_row = mysqli_fetch_assoc($order_result);
$display_order = ($order_row['max_order'] ?? 0) + 1;

// insert into database
$query = "INSERT INTO skills (category, skill_name, icon, display_order) 
          VALUES ('$category', '$skill_name', '$icon', $display_order)";

if (mysqli_query($conn, $query)) {
    $new_id = mysqli_insert_id($conn);
    log_action('CREATE', 'skills', 'SUCCESS', "New entry created with ID: $new_id");
    echo json_encode([
        'success' => true,
        'message' => 'Skill entry created successfully',
        'id' => $new_id
    ]);
} else {
    $error_message = mysqli_error($conn);
    log_action('CREATE', 'skills', 'FAIL', "Database error: $error_message");
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $error_message
    ]);
}
?>