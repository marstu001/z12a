<?php declare(strict_types=1);
require_once 'lib.php';

const S_MIN = -50;
const S_MAX = 100;
const S_PROGI = [30, 40, 50, 60];
const S_KOLORY = ['#e03131', '#1971c2', '#2f9e44', '#f08c00', '#7048e8', '#0c8599', '#d6336c', '#5c940d'];
const S_CZUJNIKI = [
	'x1' => ['nazwa' => 'Rząd szaf 1 – lewa część', 'x0' => 333, 'x1' => 483, 'y0' => 1132, 'h' => 38, 'etx' => 322, 'ety' => 1158, 'kotwica' => 'end'],
	'x2' => ['nazwa' => 'Rząd szaf 1 – prawa część', 'x0' => 490, 'x1' => 640, 'y0' => 1132, 'h' => 38, 'etx' => 650, 'ety' => 1158, 'kotwica' => 'start'],
	'x3' => ['nazwa' => 'Rząd szaf 2 – lewa część', 'x0' => 333, 'x1' => 483, 'y0' => 1266, 'h' => 38, 'etx' => 322, 'ety' => 1292, 'kotwica' => 'end'],
	'x4' => ['nazwa' => 'Rząd szaf 2 – prawa część', 'x0' => 490, 'x1' => 640, 'y0' => 1266, 'h' => 38, 'etx' => 650, 'ety' => 1292, 'kotwica' => 'start'],
	'x5' => ['nazwa' => 'Rząd szaf 3 – lewa część', 'x0' => 333, 'x1' => 483, 'y0' => 1401, 'h' => 38, 'etx' => 322, 'ety' => 1427, 'kotwica' => 'end'],
	'x6' => ['nazwa' => 'Rząd szaf 3 – prawa część', 'x0' => 490, 'x1' => 640, 'y0' => 1401, 'h' => 38, 'etx' => 650, 'ety' => 1427, 'kotwica' => 'start'],
	'x7' => ['nazwa' => 'Rząd szaf 4 – lewa część', 'x0' => 333, 'x1' => 483, 'y0' => 1535, 'h' => 38, 'etx' => 322, 'ety' => 1561, 'kotwica' => 'end'],
	'x8' => ['nazwa' => 'Rząd szaf 4 – prawa część', 'x0' => 490, 'x1' => 640, 'y0' => 1535, 'h' => 38, 'etx' => 650, 'ety' => 1561, 'kotwica' => 'start'],
];
const S_CRAH_Y = [675, 795, 913, 1031, 1149, 1268, 1386, 1505, 1623];
const S_SYSTEMY = [
	'wentylacja' => ['nazwa' => 'Wentylacja', 'krotka' => 'Wentylacja', 'x' => 420, 'y' => 1790, 'max' => 2, 'teksty' => ['wyłączona', 'bieg 1', 'bieg 2']],
	'klimatyzacja' => ['nazwa' => 'Klimatyzacja', 'krotka' => 'Klima', 'x' => 129, 'y' => 1010, 'max' => 1, 'teksty' => ['wył.', 'chłodzi']],
	'pozar' => ['nazwa' => 'Sygnalizacja pożarowa', 'krotka' => 'Pożar', 'x' => 360, 'y' => 770, 'max' => 1, 'teksty' => ['czuwanie', 'POŻAR']],
	'zalanie' => ['nazwa' => 'Czujnik zalania', 'krotka' => 'Zalanie', 'x' => 650, 'y' => 1790, 'max' => 1, 'teksty' => ['sucho', 'ZALANIE']],
	'wlamanie' => ['nazwa' => 'Sygnalizacja włamania', 'krotka' => 'Włamanie', 'x' => 487, 'y' => 940, 'max' => 1, 'teksty' => ['uzbrojony', 'WŁAMANIE']],
];

function s_auto_stan(string $klucz, array $temp): int
{
	$max = max($temp);
	if ($klucz === 'wentylacja') { return $max >= S_PROGI[2] ? 2 : 1; }
	return 1;
}

