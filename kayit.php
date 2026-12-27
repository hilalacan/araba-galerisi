<?php
function sifre_puani(string $s): int {
    $p = 0;
    if (strlen($s) >= 8) $p++;
    if (preg_match('/[A-Z]/', $s)) $p++;
    if (preg_match('/[a-z]/', $s)) $p++;
    if (preg_match('/[0-9]/', $s)) $p++;
    if (preg_match('/[^A-Za-z0-9]/', $s)) $p++;
    return $p;
}

$sonuc = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $k = preg_replace('/[^a-zA-Z0-9_]/', '', trim($_POST["kullanici"] ?? ""));
    $e = trim($_POST["eposta"] ?? "");
    $s = $_POST["sifre"] ?? "";
    $p = sifre_puani($s);
    $seviye = $p >= 4 ? "Güçlü" : ($p >= 2 ? "Orta" : "Zayıf");
    $parca = explode("@", $e);
    $maske = count($parca) === 2
        ? substr($parca[0], 0, 2) . "***@" . $parca[1]
        : "***";
    $sonuc = "Hoş geldin $k ($maske) - Şifre: $seviye ($p/5)";
}
?>
<!doctype html>
<html lang="tr">
<body>
<h2>Kayıt Formu</h2>
<form method="post">
  <input name="kullanici" placeholder="Kullanıcı adı" required>
  <input type="email" name="eposta" placeholder="E-posta" required>
  <input type="password" name="sifre" placeholder="Şifre" required>
  <button type="submit">Kaydet</button>
</form>
<?php if ($sonuc): ?>
  <p><?= htmlspecialchars($sonuc) ?></p>
<?php endif; ?>
</body>
</html>
