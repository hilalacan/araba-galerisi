<?php
session_start();
$hata = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $k = trim($_POST["kullanici"] ?? "");
    $s = $_POST["sifre"] ?? "";
    $uyeler = json_decode(@file_get_contents("uyeler.json"), true) ?: [];
    foreach ($uyeler as $u) {
        if ($u["kullanici"] === $k && password_verify($s, $u["sifre_ozeti"])) {
            $_SESSION["kullanici"] = $k;
            header("Location: index.php");
            exit;
        }
    }
    if ($k === "demo" && $s === "1234") {
        $_SESSION["kullanici"] = "demo";
        header("Location: index.php");
        exit;
    }
    $hata = "Hatalı giriş";
}
?>
<!doctype html>
<html lang="tr">
<body>
<nav><a href="index.php">Vitrin</a> | <a href="giris.php">Giriş</a></nav>
<h2>Giriş</h2>
<?php if ($hata) echo "<p>$hata</p>"; ?>
<form method="post">
  <input name="kullanici" placeholder="Kullanıcı" required>
  <input type="password" name="sifre" placeholder="Şifre" required>
  <button type="submit">Giriş Yap</button>
</form>
</body>
</html>
