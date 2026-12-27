<?php
session_start();
$arabalar = json_decode(@file_get_contents("arabalar.json"), true) ?: [];
$satirlar = file_exists("satislar.txt") ? file("satislar.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
$toplamSatis = 0;
foreach ($satirlar as $satir) {
    $parca = explode(";", $satir);
    $toplamSatis += (int)($parca[3] ?? 0);
}
?>
<!doctype html>
<html lang="tr">
<body>
<nav>
  <a href="index.php">Vitrin</a> |
  <?php if (!empty($_SESSION["kullanici"])): ?>
    <a href="araba_ekle.php">Araç Ekle</a> | <a href="cikis.php">Çıkış</a>
  <?php else: ?>
    <a href="giris.php">Giriş</a>
  <?php endif; ?>
</nav>
<h1>Araba Galerisi</h1>
<ul>
<?php foreach ($arabalar as $a): ?>
  <li><?= htmlspecialchars($a["marka"] . " " . $a["model"]) ?> - <?= (int)$a["fiyat"] ?> TL</li>
<?php endforeach; ?>
</ul>
<p>Toplam Satış Tutarı: <?= $toplamSatis ?> TL</p>
</body>
</html>
