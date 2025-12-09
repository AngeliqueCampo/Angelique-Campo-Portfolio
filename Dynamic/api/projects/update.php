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
    log_action('UPDATE', 'projects', 'FAIL', 'Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    log_action('UPDATE', 'projects', 'FAIL', 'Invalid request method');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$id = intval($_POST['id'] ?? 0);
$type = mysqli_real_escape_string($conn, trim($_POST['type'] ?? 'academic'));
$title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
$company = mysqli_real_escape_string($conn, trim($_POST['company'] ?? ''));
$description = $_POST['description'] ?? '';
$technologies = mysqli_real_escape_string($conn, trim($_POST['technologies'] ?? ''));
$project_url = mysqli_real_escape_string($conn, trim($_POST['project_url'] ?? ''));
$github_url = mysqli_real_escape_string($conn, trim($_POST['github_url'] ?? ''));
$existing_image = $_POST['existing_image'] ?? null;

if ($id <= 0) {
    log_action('UPDATE', 'projects', 'FAIL', "Invalid ID: $id");
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit();
}

// handle empty content from QuillJS
if ($description === '<p><br></p>') {
    $description = '';
}

// get current image
$current_query = "SELECT image FROM projects WHERE id = $id";
$current_result = mysqli_query($conn, $current_query);
$current = mysqli_fetch_assoc($current_result);
$image_path = $current['image'] ?? null;

// handle new image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../../uploads/projects/';
    
    // delete old image
    if ($image_path && file_exists('../../' . $image_path)) {
        unlink('../../' . $image_path);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        log_action('UPDATE', 'projects', 'FAIL', "Invalid image format for ID: $id");
        echo json_encode(['success' => false, 'message' => 'Invalid image format']);
        exit();
    }
    
    $filename = 'project_' . time() . '_' . uniqid() . '.' . $file_extension;
    $target_path = $upload_dir . $filename;
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
        $image_path = 'uploads/projects/' . $filename;
    }
} elseif (empty($existing_image) && $image_path) {
    // user removed the image
    if (file_exists('../../' . $image_path)) {
        unlink('../../' . $image_path);
    }
    $image_path = null;
}

// update database
$query = "UPDATE projects SET 
          type = '$type',
          title = '$title',
          company = '$company',
          description = '$description',
          technologies = '$technologies',
          project_url = '$project_url',
          github_url = '$github_url',
          image = " . ($image_path ? "'$image_path'" : "NULL") . "
          WHERE id = $id";


if (mysqli_query($conn, $query)) {
    log_action('UPDATE', 'projects', 'SUCCESS', "Entry with ID: $id updated");
    echo json_encode([
        'success' => true,
        'message' => 'Entry updated successfully'
    ]);
} else {
    $error_message = mysqli_error($conn);
    log_action('UPDATE', 'projects', 'FAIL', "Database error for ID: $id - $error_message");
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $error_message
    ]);
}
?>