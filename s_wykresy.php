<?php declare(strict_types=1);
require_once 's_lib.php';
wymagaj_logowania();
$tytul = 'Wykresy';
require 'gora.php';
?>
<link rel="stylesheet" href="s_styl.css?v=8">
<div class="row g-3">
	<div class="col-xl-5">
		<div class="card s-karta h-100"><div class="card-header"><i class="bi bi-bar-chart"></i> Ostatni pomiar</div><div class="card-body"><img id="w2" class="img-fluid" src="s_wykres2.php" alt=""></div></div>
	</div>
	<div class="col-xl-7">
		<div class="card s-karta h-100"><div class="card-header"><i class="bi bi-graph-up"></i> Wszystkie pomiary</div><div class="card-body"><img id="w3" class="img-fluid" src="s_wykres3.php" alt=""></div></div>
	</div>
	<div class="col-12">
		<div class="card s-karta"><div class="card-header"><i class="bi bi-google"></i> Google Charts</div><div class="card-body"><div id="g-linie" style="height: 380px"></div></div></div>
	</div>
</div>
<script src="https://www.gstatic.com/charts/loader.js"></script>
<script>
(function ()
{
	var ostatnie = null;
	var gotowe = false;
	function google_rysuj(d)
	{
		if (!gotowe) { return; }
		var t = new google.visualization.DataTable();
		t.addColumn('string', 'Czas');
		['X1', 'X2', 'X3', 'X4', 'X5', 'X6', 'X7', 'X8'].forEach(function (n) { t.addColumn('number', n); });
		d.wiersze.slice().reverse().forEach(function (w) { t.addRow([w.czas.substr(11), w.x1, w.x2, w.x3, w.x4, w.x5, w.x6, w.x7, w.x8]); });
		new google.visualization.LineChart(document.getElementById('g-linie')).draw(t, { colors: ['#e03131', '#1971c2', '#2f9e44', '#f08c00', '#7048e8', '#0c8599', '#d6336c', '#5c940d'], legend: { position: 'bottom' }, chartArea: { width: '90%', height: '70%' }, curveType: 'function' });
	}
	function odswiez()
	{
		fetch('s_dane.php?n=100', { credentials: 'same-origin', cache: 'no-store' })
			.then(function (r) { return r.json(); })
			.then(function (d)
			{
				var id = d.ostatni ? d.ostatni.id : 0;
				if (id === ostatnie) { return; }
				ostatnie = id;
				document.getElementById('w2').src = 's_wykres2.php?t=' + id;
				document.getElementById('w3').src = 's_wykres3.php?t=' + id;
				google_rysuj(d);
			})
			.catch(function () {});
	}
	if (window.google && google.charts)
	{
		google.charts.load('current', { packages: ['corechart'] });
		google.charts.setOnLoadCallback(function () { gotowe = true; ostatnie = null; odswiez(); });
	}
	odswiez();
	setInterval(odswiez, 2000);
})();
</script>
<?php require 'dol.php'; ?>
