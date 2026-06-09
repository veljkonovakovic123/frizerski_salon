<?php
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user'];

$rez = mysqli_query($conn,
"SELECT * FROM termini 
WHERE korisnik_id='$user_id'
ORDER BY datum ASC, vreme ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Moji termini</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div><b>💈 LUXURY BARBER</b></div>
    <div>
        <a href="index.php">Početna</a>
        <a href="zakazivanje.php">Zakaži</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="container">

    <h2 style="text-align:center; margin-bottom:20px;">
        📋 Moji zakazani termini
    </h2>

    <div class="grid">

        <?php if(mysqli_num_rows($rez) == 0){ ?>
            <div class="card" style="text-align:center;">
                <h3>Nema termina 😕</h3>
                <p>Zakaži svoj prvi termin klikom na "Zakaži".</p>
            </div>
        <?php } ?>

        <?php while($t = mysqli_fetch_assoc($rez)){ ?>

            <div class="card">

                <h3>✂️ <?= $t['usluga'] ?></h3>

                <p>📅 Datum: <b><?= $t['datum'] ?></b></p>
                <p>⏰ Vreme: <b><?= $t['vreme'] ?></b></p>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>