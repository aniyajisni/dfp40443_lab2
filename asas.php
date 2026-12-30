<?php
const LULUS = 50; // pemalar
$markah = [78, 45, 90]; // tatasusunan berindeks
$pelajar = ['nama' => 'Aisyah', 'aktif' => true]; // tatasusunan bersekutu

var_dump('5' == 5);  // true: banding nilai sahaja
var_dump('5' === 5); // false: banding nilai dan jenis

echo "<h1>Keputusan {$pelajar['nama']}</h1>";
foreach ($markah as $i => $m) {
    $gred = $m >= LULUS ? 'Lulus' : 'Gagal';
    echo 'Ujian ' . ($i + 1) . ": $m ($gred)<br>";
}

// Mengikut nilai (pass-by-value): pemboleh ubah asal kekal
function tambah(int $n, int $bonus = 5): int
{
    return $n + $bonus;
}

// Mengikut rujukan (&) (pass-by-reference): pemboleh ubah asal berubah
function naikkan(int &$n, int $bonus = 5): void
{
    $n += $bonus;
}

$a = 70;
echo 'tambah(): ' . tambah($a) . ", a = $a<br>"; // 75, a = 70
naikkan($a);
echo "naikkan(): a = $a<br>"; // a = 75