<?php
session_start();
if (empty($_SESSION["kullanici"])) {
    header("Location: giris.php");
    exit;
}
$mesaj = "Merhaba " . htmlspecialchars($_SESSION["kullanici"]);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $arabalar = json_decode(@file_get_contents("arabalar.json"), true) ?: [];
    $arabalar[] = [
        "id" => count($arabalar) + 1,
        "marka" => trim($_POST["marka"] ?? ""),
        "model" => trim($_POST["model"] ?? ""),
        "fiyat" => (int)($_POST["fiyat"] ?? 0)
    ];
    file_put_contents("arabalar.json", json_encode($arabalar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $mesaj = "Araç eklendi.";
}
?>
<!doctype html>
<html lang="tr">
<body>
<nav><a href="index.php">Vitrin</a> | <a href="araba_ekle.php">Araç Ekle</a> | <a href="cikis.php">Çıkış</a></nav>
<p><?= $mesaj ?></p>
<form method="post">
  <input name="marka" placeholder="Marka" required>
  <input name="model" placeholder="Model" required>
  <input type="number" name="fiyat" placeholder="Fiyat" required>
  <button type="submit">Kaydet</button>
</form>
</body>
</html>
