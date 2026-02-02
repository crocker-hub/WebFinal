<?php
session_start();
include("db.php");

if (isset($_POST['order'])) {

    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {

        foreach ($_SESSION['cart'] as $item) {

            $name = $item['name'];
            $price = $item['price'];
            $description = $item['description'];
            $image = $item['image_url'];

            $sql = "INSERT INTO prodani_proizvodi (product_name, product_price, product_description, image_url)
                    VALUES ('$name', '$price', '$description', '$image')";
            $conn->query($sql);
        }

        $_SESSION['cart'] = [];

        $message = "Narudžba uspješno zaprimljena!";
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Košarica</title>
    <style>
        body {
            background: #222;
            color: white;
            font-family: Arial;
            padding: 20px;
        }
        .cart-item {
            background: #333;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        .back-btn, .order-btn {
            background: #e67e22;
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .order-btn {
            background: #27ae60;
            margin-top: 20px;
        }
        .order-btn:hover {
            background: #1e8449;
        }
    </style>
</head>
<body>

<h1>🛒 Vaša košarica</h1>

<?php
if (isset($message)) {
    echo "<p style='color:#2ecc71;font-size:20px;font-weight:bold;'>$message</p>";
}

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    echo "<p>Košarica je prazna.</p>";
} else {
    foreach ($_SESSION['cart'] as $item) {
        echo "<div class='cart-item'>
                <h3>{$item['name']}</h3>
                <p>{$item['description']}</p>
                <strong>Cijena: {$item['price']} €</strong>
              </div>";
    }

    echo "
    <form method='POST'>
        <button type='submit' name='order' class='order-btn'>Naruči</button>
    </form>
    ";
}
?>

<br>
<a href='shop.php' class='back-btn'>⬅ Povratak u shop</a>

</body>
</html>
