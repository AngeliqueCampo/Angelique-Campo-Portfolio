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
    log_action('CREATE', 'about', 'FAIL', 'Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    log_action('CREATE', 'about', 'FAIL', 'Invalid request method');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
$content = $_POST['content'] ?? '';
$image_path = null;

// validate inputs
if (empty($title) || empty($content)) {
    log_action('CREATE', 'about', 'FAIL', 'Title and content are required');
    echo json_encode(['success' => false, 'message' => 'Title and content are required']);
    exit();
}

// handle image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../../uploads/about/';
    
    // create directory if it doesn't exist
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        log_action('CREATE', 'about', 'FAIL', 'Invalid image format');
        echo json_encode(['success' => false, 'message' => 'Invalid image format']);
        exit();
    }
    
    // generate unique filename
    $filename = 'about_' . time() . '_' . uniqid() . '.' . $file_extension;
    $target_path = $upload_dir . $filename;
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
        $image_path = 'uploads/about/' . $filename;
    } else {
        log_action('CREATE', 'about', 'FAIL', 'Failed to upload image');
        echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
        exit();
    }
}

// get next display order
$order_query = "SELECT MAX(display_order) as max_order FROM about";
$order_result = mysqli_query($conn, $order_query);
$order_row = mysqli_fetch_assoc($order_result);
$display_order = ($order_row['max_order'] ?? 0) + 1;

// insert into database
$query = "INSERT INTO about (title, content, image, display_order) 
          VALUES ('$title', '$content', " . 
          ($image_path ? "'$image_path'" : "NULL") . 
          ", $display_order)";

if (mysqli_query($conn, $query)) {
    $new_id = mysqli_insert_id($conn);
    log_action('CREATE', 'about', 'SUCCESS', "New entry created with ID: $new_id");
    echo json_encode([
        'success' => true,
        'message' => 'Entry created successfully',
        'id' => $new_id
    ]);
} else {
    $error_message = mysqli_error($conn);
    log_action('CREATE', 'about', 'FAIL', "Database error: $error_message");
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $error_message
    ]);
}
?>