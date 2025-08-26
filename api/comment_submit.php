<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include __DIR__ . "/../config/db.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success"=> false, "error"=> "Invalid Request Method"]);
    exit;
}

if (!isset($_POST['post_id']) || !isset($_POST['comment'])) {
    echo json_encode(["success" => false, "error" => "Missing post id or comment"]);
    exit;
}

$postId = intval($_POST['post_id']);
$comment = $conn->real_escape_string($_POST['comment']);
$name = $_SESSION['username'] ?? "Guest";

$sql = "INSERT INTO comments (post_id, name, comment, approved, created_at) 
        VALUES ($postId, '$name', '$comment', 0, NOW())";


if ($conn->query($sql)) {
    echo json_encode([
        "success"=>true,
        "id" => $conn->insert_id,
        "name" => $name,
        "comment" => $comment,
        "created_at" => date("Y-m-d H:i:s")
    ]);
} else {
    echo json_encode([
        "success" => false,
        "error" => $conn->error
    ]);
}
