<?php declare(strict_types=1);
require_once 's_wykres_lib.php';
wymagaj_logowania();
$n = max(0, min(2000, (int)($_GET['n'] ?? 0)));
$szer = max(320, min(1600, (int)($_GET['w'] ?? 900)));
$wys = max(200, min(900, (int)($_GET['h'] ?? 440)));
$link = s_polacz();
$wiersze = s_wiersze($link, $n);
mysqli_close($link);
$serie = [];
foreach (array_keys(S_CZUJNIKI) as $i => $k) {
	$wart = [];
	foreach ($wiersze as $w) { $wart[] = $w[$k]; }
	$serie[] = ['nazwa' => strtoupper($k), 'kolor' => S_KOLORY[$i], 'wartosci' => $wart];
}
$tyt = $wiersze ? 'Przebieg temperatur X1–X8 (' . count($wiersze) . ' pomiarów)' : 'Brak pomiarów';
s_wyslij_svg(s_wykres_svg($serie, s_etykieta_czasu($wiersze), $tyt, $szer, $wys, true, count($wiersze) <= 40));
