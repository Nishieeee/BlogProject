<?php 

    include __DIR__ . "/../config/db.php";

    header("Content-Type: application/json");

    if($_SERVER['REQUEST_METHOD'] !== "POST") {
        echo json_encode(["error" => "Invalid request Method"]);
        exit;
    }
    $data = json_decode(file_get_contents("php://input"), true);

    if(!isset($data['post_id'])) {
        echo json_encode(["error" => "Missing post id"]);
        exit;
    }

    $post_id = intval($data['post_id']);

    $sql = "UPDATE posts SET likes = likes + 1 WHERE id = $post_id";

    if($conn->query($sql)) {
        $result = $conn->query("SELECT likes FROM posts WHERE id = $post_id");

        $row = $result->fetch_assoc();

        echo json_encode([
            "success" => true,
            "likes" => $row['likes']
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "error" => $conn->error
        ]);
    }

?>