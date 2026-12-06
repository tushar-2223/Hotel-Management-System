<?php

include '../config.php';
session_start();
if (empty($_SESSION['usermail'])) {
    header("Location: ../index.php");
    exit;
}

$id = (int) $_GET['id'];

$roomdeletesql = "DELETE FROM staff WHERE id = $id";

$result = mysqli_query($conn, $roomdeletesql);

header("Location:staff.php");

?>