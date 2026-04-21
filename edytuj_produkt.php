<?php
require 'auth.php';
require 'db.php';
require_login();

$user = current_user();

// 🔥 SPRAWDZENIE ID
if(!isset($_GET['id'])){
    die("Brak ID produktu");
}

$id = $_GET['id'];

// pobranie produktu
$stmt = $conn->prepare("SELECT * FROM produkty WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user['id']);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

// brak dostępu
if(!$p){
    die("Brak dostępu");
}

// zapis edycji
if($_SERVER['REQUEST_METHOD']=='POST'){
    $stmt = $conn->prepare("
        UPDATE produkty 
        SET nazwa=?, opis=?, cena=? 
        WHERE id=? AND user_id=?
    ");
    $stmt->bind_param("ssdii",
        $_POST['nazwa'],
        $_POST['opis'],
        $_POST['cena'],
        $id,
        $user['id']
    );
    $stmt->execute();

    header("Location: moje_produkty.php");
    exit();
}
?>

<link rel="stylesheet" href="style.css">

<div class="form-box">
<h2>Edytuj produkt</h2>

<form method="POST">
<input name="nazwa" value="<?= htmlspecialchars($p['nazwa']) ?>">
<textarea name="opis"><?= htmlspecialchars($p['opis']) ?></textarea>
<input name="cena" value="<?= $p['cena'] ?>">
<button>Zapisz</button>
</form>

</div>