function s_polacz(): mysqli
{
	$link = db_polacz();
	if (!$link) { http_response_code(500); exit('Błąd połączenia z bazą danych.'); }
	$r = mysqli_query($link, "SHOW COLUMNS FROM pomiary LIKE 'x8'");
	if ($r && mysqli_num_rows($r) === 0) {
		mysqli_query($link, 'ALTER TABLE pomiary ADD COLUMN x6 FLOAT NULL AFTER x5, ADD COLUMN x7 FLOAT NULL AFTER x6, ADD COLUMN x8 FLOAT NULL AFTER x7');
		mysqli_query($link, 'UPDATE pomiary SET x6 = ROUND(x1 + (x2 - x1) * 0.5 + 1.2, 1), x7 = ROUND(x3 + (x4 - x3) * 0.5 - 0.8, 1), x8 = ROUND(x5 + (x1 - x5) * 0.4 + 0.6, 1) WHERE x6 IS NULL');
	}
	return $link;
}

function s_wiersz(array $w): array
{
	$o = ['id' => (int)$w['id'], 'czas' => (string)$w['datetime']];
	foreach (array_keys(S_CZUJNIKI) as $k) { $o[$k] = $w[$k] === null ? null : round((float)$w[$k], 2); }
	foreach (array_keys(S_SYSTEMY) as $k) { $o[$k] = (int)$w[$k]; }
	return $o;
}

function s_ostatni(mysqli $link): ?array
{
	$r = mysqli_query($link, 'SELECT * FROM pomiary ORDER BY id DESC LIMIT 1');
	$w = $r ? mysqli_fetch_assoc($r) : null;
	return $w ? s_wiersz($w) : null;
}

function s_wiersze(mysqli $link, int $n = 0): array
{
	$sql = $n > 0
		? 'SELECT * FROM (SELECT * FROM pomiary ORDER BY id DESC LIMIT ' . $n . ') t ORDER BY id ASC'
		: 'SELECT * FROM pomiary ORDER BY id ASC';
	$r = mysqli_query($link, $sql);
	$out = [];
	while ($r && ($w = mysqli_fetch_assoc($r))) { $out[] = s_wiersz($w); }
	return $out;
}

function s_kolor_warstwy(?float $t): ?string
{
	if ($t === null) { return null; }
	if ($t < S_PROGI[0]) { return 'rgba(13,110,253,.45)'; }
	if ($t < S_PROGI[1]) { return 'rgba(25,135,84,.45)'; }
	if ($t < S_PROGI[2]) { return null; }
	if ($t < S_PROGI[3]) { return 'rgba(253,126,20,.5)'; }
	return 'rgba(220,53,69,.55)';
}

function s_menu_stan(string $k, int $w): string
{
	return S_SYSTEMY[$k]['teksty'][$w] ?? '';
}

