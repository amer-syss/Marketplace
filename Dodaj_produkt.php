<?php
require 'auth.php';
require 'db.php';
require_login();

$user=current_user();

if($_SERVER['REQUEST_METHOD']=='POST'){
    $stmt=$conn->prepare("
    INSERT INTO produkty (nazwa,opis,cena,status,user_id,data_dodania)
    VALUES (?,?,?,0,?,NOW())
    ");
    $stmt->bind_param("ssdi",$_POST['nazwa'],$_POST['opis'],$_POST['cena'],$user['id']);
    $stmt->execute();
    header("Location: marketplace.php");
}
?>

<link rel="stylesheet" href="style.css">

<header>
Witaj <?= $user['login'] ?>
<br>
<a href="marketplace.php">Powrót</a>
</header>

<div class="form-box">
<h2>Dodaj produkt</h2>
<form method="POST">
<input name="nazwa" placeholder="Nazwa">
<textarea name="opis" placeholder="Opis"></textarea>
<input name="cena" type="number" placeholder="Cena" step="0.01">
<button>Dodaj</button>
</form>
</div>