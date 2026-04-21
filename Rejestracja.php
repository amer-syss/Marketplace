<?php
require 'db.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $login = $_POST['login'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt=$conn->prepare("INSERT INTO uzytkownicy (login,email,haslo) VALUES (?,?,?)");
    $stmt->bind_param("sss",$login,$email,$pass);
    $stmt->execute();

    header("Location: logowanie.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="form-box">
<h2>Rejestracja</h2>
<form method="POST">
<input name="login" placeholder="Login">
<input name="email" placeholder="Email">
<input name="password" type="password">
<button>Rejestruj</button>
</form>
</div>