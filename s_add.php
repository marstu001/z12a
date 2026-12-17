<?php declare(strict_types=1);
require_once 's_lib.php';
wymagaj_logowania();
csrf_wymagaj();

$ajax = !empty($_POST['ajax']);
$wroc = 's_formularz.php';

function s_koniec(bool $ajax, bool $ok, string $tekst, string $wroc): void
{
	if ($ajax) {
		header('Content-Type: application/json; charset=utf-8');
		http_response_code($ok ? 200 : 422);
		echo json_encode(['ok' => $ok, 'komunikat' => $tekst], JSON_UNESCAPED_UNICODE);
		exit();
	}
	flash($ok ? 'success' : 'danger', $tekst);
	header('Location: ' . $wroc);
	exit();
}

$temp = [];
foreach (array_keys(S_CZUJNIKI) as $n) {
	$surowa = trim(str_replace(',', '.', (string)($_POST[$n] ?? '')));
	if ($surowa === '' || filter_var($surowa, FILTER_VALIDATE_FLOAT) === false) {
		s_koniec($ajax, false, 'Pole ' . strtoupper($n) . ' musi być liczbą.', $wroc);
	}
	$v = (float)$surowa;
	if ($v < S_MIN || $v > S_MAX) {
		s_koniec($ajax, false, 'Pole ' . strtoupper($n) . ' musi mieścić się w zakresie ' . S_MIN . ' … ' . S_MAX . '.', $wroc);
	}
	$temp[] = $v;
}
$stany = [];
foreach (S_SYSTEMY as $n => $d) {
	$surowa = (string)($_POST[$n] ?? '0');
	if ($surowa === 'auto' && in_array($n, ['wentylacja', 'klimatyzacja'], true)) {
		$stany[] = s_auto_stan($n, $temp);
		continue;
	}
	if (!ctype_digit($surowa) || (int)$surowa > $d['max']) {
		s_koniec($ajax, false, 'Nieprawidłowy stan: ' . $d['nazwa'] . '.', $wroc);
	}
	$stany[] = (int)$surowa;
}

$link = db_polacz();
if (!$link) { s_koniec($ajax, false, 'Błąd połączenia z bazą danych.', $wroc); }
$q = mysqli_prepare($link, 'INSERT INTO pomiary (x1, x2, x3, x4, x5, x6, x7, x8, wentylacja, klimatyzacja, pozar, zalanie, wlamanie) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$ok = false;
if ($q) {
	$par = array_merge($temp, $stany);
	mysqli_stmt_bind_param($q, 'ddddddddiiiii', ...$par);
	$ok = mysqli_stmt_execute($q);
	mysqli_stmt_close($q);
}
mysqli_close($link);
s_koniec($ajax, $ok, $ok ? 'Dodano pomiar.' : 'Nie udało się zapisać pomiaru.', $wroc);
