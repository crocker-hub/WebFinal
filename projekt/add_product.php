<?php
session_start();
include("db.php");

if (!isset($_SESSION['email']) || $_SESSION['email'] !== "admin@admin.com") {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image_url = $_POST['image_url'];

    $sql = "INSERT INTO products (name, description, price, image_url) VALUES ('$name', '$description', '$price', '$image_url')";
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php");
    } else {
        echo "Greška: " . $conn->error;
    }
}
?>
