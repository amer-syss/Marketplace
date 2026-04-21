<?php
require 'auth.php';
require 'db.php';
require_login();

$user = current_user();

$stmt = $conn->prepare("
SELECT z.*, p.nazwa 
FROM zakupy z 
JOIN produkty p ON z.produkt_id = p.id
WHERE z.kupujacy_id=?
");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$res = $stmt->get_result();
?>

<link rel="stylesheet" href="style.css">

<header>
<a href="marketplace.php">← Powrót</a>
</header>

<div class="container">
<h2>Moje zakupy</h2>

<?php while($z = $res->fetch_assoc()): ?>
<div class="card">
<?= $z['nazwa'] ?><br>
Data: <?= $z['data_zakupu'] ?>
</div>
<?php endwhile; ?>

</div>