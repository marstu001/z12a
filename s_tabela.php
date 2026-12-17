<?php declare(strict_types=1);
require_once 's_lib.php';
wymagaj_logowania();
$tytul = 'Tabela pomiarów';
require 'gora.php';
?>
<link rel="stylesheet" href="s_styl.css?v=8">
<div class="card s-karta">
	<div class="table-responsive s-przewijana">
		<table class="table table-sm table-striped table-hover align-middle mb-0" id="s-tabela">
			<thead class="table-dark">
				<tr><th>id</th><th>x1</th><th>x2</th><th>x3</th><th>x4</th><th>x5</th><th>x6</th><th>x7</th><th>x8</th><th>Data/Godzina</th><th>Went.</th><th>Klima</th><th>Pożar</th><th>Zalanie</th><th>Włamanie</th></tr>
			</thead>
			<tbody></tbody>
		</table>
	</div>
</div>
<script>
(function ()
{
	var tb = document.querySelector('#s-tabela tbody');
	var ostatnie = null;
	function komorka(tr, tekst, klasa)
	{
		var td = document.createElement('td');
		if (klasa) { var b = document.createElement('span'); b.className = klasa; b.textContent = tekst; td.appendChild(b); }
		else { td.textContent = tekst; }
		tr.appendChild(td);
	}
	function rysuj(d)
	{
		tb.textContent = '';
		d.wiersze.forEach(function (w)
		{
			var tr = document.createElement('tr');
			komorka(tr, w.id);
			['x1', 'x2', 'x3', 'x4', 'x5', 'x6', 'x7', 'x8'].forEach(function (k) { komorka(tr, w[k] === null ? '' : w[k]); });
			komorka(tr, w.czas);
			komorka(tr, ['0', '1', '2'][w.wentylacja], w.wentylacja ? 'badge text-bg-primary' : 'badge text-bg-secondary');
			komorka(tr, w.klimatyzacja ? 'ON' : 'OFF', w.klimatyzacja ? 'badge text-bg-info' : 'badge text-bg-secondary');
			komorka(tr, w.pozar ? 'ALARM' : 'OK', w.pozar ? 'badge text-bg-danger' : 'badge text-bg-success');
			komorka(tr, w.zalanie ? 'ALARM' : 'OK', w.zalanie ? 'badge text-bg-danger' : 'badge text-bg-success');
			komorka(tr, w.wlamanie ? 'ALARM' : 'OK', w.wlamanie ? 'badge text-bg-danger' : 'badge text-bg-success');
			tb.appendChild(tr);
		});
	}
	function odswiez()
	{
		fetch('s_dane.php?n=200', { credentials: 'same-origin', cache: 'no-store' })
			.then(function (r) { return r.json(); })
			.then(function (d)
			{
				var id = d.ostatni ? d.ostatni.id : 0;
				if (id !== ostatnie) { ostatnie = id; rysuj(d); }
			})
			.catch(function () {});
	}
	odswiez();
	setInterval(odswiez, 2000);
})();
</script>
<?php require 'dol.php'; ?>
