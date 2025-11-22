<?php
    session_start();
    
    if (isset($_POST['logout'])) {
        session_destroy();
        $_SESSION['message'] = 'Vous avez été déconnecté';
        header("Location: login.php");
        exit();
    }
?>