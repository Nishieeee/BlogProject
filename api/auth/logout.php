<?php 

    session_start();
    session_destroy();
    unset($_SESSION['username']);
    unset($_SESSION['id']);
    echo json_encode([
        'success' => true
    ]);

?>