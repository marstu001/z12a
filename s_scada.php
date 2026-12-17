<?php declare(strict_types=1);
require_once 's_lib.php';
wymagaj_logowania();
$link = s_polacz();
$o = s_ostatni($link);
mysqli_close($link);
$tytul = 'SCADA – Datacenter';
require 'gora.php';
$ikony = ['wentylacja' => 'i-wentylator', 'klimatyzacja' => 'i-klima', 'pozar' => 'i-pozar', 'zalanie' => 'i-zalanie', 'wlamanie' => 'i-wlamanie'];
$alarmy = ['pozar', 'zalanie', 'wlamanie'];
?>
<link rel="stylesheet" href="s_styl.css?v=8">
<div class="d-flex flex-wrap align-items-center gap-3 mb-3">
	<span class="s-status"><span class="s-punkt" id="s-punkt"></span> <span id="s-polaczenie">łączenie</span></span>
	<span class="text-muted"><i class="bi bi-clock"></i> <span id="s-czas"><?php echo $o ? e($o['czas']) : '—'; ?></span></span>
	<div class="ms-auto d-flex gap-2">
		<a class="btn btn-sm btn-primary" href="s_formularz.php"><i class="bi bi-sliders"></i> Sterownik</a>
	</div>
</div>
<div class="row g-3">
	<div class="col-xl-8">
		<div class="card s-karta">
			<div class="card-header"><i class="bi bi-building"></i> Rzut parteru – Datacenter</div>
			<svg class="s-plan" id="s-plan" viewBox="20 20 2230 2730" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
				<image href="podklady/parter_podklad.png" x="0" y="0" width="2263" height="2792"/>
				<image href="podklady/s_chlodzenie.png" x="0" y="0" width="2263" height="2792"/>
				<image href="podklady/s_szafy.png" x="0" y="0" width="2263" height="2792"/>
<?php foreach (S_CZUJNIKI as $k => $d): $kol = $o ? s_kolor_warstwy($o[$k]) : null; $x1a = $d['x1']; ?>
				<rect class="s-nakladka" id="ov-<?php echo $k; ?>" x="<?php echo $d['x0']; ?>" y="<?php echo $d['y0']; ?>" width="<?php echo $x1a - $d['x0']; ?>" height="<?php echo $d['h']; ?>" fill="<?php echo $kol ?? 'none'; ?>"/>
<?php endforeach; ?>
				<g id="kociol" transform="translate(1340 1720) scale(2)"><?php echo s_ikona('i-kociol'); ?></g>
				<text class="s-ikona-etykieta" x="1340" y="1940" text-anchor="middle">Kocioł grzewczy</text>
<?php foreach (S_CZUJNIKI as $k => $d): $i = (int)substr($k, 1) - 1; $sx = $d['kotwica'] === 'end' ? $d['etx'] - 104 : $d['etx']; $cy = $d['y0'] + 19; ?>
				<g class="s-znacznik" id="zn-<?php echo $k; ?>">
					<rect x="<?php echo $sx; ?>" y="<?php echo $cy - 31; ?>" width="104" height="62" rx="10" fill="#fff" stroke="<?php echo S_KOLORY[$i]; ?>"/>
					<text x="<?php echo $sx + 52; ?>" y="<?php echo $cy - 12; ?>" text-anchor="middle" font-size="17" font-weight="700" fill="<?php echo S_KOLORY[$i]; ?>"><?php echo strtoupper($k); ?></text>
					<text class="s-wartosc" id="w-<?php echo $k; ?>" x="<?php echo $sx + 52; ?>" y="<?php echo $cy + 18; ?>" text-anchor="middle" font-size="27" fill="#212529"><?php $t = $o[$k] ?? null; echo $t === null ? '—' : e(number_format($t, 1, '.', '')) . '°C'; ?></text>
				</g>
