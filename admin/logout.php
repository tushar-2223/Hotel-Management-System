<?php
    session_start();
    include '../config.php';
    if (empty($_SESSION['usermail'])) {
        header("Location: ../index.php");
        exit();
    }
?>
