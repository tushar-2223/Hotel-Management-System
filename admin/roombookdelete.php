<?php

include '../config.php';
session_start();
if (empty($_SESSION['usermail'])) {
    header("Location: ../index.php");
    exit;
}

$id = (int) $_GET['id'];

$deletesql = "DELETE FROM roombook WHERE id = $id";

$result = mysqli_query($conn, $deletesql);

header("Location:roombook.php");

?>