<?php endforeach; ?>
<?php foreach (S_SYSTEMY as $k => $d): $st = $o[$k] ?? 0; $poz = $k === 'klimatyzacja' ? array_map(fn($y) => [130, $y], S_CRAH_Y) + array_map(fn($y) => [845, $y], S_CRAH_Y) : [[$d['x'], $d['y']]]; if ($k === 'klimatyzacja') { $poz = array_merge(array_map(fn($y) => [130, $y], S_CRAH_Y), array_map(fn($y) => [845, $y], S_CRAH_Y)); } $sk = $k === 'klimatyzacja' ? .85 : 2.1; ?>
<?php foreach ($poz as [$px, $py]): ?>
				<g class="sys<?php echo $st && in_array($k, $alarmy, true) ? ' alarm' : ''; ?>" data-sys="<?php echo $k; ?>" data-stan="<?php echo $st; ?>" transform="translate(<?php echo $px; ?> <?php echo $py; ?>)">
					<title><?php echo e($d['nazwa']); ?></title>
					<g transform="scale(<?php echo $sk; ?>)"><?php echo s_ikona($ikony[$k]); ?></g>
				</g>
<?php endforeach; ?>
				<text class="s-ikona-etykieta" id="et-<?php echo $k; ?>" x="<?php echo $k === 'klimatyzacja' ? 62 : $d['x']; ?>" y="<?php echo $k === 'klimatyzacja' ? 590 : $d['y'] + 100; ?>" text-anchor="<?php echo $k === 'klimatyzacja' ? 'start' : 'middle'; ?>"><?php echo e(($k === 'klimatyzacja' ? $d['krotka'] . ': ' : '') . s_menu_stan($k, $st)); ?></text>
<?php endforeach; ?>
			</svg>
		</div>
	</div>
	<div class="col-xl-4"><div class="d-flex flex-column gap-3 s-lepki">
		<div class="card s-karta">
			<div class="card-header"><i class="bi bi-graph-up"></i> Przebieg temperatur</div>
			<div class="card-body"><img id="s-wykres" class="img-fluid" src="s_wykres3.php?n=60&amp;w=760&amp;h=420&amp;t=<?php echo $o ? $o['id'] : 0; ?>" alt=""></div>
		</div>
		<div class="card s-karta">
			<div class="card-header"><i class="bi bi-speedometer2"></i> Wskaźniki</div>
			<div class="card-body d-flex justify-content-around" style="min-height: 170px"><div id="g-srednia"></div><div id="g-max"></div></div>
		</div>
		<div class="card s-karta">
			<div class="card-header"><i class="bi bi-activity"></i> Stan systemów</div>
			<div class="card-body py-2">
				<ul class="list-unstyled mb-0 s-systemy">
<?php foreach (S_SYSTEMY as $k => $d): ?>
					<li><span><?php echo e($d['nazwa']); ?></span><span class="badge text-bg-secondary" id="b-<?php echo $k; ?>">—</span></li>
