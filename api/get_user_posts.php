<?php 
    session_start();
    include __DIR__ . "/../config/db.php";

    header("Content-Type: application/json;charset=UTF-8");

    if(!isset($_SESSION['id'])) {
        echo json_encode([
            "success" => false,
            "error"=> "Not logged in"]);
        exit;
    }

    $user_id = intval($_SESSION['id']);

    $sql = "SELECT * FROM posts WHERE user_id = '$user_id' ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if(!$result) {
        echo json_encode([
            "error" => "Query failed: " . $conn->error
        ]);
    }

    $posts = [];
    while($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }

    echo json_encode($posts);
?>