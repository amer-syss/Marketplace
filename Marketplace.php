<?php
require 'auth.php';
require 'db.php';
require_login();

$user=current_user();

if(isset($_GET['kup'])){
    $id=$_GET['kup'];

    $stmt=$conn->prepare("SELECT * FROM produkty WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $p=$stmt->get_result()->fetch_assoc();

    if($p && $p['status']==0 && $p['user_id']!=$user['id']){

        $stmt=$conn->prepare("INSERT INTO zakupy (produkt_id,kupujacy_id,data_zakupu) VALUES (?,?,NOW())");
        $stmt->bind_param("ii",$id,$user['id']);
        $stmt->execute();

        $stmt=$conn->prepare("UPDATE produkty SET status=1 WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
    }

    header("Location: marketplace.php");
}

$res=$conn->query("SELECT p.*,u.login FROM produkty p JOIN uzytkownicy u ON p.user_id=u.id");
?>

<link rel="stylesheet" href="style.css">

<header>
Witaj, <?= $user['login'] ?>
<br>
<a href="dodaj_produkt.php">Dodaj</a>
<a href="Uzytkownicy(lista).php">Użytkownicy</a>
<a href="zakupy.php">Zakupy</a>
<a href="moje_produkty.php">Moje produkty</a>
<a href="logout.php">Wyloguj</a>
<input type="text" id="search" placeholder="Szukaj produktu..." style="width:200px;margin-left:20px;">
</header>

<div class="container">

<h2>Produkty</h2>

<?php while($p=$res->fetch_assoc()): ?>

<div class="card" style="margin-top:10px;">

<b><?= $p['nazwa'] ?></b><br>
<?= $p['opis'] ?><br>
Cena: <?= $p['cena'] ?><br>
Sprzedawca: <?= $p['login'] ?><br>

<?php $isAvailable = $p['status'] == 0; ?>

Status:
<span class="status <?= $isAvailable ? 'available' : 'sold' ?>">
    <?= $isAvailable ? 'Dostępny' : 'Sprzedany' ?>
</span><br>
<?php
if($p['status']==0 && $p['user_id']!=$user['id']){
echo "<a class='button' href='?kup=".$p['id']."'>Kup</a>";
}elseif($p['user_id']==$user['id']){
echo "Twój produkt";
}
?>

</div>

<?php endwhile; ?>

</div><script>
document.getElementById("search").addEventListener("keyup", function(){
    let val = this.value.toLowerCase();
    let cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        card.style.display = text.includes(val) ? "block" : "none";
    });
});
</script>