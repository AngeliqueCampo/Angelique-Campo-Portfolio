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
    log_action('CREATE', 'education', 'FAIL', 'Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    log_action('CREATE', 'education', 'FAIL', 'Invalid request method');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$type = mysqli_real_escape_string($conn, trim($_POST['type'] ?? ''));
$institution = mysqli_real_escape_string($conn, trim($_POST['institution'] ?? ''));
$degree = mysqli_real_escape_string($conn, trim($_POST['degree'] ?? ''));
$field = mysqli_real_escape_string($conn, trim($_POST['field'] ?? ''));
$start_year = mysqli_real_escape_string($conn, trim($_POST['start_year'] ?? ''));
$end_year = mysqli_real_escape_string($conn, trim($_POST['end_year'] ?? ''));
$description = $_POST['description'] ?? '';
$image_path = null;

// handle empty content from QuillJS
if ($description === '<p><br></p>') {
    $description = '';
}

// handle image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../../uploads/education/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        log_action('CREATE', 'education', 'FAIL', 'Invalid image format');
        echo json_encode(['success' => false, 'message' => 'Invalid image format']);
        exit();
    }
    
    $filename = 'education_' . time() . '_' . uniqid() . '.' . $file_extension;
    $target_path = $upload_dir . $filename;
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
        $image_path = 'uploads/education/' . $filename;
    } else {
        log_action('CREATE', 'education', 'FAIL', 'Failed to upload image');
        echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
        exit();
    }
}

// get next display order
$order_query = "SELECT MAX(display_order) as max_order FROM education";
$order_result = mysqli_query($conn, $order_query);
$order_row = mysqli_fetch_assoc($order_result);
$display_order = ($order_row['max_order'] ?? 0) + 1;

// insert into database
$query = "INSERT INTO education (type, institution, degree, field, start_year, end_year, description, image, display_order) 
          VALUES ('$type', '$institution', '$degree', '$field', '$start_year', '$end_year', '$description', " . 
          ($image_path ? "'$image_path'" : "NULL") . 
          ", $display_order)";

if (mysqli_query($conn, $query)) {
    $new_id = mysqli_insert_id($conn);
    log_action('CREATE', 'education', 'SUCCESS', "New entry created with ID: $new_id");
    echo json_encode([
        'success' => true,
        'message' => 'Education entry created successfully',
        'id' => $new_id
    ]);
} else {
    $error_message = mysqli_error($conn);
    log_action('CREATE', 'education', 'FAIL', "Database error: $error_message");
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $error_message
    ]);
}
?>