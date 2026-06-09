<?php
include "db.php";

if(isset($_POST['register'])){
    $ime = $_POST['ime'];
    $email = $_POST['email'];
    $lozinka = password_hash($_POST['lozinka'], PASSWORD_DEFAULT);

    mysqli_query($conn,
    "INSERT INTO korisnici (ime,email,lozinka)
    VALUES('$ime','$email','$lozinka')");

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registracija</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-wrapper">

    <div class="auth-box">

        <h2>🧾 Kreiraj nalog</h2>
        <p>Registruj se za zakazivanje termina</p>

        <form method="POST">

            <input type="text" name="ime" placeholder="Ime" required>

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="lozinka" placeholder="Lozinka" required>

            <button type="submit" name="register">REGISTER</button>

        </form>

        <a class="auth-link" href="login.php">
            Već imaš nalog? Login
        </a>

    </div>

</div>

</body>
</html>