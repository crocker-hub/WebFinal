<?php
session_start();
include("db.php");

if (!isset($_SESSION['email']) || $_SESSION['email'] !== "admin@admin.com") {
    header("Location: index.php");
    exit();
}

$sql_users = "SELECT id, email, password FROM users ORDER BY id ASC";
$result_users = $conn->query($sql_users);

$sql_products = "SELECT * FROM products ORDER BY id ASC";
$result_products = $conn->query($sql_products);
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Gym Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #111, #222);
            color: #fff;
            margin: 0;
            padding: 0;
        }
        nav {
            background: #222;
            padding: 15px;
            text-align: center;
        }
        nav a {
            color: #fff;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            color: #f1c40f;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #1c1c1c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.7);
        }
        h1 {
            text-align: center;
            color: #f1c40f;
            text-transform: uppercase;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #333;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 30px;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
        }
        table th {
            background: #f1c40f;
            color: #000;
        }
        table tr:nth-child(even) {
            background: #444;
        }
        table tr:hover {
            background: #555;
        }
        .delete-btn {
            background:#e74c3c;
            color:#fff;
            border:none;
            padding:6px 12px;
            border-radius:5px;
            cursor:pointer;
        }
        .delete-btn:hover {
            background:#c0392b;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: none;
            margin-bottom: 15px;
        }
        button {
            cursor: pointer;
        }
        .status {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
            color: #2ecc71;
        }
    </style>
</head>
<body>

<nav>
    <a href="index.php">Home</a>
    <a href="shop.php">Shop</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h1>Korisnici</h1>
    <?php if ($result_users->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Password</th>
                <th>Akcija</th>
            </tr>
            <?php while($row = $result_users->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['password']) ?></td>
                    <td>
                        <?php if ($row['email'] !== "admin@admin.com"): ?>
                            <form method="POST" action="delete_user.php" onsubmit="return confirm('Obrisati korisnika?');">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button class="delete-btn">Obriši</button>
                            </form>
                        <?php else: ?>
                            <span style="color:#2ecc71;font-weight:bold;">ADMIN</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Nema korisnika.</p>
    <?php endif; ?>
</div>

<div class="container">
    <h1>Proizvodi</h1>
    <?php if ($result_products->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Naziv</th>
                <th>Cijena</th>
                <th>Slika</th>
                <th>Akcija</th>
            </tr>
            <?php while($p = $result_products->fetch_assoc()): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($p['price']) ?> €</td>
                    <td><img src="<?= $p['image_url'] ?>" width="60"></td>
                    <td>
                        <form method="POST" action="delete_product.php" onsubmit="return confirm('Obrisati proizvod?');">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button class="delete-btn">Obriši</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Nema proizvoda.</p>
    <?php endif; ?>
</div>

<div class="container">
    <h1>Dodaj novi proizvod</h1>
    <form method="POST" action="add_product.php">
        <label>Naziv:</label>
        <input type="text" name="name" required>

        <label>Opis:</label>
        <textarea name="description" required></textarea>

        <label>Cijena (€):</label>
        <input type="number" step="0.01" name="price" required>

        <label>URL slike:</label>
        <input type="text" name="image_url" required>

        <button type="submit" style="background:#2ecc71;color:#fff;border:none;padding:10px 20px;border-radius:5px;">
            Dodaj proizvod
        </button>
    </form>
</div>

<div class="status">
    ✅ Ulogiran kao ADMIN: <?= $_SESSION['email'] ?>
</div>

</body>
</html>
