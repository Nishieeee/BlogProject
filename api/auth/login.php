<?php 

    include __DIR__ . "/../../config/db.php";
    session_start();

    if($_SERVER['REQUEST_METHOD'] === 'POST') {

        $username = $conn->real_escape_string($_POST['username']);
        $password = $_POST['password'];
 
        $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
        $result = $conn->query($sql);

        if($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if($password == $user['password']) {
                $_SESSION['id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                echo json_encode([
                    "success" => true,
                    "id" => $user['id'],
                    "username" => $user['username']
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "error" => "Invalid Password"
                ]);
            }
        } else {
            echo json_encode([
                "success" => "false",
                "error" => "User not Found"
            ]);
        }
    }
?>