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
    log_action('UPDATE', 'about', 'FAIL', 'Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    log_action('UPDATE', 'about', 'FAIL', 'Invalid request method');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$id = intval($_POST['id'] ?? 0);
$title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
$content = $_POST['content'] ?? '';
$existing_image = $_POST['existing_image'] ?? null;

// validate inputs
if ($id <= 0) {
    log_action('UPDATE', 'about', 'FAIL', "Invalid ID: $id");
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit();
}

// get current image
$current_query = "SELECT image FROM about WHERE id = $id";
$current_result = mysqli_query($conn, $current_query);
$current = mysqli_fetch_assoc($current_result);
$image_path = $current['image'] ?? null;

// handle new image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../../uploads/about/';
    
    // delete old image
    if ($image_path && file_exists('../../' . $image_path)) {
        unlink('../../' . $image_path);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        log_action('UPDATE', 'about', 'FAIL', "Invalid image format for ID: $id");
        echo json_encode(['success' => false, 'message' => 'Invalid image format']);
        exit();
    }
    
    $filename = 'about_' . time() . '_' . uniqid() . '.' . $file_extension;
    $target_path = $upload_dir . $filename;
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
        $image_path = 'uploads/about/' . $filename;
    }
} elseif (empty($existing_image) && $image_path) {
    // user removed the image
    if (file_exists('../../' . $image_path)) {
        unlink('../../' . $image_path);
    }
    $image_path = null;
}

// update database
$query = "UPDATE about SET 
          title = '$title',
          content = '$content',
          image = " . ($image_path ? "'$image_path'" : "NULL") . "
          WHERE id = $id";

if (mysqli_query($conn, $query)) {
    log_action('UPDATE', 'about', 'SUCCESS', "Entry with ID: $id updated");
    echo json_encode([
        'success' => true,
        'message' => 'Entry updated successfully'
    ]);
} else {
    $error_message = mysqli_error($conn);
    log_action('UPDATE', 'about', 'FAIL', "Database error for ID: $id - $error_message");
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $error_message
    ]);
}
?>