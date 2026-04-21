<?php
require 'auth.php';
require 'db.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $stmt=$conn->prepare("SELECT * FROM uzytkownicy WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();

    $res=$stmt->get_result();
    $u=$res->fetch_assoc();

    if($u && password_verify($pass,$u['haslo'])){
        $_SESSION['user']=$u;
        header("Location: marketplace.php");
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="form-box">
<h2>Logowanie</h2>
<form method="POST">
<input name="email">
<input name="password" type="password">
<button>Zaloguj</button>
</form>
<a href="rejestracja.php">Rejestracja</a>
</div>