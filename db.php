<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "sallon");

if(!$conn){
    die("Greška: nije konekcija sa bazom");
}
?>