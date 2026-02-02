<?php
session_start();
include("db.php");

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];

    $sql = "SELECT * FROM products WHERE id = $product_id LIMIT 1";
    $result_single = $conn->query($sql);
    $product = $result_single->fetch_assoc();

    if ($product) {
        $_SESSION['cart'][] = $product; 
    }
}

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Gym Shop</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #222, #444);
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: radial-gradient(circle at center, rgba(255,255,255,0.05), transparent 70%);
            animation: waves 7s linear infinite;
            z-index: -1;
        }

        @keyframes waves {
            from {transform: translate(-25%, -25%) rotate(0deg);}
            to {transform: translate(-25%, -25%) rotate(360deg);}
        }

        .cart-btn {
            position: absolute;
            top: 20px;
            right: 25px;
            background: #e67e22;
            padding: 10px 18px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 0 10px black;
        }
        .cart-btn:hover {
            background: #cf6d17;
        }

        h1 {
            text-align: center;
            margin: 30px;
            color: #fff;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
        }

        .shop-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 20px;
        }

        .product-card {
            background: rgba(255,255,255,0.9);
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
            width: 260px;
            text-align: center;
            padding: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.4s ease;
        }
        .product-card img:hover {
            transform: scale(1.08);
        }

        .product-card h3 {
            margin: 15px 0 10px;
            color: #e67e22;
        }

        .product-card p {
            color: #555;
            font-size: 14px;
            line-height: 1.4;
        }

        .product-card .price {
            font-weight: bold;
            color: #222;
            margin-top: 12px;
            font-size: 16px;
        }

        .buy-btn {
            margin-top: 12px;
            padding: 10px 20px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        .buy-btn:hover {
            background: #1e8449;
        }

        .status {
            text-align: center;
            margin: 30px;
            font-weight: bold;
            color: #fff;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
        }

        .back-btn {
            display: inline-block;
            margin: 20px auto 40px;
            padding: 12px 25px;
            background: #e67e22;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s;
        }
        .back-btn:hover {
            background: #cf6d17;
        }
    </style>
</head>
<body>

    <a href="cart.php" class="cart-btn">🛒 Košarica (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>

    <h1>Gym Shop - Proizvodi</h1>

    <div class="shop-container">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <div class="price"><?php echo htmlspecialchars($row['price']); ?> €</div>

                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="add_to_cart" class="buy-btn">Kupi</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color:white;text-align:center;">Nema proizvoda u shopu.</p>
        <?php endif; ?>
    </div>

    <div class="status">
        <?php echo isset($_SESSION['email']) ? "Ulogiran si kao: ".$_SESSION['email'] : "Nisi ulogiran"; ?>
    </div>

    <div style="text-align:center;">
        <a href="index.php" class="back-btn">⬅ Povratak na početnu</a>
    </div>

</body>
</html>
