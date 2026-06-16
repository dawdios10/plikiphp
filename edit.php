<?php
include "db.php";

$id = $_GET['id'];
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Edytuj</title>
<link rel="stylesheet" href="style2.css">
</head>
<body>

<div class="edit-box">

    <h2>Edytuj produkt</h2>

    <form action="update.php" method="POST">

        <input type="hidden" name="id" value="<?= $p['id'] ?>">

        <input name="name" value="<?= $p['name'] ?>">
        <input name="price" value="<?= $p['price'] ?>">

        <button>Zapisz</button>

    </form>

    <a href="admin.php" class="back-link">← Powrót do panelu</a>

</div>

</body>
</html>