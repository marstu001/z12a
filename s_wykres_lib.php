<?php declare(strict_types=1);
require_once 's_lib.php';

function s_ladna_skala(float $min, float $max, int $ticki = 6): array
{
	if ($max - $min < 1e-9) { $min -= 1; $max += 1; }
	$surowy = ($max - $min) / max(1, $ticki - 1);
	$pot = 10 ** floor(log10($surowy));
	$krok = $pot;
	foreach ([1, 2, 5, 10] as $m) { $krok = $m * $pot; if ($krok >= $surowy) { break; } }
	$a = floor($min / $krok) * $krok;
	$b = ceil($max / $krok) * $krok;
	$wart = [];
	for ($v = $a; $v <= $b + $krok / 2; $v += $krok) { $wart[] = round($v, 6); }
	return [$a, $b, $wart];
}

function s_liczba(float $v): string
{
	return rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');
}

function s_wykres_svg(array $serie, array $etykiety, string $tytul, int $szer = 900, int $wys = 440, bool $legenda = true, bool $znaczniki = true, bool $wartosci = false): string
{
	$l = 56; $p = 24; $g = $tytul === '' ? 20 : 46; $d = 54 + ($legenda ? 26 : 0);
	$w = $szer - $l - $p; $h = $wys - $g - $d;
	$wszystkie = [];
	foreach ($serie as $s) { foreach ($s['wartosci'] as $v) { if ($v !== null) { $wszystkie[] = (float)$v; } } }
	if (!$wszystkie) { $wszystkie = [0.0, 10.0]; }
	[$ymin, $ymax, $yt] = s_ladna_skala(min($wszystkie), max($wszystkie));
	$n = count($etykiety);
	$px = fn(int $i): float => $l + ($n <= 1 ? $w / 2 : $i * $w / ($n - 1));
	$py = fn(float $v): float => $g + $h - ($v - $ymin) / ($ymax - $ymin) * $h;
	$o = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $szer . ' ' . $wys . '" width="' . $szer . '" height="' . $wys . '" font-family="system-ui,Segoe UI,Arial,sans-serif" font-size="13">';
	$o .= '<rect width="' . $szer . '" height="' . $wys . '" fill="#fff"/>';
	if ($tytul !== '') { $o .= '<text x="' . ($szer / 2) . '" y="28" text-anchor="middle" font-size="17" font-weight="600" fill="#212529">' . e($tytul) . '</text>'; }
	foreach ($yt as $v) {
		$y = $py((float)$v);
		$o .= '<line x1="' . $l . '" y1="' . $y . '" x2="' . ($l + $w) . '" y2="' . $y . '" stroke="' . ((float)$v === 0.0 ? '#868e96' : '#e9ecef') . '"/>';
		$o .= '<text x="' . ($l - 8) . '" y="' . ($y + 4) . '" text-anchor="end" fill="#495057">' . s_liczba((float)$v) . '</text>';
	}
	$o .= '<line x1="' . $l . '" y1="' . $g . '" x2="' . $l . '" y2="' . ($g + $h) . '" stroke="#adb5bd"/>';
	$o .= '<line x1="' . $l . '" y1="' . ($g + $h) . '" x2="' . ($l + $w) . '" y2="' . ($g + $h) . '" stroke="#adb5bd"/>';
	$maxe = max(2, (int)floor($w / 80));
	$krok = max(1, (int)ceil($n / $maxe));
	for ($i = 0; $i < $n; $i += $krok) {
		$x = $px($i);
		$o .= '<line x1="' . $x . '" y1="' . ($g + $h) . '" x2="' . $x . '" y2="' . ($g + $h + 5) . '" stroke="#adb5bd"/>';
		$o .= '<text x="' . $x . '" y="' . ($g + $h + 21) . '" text-anchor="middle" fill="#495057">' . e((string)$etykiety[$i]) . '</text>';
	}
	foreach ($serie as $s) {
		$pts = []; $kropki = '';
		foreach ($s['wartosci'] as $i => $v) {
			if ($v === null) { continue; }
			$x = $px((int)$i); $y = $py((float)$v);
			$pts[] = round($x, 1) . ',' . round($y, 1);
			if ($znaczniki) {
				$kropki .= '<circle cx="' . round($x, 1) . '" cy="' . round($y, 1) . '" r="4" fill="#fff" stroke="' . $s['kolor'] . '" stroke-width="2.4"/>';
			}
			if ($wartosci) {
				$kropki .= '<text x="' . round($x, 1) . '" y="' . round($y - 10, 1) . '" text-anchor="middle" font-weight="600" fill="' . $s['kolor'] . '">' . s_liczba((float)$v) . '</text>';
			}
		}
		if (count($pts) > 1) { $o .= '<polyline points="' . implode(' ', $pts) . '" fill="none" stroke="' . $s['kolor'] . '" stroke-width="2.6" stroke-linejoin="round" stroke-linecap="round"/>'; }
		$o .= $kropki;
	}
	if ($legenda) {
		$lx = $l; $ly = $wys - 16;
		foreach ($serie as $s) {
			$o .= '<rect x="' . $lx . '" y="' . ($ly - 10) . '" width="22" height="4" rx="2" fill="' . $s['kolor'] . '"/>';
			$o .= '<text x="' . ($lx + 28) . '" y="' . ($ly - 3) . '" fill="#343a40">' . e($s['nazwa']) . '</text>';
			$lx += 28 + 9 * mb_strlen($s['nazwa']) + 22;
		}
	}
	return $o . '</svg>';
}

function s_wyslij_svg(string $svg): void
{
	header('Content-Type: image/svg+xml; charset=utf-8');
	header('Cache-Control: no-store');
	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . $svg;
}

function s_etykieta_czasu(array $wiersze): array
{
	if (!$wiersze) { return []; }
	$dni = substr($wiersze[0]['czas'], 0, 10) !== substr($wiersze[count($wiersze) - 1]['czas'], 0, 10);
	$o = [];
	foreach ($wiersze as $w) {
		$t = strtotime($w['czas']);
		$o[] = date($dni ? 'd.m H:i' : 'H:i:s', $t ?: 0);
	}
	return $o;
}
