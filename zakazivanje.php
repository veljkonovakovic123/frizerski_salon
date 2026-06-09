<?php include "db.php"; ?>

<?php
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['zakazi'])){
    $usluga = $_POST['usluga'];
    $datum = $_POST['datum'];
    $vreme = $_POST['vreme'];
    $id = $_SESSION['user'];

    mysqli_query($conn,
    "INSERT INTO termini (korisnik_id,usluga,datum,vreme)
    VALUES('$id','$usluga','$datum','$vreme')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Zakaži termin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div><b>💈 LUXURY BARBER</b></div>
    <div>
        <a href="index.php">Početna</a>
        <a href="mojitermini.php">Moji termini</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="form-box">

    <h2>📅 Zakaži termin</h2>
    <p style="opacity:0.7;">Izaberi uslugu i vreme</p>

    <form method="POST">

        <select name="usluga">
            <option>✂️ Šišanje</option>
            <option>🪒 Brijanje</option>
            <option>🧔 Brada</option>
        </select>

        <input type="date" name="datum" required>
        <input type="time" name="vreme" required>

        <button type="submit" name="zakazi">
            ZAKAŽI TERMIN
        </button>

    </form>

</div>

</body>
</html>