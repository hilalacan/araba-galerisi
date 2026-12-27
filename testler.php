<?php
function testJsonOkuma(): bool {
    $veri = json_decode(file_get_contents("arabalar.json"), true);
    return is_array($veri) && count($veri) >= 2;
}
function testSatisToplami(): bool {
    $satirlar = file("satislar.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $t = 0;
    foreach ($satirlar as $s) {
        $p = explode(";", $s);
        $t += (int)($p[3] ?? 0);
    }
    return $t > 0;
}
$sonuclar = [
    "arabalar.json okuma 1" => testJsonOkuma(),
    "arabalar.json alan kontrol" => isset(json_decode(file_get_contents("arabalar.json"), true)[0]["marka"]),
    "satislar.txt toplam 1" => testSatisToplami(),
    "satislar.txt satir kontrol" => count(file("satislar.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)) >= 1,
];
foreach ($sonuclar as $ad => $ok) {
    echo ($ok ? "✓ " : "✗ ") . $ad . PHP_EOL;
}
