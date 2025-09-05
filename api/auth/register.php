<?php 

    include __DIR__ . "/../../config/db.php";
    

    if($_SERVER['REQUEST_METHOD'] === 'POST') {

        $username = $conn->real_escape_string($_POST['username']);
        
        $password = $_POST['password'];

        $sql = "INSERT INTO `users`( `username`, `password`, `created_at`) VALUES ('$username','$password',NOW())";

        
        if ($conn->query($sql)) {
            echo json_encode([
                "success" => true
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "error" => "Registration faled, Please Try again"
            ]);
        }
    }
?>