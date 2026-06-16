<?php
include "db.php";
$products = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Mięsny Dawid</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header class="hero">

    <div class="nav">
        <h1>Mięsny Dawid</h1>
        <a href="login.php" class="btn-small">Panel</a>
    </div>

    <div class="hero-content">
        <h2>Najlepszy kebab i mięso w mieście</h2>
        <p>Świeże składniki • szybka dostawa • smak który uzależnia</p>

        <div class="info">
            Kielce, ul. Główna 12 <br>
            +48 123 456 789
        </div>
    </div>

</header>

<section class="section">

    <h2>Nasze menu</h2>

    <div class="grid">

        <?php while($p = mysqli_fetch_assoc($products)) { ?>

        <div class="card">
            <h3><?= $p['name'] ?></h3>
            <p class="price"><?= $p['price'] ?> zł</p>
        </div>

        <?php } ?>

    </div>

</section>

<section class="about">

    <h2>O nas</h2>

    <p>
        Mięsny Dawid to lokal stworzony dla fanów prawdziwego smaku.
        Stawiamy na świeże mięso, autorskie sosy i szybkie przygotowanie.
        Nasz kebab to nie fast food — to jakość premium.
    </p>

</section>

<footer>
    © 2026 Mięsny Dawid • Wszystkie prawa zastrzeżone
</footer>

</body>
</html>