<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit;
}

$products = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Panel Admina</title>
<link rel="stylesheet" href="style2.css">
</head>
<body>

<div class="topbar">
    <h1>Panel Mięsny Dawid</h1>
    <div>
        <a href="index.php" class="btn">Strona</a>
        <a href="logout.php" class="btn">Wyloguj</a>
    </div>
</div>

<div class="container">

    <div class="box">

        <h2>➕ Dodaj produkt</h2>

        <form action="add.php" method="POST">
            <input name="name" placeholder="Nazwa (np. Kebab XL)">
            <input name="price" type="number" placeholder="Cena">
            <button>Dodaj</button>
        </form>

    </div>

    <div class="box">

        <h2>📦 Produkty</h2>

        <?php while($p = mysqli_fetch_assoc($products)) { ?>

        <div class="item">
            <div>
                <b><?= $p['name'] ?></b><br>
                <span><?= $p['price'] ?> zł</span>
            </div>

            <div class="actions">
                <a href="edit.php?id=<?= $p['id'] ?>">Edytuj</a>
                <a href="delete.php?id=<?= $p['id'] ?>" class="danger">Usuń</a>
            </div>
        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>