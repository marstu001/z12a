<?php declare(strict_types=1);
require_once 'lib.php';

const W_SCENA_SZER = 600;
const W_SCENA_WYS = 400;

function w_przygotuj_tabele(mysqli $link): void
{
	$istnieje = mysqli_query($link, "SHOW TABLES LIKE 'animacje'");
	if ($istnieje && mysqli_num_rows($istnieje) > 0) { return; }
	mysqli_query($link, 'CREATE TABLE IF NOT EXISTS animacje (id INT AUTO_INCREMENT PRIMARY KEY, x0 INT NOT NULL, y0 INT NOT NULL, x_delta INT NOT NULL, y_delta INT NOT NULL, `begin` FLOAT NOT NULL DEFAULT 0, diameter INT NOT NULL DEFAULT 20, `time` FLOAT NOT NULL DEFAULT 2, color VARCHAR(20) NOT NULL DEFAULT \'#ff0000\') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
	$kolory = ['#4472c4', '#00a65a', '#e8161b', '#e6e600'];
	foreach ($kolory as $k => $c) {
		$i = 40 + $k * 35;
		$l = $i; $p = W_SCENA_SZER - $i; $t = $i; $b = W_SCENA_WYS - $i;
		$sz = $p - $l; $wy = $b - $t;
		$tp = max(1.0, round($sz / 90, 1)); $tw = max(1.0, round($wy / 60, 1));
		$start = round($k * 0.4, 1);
		foreach ([[$p, $t, -$sz, 0, $tp], [$l, $t, 0, $wy, $tw], [$l, $b, $sz, 0, $tp], [$p, $b, 0, -$wy, $tw]] as [$x, $y, $dx, $dy, $cz]) {
			mysqli_query($link, "INSERT INTO animacje (x0, y0, x_delta, y_delta, `begin`, diameter, `time`, color) VALUES ($x, $y, $dx, $dy, $start, 22, $cz, '$c')");
		}
	}
}

function w_animacje(mysqli $link): array
{
	w_przygotuj_tabele($link);
	$wynik = [];
	$r = mysqli_query($link, 'SELECT id, x0, y0, x_delta, y_delta, `begin`, diameter, `time`, color FROM animacje ORDER BY id');
	while ($r && ($w = mysqli_fetch_assoc($r))) { $wynik[] = $w; }
	return $wynik;
}

function w_kolor_poprawny(string $k): bool
{
	return (bool)preg_match('/^#[0-9a-fA-F]{6}$/', $k);
}

function w_scena_svg(array $animacje, bool $podswietl_ostatnia = false): string
{
	$ostatnie_id = 0;
	foreach ($animacje as $a) { $ostatnie_id = max($ostatnie_id, (int)$a['id']); }
	$o = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . W_SCENA_SZER . ' ' . W_SCENA_WYS . '" style="width:100%;max-width:' . W_SCENA_SZER . 'px;height:auto;display:block;margin:0 auto;border-radius:14px;box-shadow:0 6px 22px rgba(15,40,80,.35);">';
	$o .= '<defs><linearGradient id="w-tlo" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#14213d"/><stop offset="1" stop-color="#274472"/></linearGradient>';
	$o .= '<filter id="w-blask" filterUnits="userSpaceOnUse" x="0" y="0" width="' . W_SCENA_SZER . '" height="' . W_SCENA_WYS . '"><feGaussianBlur stdDeviation="3.5" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter></defs>';
	$o .= '<rect width="' . W_SCENA_SZER . '" height="' . W_SCENA_WYS . '" rx="14" fill="url(#w-tlo)"/>';
	for ($x = 50; $x < W_SCENA_SZER; $x += 50) { $o .= '<line x1="' . $x . '" y1="0" x2="' . $x . '" y2="' . W_SCENA_WYS . '" stroke="#ffffff" stroke-opacity=".05"/>'; }
	for ($y = 50; $y < W_SCENA_WYS; $y += 50) { $o .= '<line x1="0" y1="' . $y . '" x2="' . W_SCENA_SZER . '" y2="' . $y . '" stroke="#ffffff" stroke-opacity=".05"/>'; }
	foreach ($animacje as $a) {
		$kolor = htmlspecialchars((string)$a['color'], ENT_QUOTES, 'UTF-8');
		$o .= '<line x1="' . (float)$a['x0'] . '" y1="' . (float)$a['y0'] . '" x2="' . ((float)$a['x0'] + (float)$a['x_delta']) . '" y2="' . ((float)$a['y0'] + (float)$a['y_delta']) . '" stroke="' . $kolor . '" stroke-opacity=".28" stroke-width="2" stroke-dasharray="4 6"/>';
	}
	$ease = 'calcMode="spline" keyTimes="0;0.5;1" keySplines="0.45 0 0.55 1;0.45 0 0.55 1"';
	foreach ($animacje as $a) {
		$x0 = (float)$a['x0']; $y0 = (float)$a['y0'];
		$r = max(1.0, (float)$a['diameter'] / 2);
		$czas = max(0.1, (float)$a['time']);
		$cykl = $czas * 2;
		$start = max(0.0, (float)$a['begin']);
		$kolor = htmlspecialchars((string)$a['color'], ENT_QUOTES, 'UTF-8');
		$x1 = $x0 + (float)$a['x_delta']; $y1 = $y0 + (float)$a['y_delta'];
		$o .= '<circle cx="' . $x0 . '" cy="' . $y0 . '" r="0" fill="' . $kolor . '" stroke="#ffffff" stroke-opacity=".7" stroke-width="1.5" filter="url(#w-blask)">';
		$o .= '<animate attributeName="r" from="0" to="' . $r . '" begin="' . $start . 's" dur="0.6s" fill="freeze" calcMode="spline" keyTimes="0;1" keySplines="0.2 0.8 0.3 1"/>';
		if ((float)$a['x_delta'] != 0.0) {
			$o .= '<animate attributeName="cx" values="' . $x0 . ';' . $x1 . ';' . $x0 . '" begin="' . $start . 's" dur="' . $cykl . 's" repeatCount="indefinite" ' . $ease . '/>';
		}
		if ((float)$a['y_delta'] != 0.0) {
			$o .= '<animate attributeName="cy" values="' . $y0 . ';' . $y1 . ';' . $y0 . '" begin="' . $start . 's" dur="' . $cykl . 's" repeatCount="indefinite" ' . $ease . '/>';
		}
		$o .= '</circle>';
		if ($podswietl_ostatnia && (int)$a['id'] === $ostatnie_id) {
			$o .= '<circle cx="' . $x0 . '" cy="' . $y0 . '" r="' . $r . '" fill="none" stroke="' . $kolor . '" stroke-width="3" opacity="0">';
			if ((float)$a['x_delta'] != 0.0) { $o .= '<animate attributeName="cx" values="' . $x0 . ';' . $x1 . ';' . $x0 . '" begin="' . $start . 's" dur="' . $cykl . 's" repeatCount="indefinite" ' . $ease . '/>'; }
			if ((float)$a['y_delta'] != 0.0) { $o .= '<animate attributeName="cy" values="' . $y0 . ';' . $y1 . ';' . $y0 . '" begin="' . $start . 's" dur="' . $cykl . 's" repeatCount="indefinite" ' . $ease . '/>'; }
			$o .= '<animate attributeName="r" from="' . $r . '" to="' . ($r * 3) . '" begin="' . $start . 's" dur="1s" repeatCount="3"/>';
			$o .= '<animate attributeName="opacity" from="0.9" to="0" begin="' . $start . 's" dur="1s" repeatCount="3"/>';
			$o .= '</circle>';
		}
	}
	return $o . '</svg>';
}
