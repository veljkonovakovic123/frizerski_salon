<?php
include "db.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $lozinka = $_POST['lozinka'];

    $rez = mysqli_query($conn,
    "SELECT * FROM korisnici WHERE email='$email'");

    $kor = mysqli_fetch_assoc($rez);

    if($kor && password_verify($lozinka, $kor['lozinka'])){
        $_SESSION['user'] = $kor['id'];
        header("Location: zakazivanje.php");
        exit();
    } else {
        $error = "Pogrešan email ili lozinka!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-wrapper">

    <div class="auth-box">

        <h2>🔐 Welcome Back</h2>
        <p>Uloguj se da zakažeš termin</p>

        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

        <form method="POST">

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="lozinka" placeholder="Lozinka" required>

            <button type="submit" name="login">LOGIN</button>

        </form>

        <a class="auth-link" href="registracija.php">
            Nemate nalog? Registruj se
        </a>

    </div>

</div>

</body>
</html>