function s_ikona(string $nazwa): string
{
	static $ikony = [
		'i-wentylator' => '<circle r="30" fill="#fff" stroke="#1f3a5f" stroke-width="3"/><g class="wirnik"><circle r="26" fill="none"/><path d="M0 0 C-4 -10 -4 -22 0 -26 C6 -22 6 -10 0 0Z" fill="#1971c2"/><path d="M0 0 C-4 -10 -4 -22 0 -26 C6 -22 6 -10 0 0Z" fill="#1971c2" transform="rotate(120)"/><path d="M0 0 C-4 -10 -4 -22 0 -26 C6 -22 6 -10 0 0Z" fill="#1971c2" transform="rotate(240)"/><circle r="4" fill="#1f3a5f"/></g>',
		'i-klima' => '<circle r="30" fill="#fff" stroke="#1f3a5f" stroke-width="3"/><g class="platek" stroke="#19a7a8" stroke-width="3.5" stroke-linecap="round"><circle r="22" fill="none" stroke="none"/><path d="M0 -22V22M-19 -11L19 11M-19 11L19 -11"/><path d="M-5 -19L0 -14L5 -19M-5 19L0 14L5 19M-21 -3L-15 -5L-17 -11M21 3L15 5L17 11M-21 3L-15 5L-17 11M21 -3L15 -5L17 -11" stroke-width="2.4" fill="none"/></g>',
		'i-pozar' => '<circle r="30" fill="#fff" stroke="#1f3a5f" stroke-width="3"/><g class="plomien"><path d="M0 -24 C10 -12 16 -4 14 6 C12 16 5 22 0 22 C-8 22 -15 16 -14 6 C-13 -2 -6 -6 -6 -16 C-3 -13 -1 -18 0 -24Z" fill="#e8590c"/><path d="M0 -6 C6 0 9 6 6 12 C4 16 2 17 0 17 C-5 17 -8 12 -6 6 C-4 2 -1 2 0 -6Z" fill="#ffd43b"/></g><g class="gasnica"><rect x="-8" y="-12" width="16" height="30" rx="4" fill="#2f9e44"/><rect x="-4" y="-18" width="8" height="7" fill="#1f3a5f"/><path d="M4 -16 H14 V-8" stroke="#1f3a5f" stroke-width="2.4" fill="none"/><rect x="-8" y="0" width="16" height="6" fill="#fff" opacity=".7"/></g>',
		'i-zalanie' => '<circle r="30" fill="#fff" stroke="#1f3a5f" stroke-width="3"/><path class="kropla" d="M0 -22 C10 -8 15 -2 15 6 C15 14 8 20 0 20 C-8 20 -15 14 -15 6 C-15 -2 -10 -8 0 -22Z" fill="#339af0"/><path class="fala" d="M-24 14 q6 -6 12 0 t12 0 t12 0 t12 0" stroke="#1971c2" stroke-width="3" fill="none"/>',
		'i-wlamanie' => '<circle r="30" fill="#fff" stroke="#1f3a5f" stroke-width="3"/><g class="syrena"><path d="M-14 14 V0 a14 14 0 0 1 28 0 V14Z" fill="#c92a2a"/><rect x="-18" y="14" width="36" height="7" rx="2" fill="#1f3a5f"/><path d="M-6 -2 a8 8 0 0 1 8 -8" stroke="#fff" stroke-width="3" fill="none" stroke-linecap="round"/></g><g class="tarcza"><path d="M0 -22 L18 -14 V2 C18 14 8 20 0 24 C-8 20 -18 14 -18 2 V-14Z" fill="#2f9e44"/><path d="M-8 1 L-2 7 L9 -6" stroke="#fff" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"/></g>',
		'i-kociol' => '<rect x="-70" y="-90" width="140" height="170" rx="14" fill="#adb5bd" stroke="#1f3a5f" stroke-width="4"/><rect x="-58" y="-78" width="116" height="60" rx="8" fill="#e9ecef"/><circle cx="-30" cy="-48" r="14" fill="#fff" stroke="#1f3a5f" stroke-width="3"/><path d="M-30 -48 L-22 -56" stroke="#e03131" stroke-width="3"/><rect x="0" y="-60" width="48" height="24" rx="4" fill="#212529"/><text x="24" y="-43" font-size="14" text-anchor="middle" fill="#69db7c" font-family="monospace">ON</text><path d="M0 -8 C14 8 22 20 18 36 C14 46 6 52 0 52 C-10 52 -20 46 -18 34 C-16 22 -6 18 -6 2 C-3 6 -1 2 0 -8Z" fill="#e8590c" class="plomien"/><path d="M0 22 C6 28 9 36 6 42 C4 46 2 47 0 47 C-5 47 -8 42 -6 36 C-4 32 -1 32 0 22Z" fill="#ffd43b" class="plomien"/><rect x="-82" y="60" width="164" height="14" rx="4" fill="#495057"/><path d="M70 -60 H100 V80 H70" stroke="#e03131" stroke-width="8" fill="none"/><path d="M-70 -60 H-100 V80 H-70" stroke="#1971c2" stroke-width="8" fill="none"/>',
	];
	return $ikony[$nazwa] ?? '';
}
