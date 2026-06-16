<?php
session_start();
include "db.php";

$error = "";

if(isset($_POST['login']))
{

    $login = $_POST['login'];
    $haslo = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE login='$login' AND password='$haslo'");

    if(mysqli_num_rows($q) == 1)
    {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    }
    else
    {
        $error = "Błędny login lub hasło";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Logowanie</title>
<link rel="stylesheet" href="style3.css">
</head>
<body>

<div class="login-box">

    <h1>Mięsny Dawid</h1>
    <p>Panel administratora</p>

    <?php if($error) { ?>
        <div class="error"><?= $error ?></div>
    <?php } ?>

    <form method="POST">
        <input name="login" placeholder="login">
        <input type="password" name="password" placeholder="hasło">
        <button>Zaloguj</button>
    </form>

</div>

</body>
</html>