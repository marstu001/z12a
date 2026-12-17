<?php declare(strict_types=1);
require_once 'w_lib.php';
wymagaj_logowania();
csrf_wymagaj();

$powrot = in_array($_POST['powrot'] ?? '', ['w_index8.php', 'w_bs8.php'], true) ? $_POST['powrot'] : 'w_bs8.php';
$wroc_blad = $powrot === 'w_bs8.php' ? 'w_bs8.php' : 'w_animacje_form.php';

if (($_POST['akcja'] ?? '') === 'usun') {
	$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
	if ($id !== false) {
		$link = db_polacz();
		if ($link) {
			$q = mysqli_prepare($link, 'DELETE FROM animacje WHERE id = ?');
			mysqli_stmt_bind_param($q, 'i', $id);
			mysqli_stmt_execute($q);
			mysqli_stmt_close($q);
			mysqli_close($link);
			flash('success', 'Usunięto rekord.');
		}
	}
	header('Location: ' . $powrot);
	exit();
}

$pola = [
	'x0' => [0, W_SCENA_SZER], 'y0' => [0, W_SCENA_WYS],
	'x_delta' => [-W_SCENA_SZER, W_SCENA_SZER], 'y_delta' => [-W_SCENA_WYS, W_SCENA_WYS],
	'begin' => [0, 60], 'diameter' => [2, 100], 'time' => [0.1, 60],
];
$dane = [];
foreach ($pola as $n => [$min, $max]) {
	$surowa = trim(str_replace(',', '.', (string)($_POST[$n] ?? '')));
	if ($surowa === '' || filter_var($surowa, FILTER_VALIDATE_FLOAT) === false || (float)$surowa < $min || (float)$surowa > $max) {
		flash('danger', 'Pole ' . $n . ' musi być liczbą z zakresu ' . $min . ' … ' . $max . '.');
		header('Location: ' . $wroc_blad);
		exit();
	}
	$dane[$n] = (float)$surowa;
}
$kolor = (string)($_POST['color'] ?? '');
if (!w_kolor_poprawny($kolor)) {
	flash('danger', 'Nieprawidłowy kolor.');
	header('Location: ' . $wroc_blad);
	exit();
}

$link = db_polacz();
$ok = false;
if ($link) {
	$q = mysqli_prepare($link, 'INSERT INTO animacje (x0, y0, x_delta, y_delta, `begin`, diameter, `time`, color) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
	if ($q) {
		$x0 = (int)$dane['x0']; $y0 = (int)$dane['y0']; $dx = (int)$dane['x_delta']; $dy = (int)$dane['y_delta'];
		$b = $dane['begin']; $d = (int)$dane['diameter']; $t = $dane['time'];
		mysqli_stmt_bind_param($q, 'iiiidids', $x0, $y0, $dx, $dy, $b, $d, $t, $kolor);
		$ok = mysqli_stmt_execute($q);
		mysqli_stmt_close($q);
	}
	mysqli_close($link);
}
flash($ok ? 'success' : 'danger', $ok ? 'Dodano kulkę. Jest podświetlona na wizualizacji.' : 'Nie udało się zapisać kulki.');
header('Location: ' . $powrot . ($ok ? '?nowa=1' : ''));
exit();
