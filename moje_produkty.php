<?php
require 'auth.php';
require 'db.php';
require_login();

$user = current_user();

// 🔥 USUWANIE
if(isset($_GET['usun'])){
    $id = $_GET['usun'];

    $stmt = $conn->prepare("DELETE FROM produkty WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user['id']);
    $stmt->execute();

    header("Location: moje_produkty.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM produkty WHERE user_id=?");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$res = $stmt->get_result();
?>

<link rel="stylesheet" href="style.css">

<header>
Witaj <?= $user['login'] ?>
<br>
<a href="marketplace.php">Marketplace</a>
<a href="logout.php">Wyloguj</a>
</header>

<div class="container">
<h2>Moje produkty</h2>

<?php if($res->num_rows > 0): ?>

    <?php while($p = $res->fetch_assoc()): ?>

    <div class="card">
        <b><?= htmlspecialchars($p['nazwa']) ?></b><br>
        <?= htmlspecialchars($p['opis']) ?><br>
        Cena: <?= $p['cena'] ?><br><br>

        <a class="button" href="edytuj_produkt.php?id=<?= $p['id'] ?>">Edytuj</a>
        <a class="button" href="?usun=<?= $p['id'] ?>"
        onclick="return confirm('Usunąć?')">Usuń</a>
    </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>Nie masz żadnych produktów.</p>

<?php endif; ?>

</div>