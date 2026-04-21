<?php
require 'auth.php';
require 'db.php';
require_login();

$res=$conn->query("SELECT login,email FROM uzytkownicy");
?>

<link rel="stylesheet" href="style.css">

<header>
<a href="marketplace.php">← Powrót</a>
</header>

<div class="container">
<h2>Użytkownicy</h2>

<?php while($u=$res->fetch_assoc()): ?>
<div class="card" style="margin-top:10px;">
<?= $u['login'] ?> (<?= $u['email'] ?>)
</div>
<?php endwhile; ?>

</div>