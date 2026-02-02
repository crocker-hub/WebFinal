<?php
session_start();
include("db.php");

if (!isset($_SESSION['email']) || $_SESSION['email'] !== "admin@admin.com") {
    header("Location: index.php");
    exit();
}

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Greška prilikom brisanja korisnika: " . $conn->error;
    }
} else {
    echo "Nije odabran korisnik za brisanje.";
}
?>