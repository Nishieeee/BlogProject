<?php 

    include __DIR__ . "/../config/db.php";

    header("Content-Type: application/json; charset=UTF-8");

    if(!isset($_GET['post_id'])) {
        echo json_encode(["error" => "Missing Post id "]);
        exit;
    }

    $post_id = intval($_GET['post_id']);

    $sql = "SELECT * FROM comments WHERE post_id = $post_id ORDER BY created_at DESC";

    $result = $conn->query($sql);

    $comments = [];
    while($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }

    echo json_encode($comments);
?>