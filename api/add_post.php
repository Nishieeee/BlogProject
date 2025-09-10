<?php
include __DIR__ . "/../config/db.php";
session_start();

header("Content-Type: application/json");

// Ensure request is POST
if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    echo json_encode([
        "success" => false,
        "error" => "Invalid request method"
    ]);
    exit;
}

// Ensure user is logged in
if (!isset($_SESSION['id'])) {
    echo json_encode([
        "success" => false,
        "error" => "Not Logged In"
    ]);
    exit;
}

// Validate required fields
if (!isset($_POST['title']) || !isset($_POST['content'])) {
    echo json_encode([
        "success" => false,
        "error" => "Missing title and content"
    ]);
    exit;
}

$title = $conn->real_escape_string($_POST['title']);
$content = $conn->real_escape_string($_POST['content']);
$tag = isset($_POST['tag']) ? $conn->real_escape_string($_POST['tag']) : '';
$user_id = 3; 
$imagePath = null;

if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $targetDir = __DIR__ . '/../uploads/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $imagePath = "/uploads/" . $fileName;
    }
}
$user_id = $SESSION['id'] ?? 0;
$sql = "INSERT INTO posts (user_id, title, content, tags, image)
        VALUES ('$user_id' '$title', '$content', '$tag', " . 
        ($imagePath ? "'$imagePath'" : "NULL") . ")";

if ($conn->query($sql)) {
    echo json_encode([
        "success" => true,
        "post_id" => $conn->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "error" => $conn->error
    ]);
}
?>
