<?php
$arabalar = json_decode(@file_get_contents("arabalar.json"), true) ?: [];
$uyeler = json_decode(@file_get_contents("uyeler.json"), true) ?: [];

$arama = trim($_GET["q"] ?? "");
$siralama = $_GET["sirala"] ?? "fiyat_artan";

function kabarcik_sirala(array $dizi, string $yon = "artan"): array {
    $n = count($dizi);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            $a = (int)($dizi[$j]["fiyat"] ?? 0);
            $b = (int)($dizi[$j + 1]["fiyat"] ?? 0);
            $degis = $yon === "azalan" ? ($a < $b) : ($a > $b);
            if ($degis) {
                [$dizi[$j], $dizi[$j + 1]] = [$dizi[$j + 1], $dizi[$j]];
            }
        }
    }
    return $dizi;
}

$filtreli = array_values(array_filter($arabalar, function ($a) use ($arama) {
    if ($arama === "") return true;
    $metin = mb_strtolower(($a["marka"] ?? "") . " " . ($a["model"] ?? ""));
    return mb_strpos($metin, mb_strtolower($arama)) !== false;
}));

$kabarcikSonuc = kabarcik_sirala($filtreli, $siralama === "fiyat_azalan" ? "azalan" : "artan");

$usortSonuc = $filtreli;
usort($usortSonuc, function ($a, $b) use ($siralama) {
    if ($siralama === "marka") {
        return strcmp($a["marka"] ?? "", $b["marka"] ?? "");
    }
    $fark = ((int)($a["fiyat"] ?? 0)) <=> ((int)($b["fiyat"] ?? 0));
    return $siralama === "fiyat_azalan" ? -$fark : $fark;
});

$kayitMesaj = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kAdi = trim($_POST["kullanici"] ?? "");
    $alinmis = false;
    foreach ($uyeler as $u) {
        if (strcasecmp($u["kullanici"] ?? "", $kAdi) === 0) {
            $alinmis = true;
            break;
        }
    }
    $kayitMesaj = $alinmis ? "kullanıcı adı alınmış" : "Kullanıcı adı uygun.";
}
?>
<!doctype html>
<html lang="tr">
<body>
<form method="get">
  <input name="q" value="<?= htmlspecialchars($arama) ?>" placeholder="Marka/model ara">
  <select name="sirala">
    <option value="fiyat_artan" <?= $siralama === "fiyat_artan" ? "selected" : "" ?>>Fiyat (Artan)</option>
    <option value="fiyat_azalan" <?= $siralama === "fiyat_azalan" ? "selected" : "" ?>>Fiyat (Azalan)</option>
    <option value="marka" <?= $siralama === "marka" ? "selected" : "" ?>>Marka (A-Z)</option>
  </select>
  <button type="submit">Uygula</button>
</form>

<ul>
<?php foreach ($usortSonuc as $a): ?>
  <li><?= htmlspecialchars(($a["marka"] ?? "") . " " . ($a["model"] ?? "")) ?> - <?= (int)($a["fiyat"] ?? 0) ?> TL</li>
<?php endforeach; ?>
</ul>

<p>kabarcik_sirala === usort: <?= $kabarcikSonuc === $usortSonuc ? "Evet" : "Hayır" ?></p>

<form method="post">
  <input name="kullanici" placeholder="Kullanıcı adı kontrolü" required>
  <button type="submit">Kontrol Et</button>
</form>
<?php if ($kayitMesaj !== ""): ?>
  <p><?= htmlspecialchars($kayitMesaj) ?></p>
<?php endif; ?>
</body>
</html>
