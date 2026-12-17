<?php declare(strict_types=1);
require_once 's_wykres_lib.php';
wymagaj_logowania();
$link = s_polacz();
$o = s_ostatni($link);
mysqli_close($link);
$wart = [];
foreach (array_keys(S_CZUJNIKI) as $k) { $wart[] = $o[$k] ?? null; }
$serie = [['nazwa' => 'Ostatni pomiar', 'kolor' => S_KOLORY[1], 'wartosci' => $wart]];
$tyt = $o ? 'Ostatni pomiar – ' . $o['czas'] : 'Brak pomiarów';
s_wyslij_svg(s_wykres_svg($serie, ['X1', 'X2', 'X3', 'X4', 'X5', 'X6', 'X7', 'X8'], $tyt, 900, 440, false, true, true));
