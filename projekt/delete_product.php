<?php
session_start();
include("db.php");

if (!isset($_SESSION['email']) || $_SESSION['email'] !== "admin@admin.com") {
    header("Location: index.php");
    exit();
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM products WHERE id = $id";
    $conn->query($sql);
}

header("Location: admin.php");
exit();