<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div></div>
</div>
<script src="https://www.gstatic.com/charts/loader.js"></script>
<script>
(function ()
{
	var POCZATKOWY = <?php echo json_encode($o, JSON_UNESCAPED_UNICODE); ?>;
	var NAZWY = <?php echo json_encode(array_map(fn($d) => $d['krotka'], S_SYSTEMY), JSON_UNESCAPED_UNICODE); ?>;
	var KLUCZE = ['x1', 'x2', 'x3', 'x4', 'x5', 'x6', 'x7', 'x8'];
	var ALARMY = ['pozar', 'zalanie', 'wlamanie'];
	var TEKSTY = <?php echo json_encode(array_map(fn($d) => $d['teksty'], S_SYSTEMY), JSON_UNESCAPED_UNICODE); ?>;
	var gotowe = false, ostatni = null, es = null, timer = null;

	function warstwa(t)
	{
		if (t === null) { return 'none'; }
		if (t < 30) { return 'rgba(13,110,253,.45)'; }
		if (t < 40) { return 'rgba(25,135,84,.45)'; }
		if (t < 50) { return 'none'; }
		if (t < 60) { return 'rgba(253,126,20,.5)'; }
		return 'rgba(220,53,69,.55)';
	}
	function wskazniki(d)
	{
		if (!gotowe) { return; }
		var sr = 0, mx = -1e9;
		KLUCZE.forEach(function (k) { sr += d[k]; mx = Math.max(mx, d[k]); });
		sr = Math.round(sr / 8 * 10) / 10;
		var opcje = { width: 150, height: 150, min: -50, max: 100, majorTicks: ['-50', '0', '50', '100'], minorTicks: 5, greenFrom: 30, greenTo: 40, yellowFrom: 40, yellowTo: 50, redFrom: 60, redTo: 100 };
		var t1 = google.visualization.arrayToDataTable([['Label', 'Value'], ['Średnia °C', sr]]);
		var t2 = google.visualization.arrayToDataTable([['Label', 'Value'], ['Maks. °C', mx]]);
		new google.visualization.Gauge(document.getElementById('g-srednia')).draw(t1, opcje);
		new google.visualization.Gauge(document.getElementById('g-max')).draw(t2, opcje);
	}
	function pokaz(d)
	{
		if (!d) { return; }
		ostatni = d.id;
		document.getElementById('s-czas').textContent = d.czas;
		KLUCZE.forEach(function (k)
		{
			document.getElementById('w-' + k).textContent = d[k] === null ? '—' : d[k].toFixed(1) + '°C';
			document.getElementById('ov-' + k).setAttribute('fill', warstwa(d[k]));
		});
		Object.keys(TEKSTY).forEach(function (k)
		{
			document.querySelectorAll('[data-sys="' + k + '"]').forEach(function (g)
			{
				g.setAttribute('data-stan', d[k]);
				g.classList.toggle('alarm', d[k] > 0 && ALARMY.indexOf(k) >= 0);
			});
			var b = document.getElementById('b-' + k);
			b.textContent = TEKSTY[k][d[k]];
			b.className = 'badge ' + (ALARMY.indexOf(k) >= 0 ? (d[k] ? 'text-bg-danger' : 'text-bg-success') : (d[k] ? 'text-bg-primary' : 'text-bg-secondary'));
			document.getElementById('et-' + k).textContent = (k === 'klimatyzacja' ? NAZWY[k] + ': ' : '') + TEKSTY[k][d[k]];
		});
		document.getElementById('s-wykres').src = 's_wykres3.php?n=60&w=760&h=420&t=' + d.id;
		wskazniki(d);
	}
	function stan(tekst, on)
	{
		document.getElementById('s-polaczenie').textContent = tekst;
		document.getElementById('s-punkt').classList.toggle('on', on);
	}
	function sondowanie()
	{
		if (timer) { return; }
		stan('na żywo', true);
		timer = setInterval(function ()
		{
			fetch('s_dane.php?n=1', { credentials: 'same-origin', cache: 'no-store' })
				.then(function (r) { return r.json(); })
				.then(function (d) { if (d.ostatni && d.ostatni.id !== ostatni) { pokaz(d.ostatni); } })
				.catch(function () { stan('brak połączenia', false); });
		}, 2000);
	}
	function sse()
	{
		if (!window.EventSource) { sondowanie(); return; }
		es = new EventSource('s_stream.php');
		es.onopen = function () { stan('na żywo', true); };
		es.onmessage = function (z)
		{
			stan('na żywo', true);
			try { var d = JSON.parse(z.data); if (d) { pokaz(d); } } catch (e) {}
		};
		es.onerror = function ()
		{
			stan('łączenie', false);
			if (es.readyState === 2) { es.close(); sondowanie(); }
		};
	}
	if (window.google && google.charts)
	{
		google.charts.load('current', { packages: ['gauge'] });
		google.charts.setOnLoadCallback(function () { gotowe = true; if (POCZATKOWY) { wskazniki(POCZATKOWY); } });
	}
	if (POCZATKOWY) { pokaz(POCZATKOWY); }
	sse();
})();
</script>
<?php require 'dol.php'; ?>
