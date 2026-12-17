<?php declare(strict_types=1);
require_once 'lib.php';
wymagaj_logowania();
require_once 'geo.php';
$wizytaId = 0;
$polaczenie = db_polacz();
if ($polaczenie) {
	$wizytaId = zapisz_wizyte($polaczenie);
	mysqli_close($polaczenie);
}
$tytul = 'Zadanie 12a – SCADA i IoT';
require 'gora.php';
?>
<style>
.w-grupa{display:flex;align-items:center;gap:.6rem;margin:1.6rem 0 .9rem;padding-bottom:.5rem;border-bottom:2px solid rgba(13,110,253,.25);}
.w-grupa:first-of-type{margin-top:.4rem;}
.w-grupa i{font-size:1.5rem;color:#0d6efd;}
.w-grupa h2{font-size:1.25rem;margin:0;font-weight:600;}
.w-karta{height:100%;border:0;border-radius:14px;box-shadow:0 3px 14px rgba(15,40,80,.12);transition:transform .15s,box-shadow .15s;overflow:hidden;}
.w-karta:hover{transform:translateY(-3px);box-shadow:0 8px 22px rgba(15,40,80,.2);}
.w-karta .w-gora{background:linear-gradient(135deg,#1e3a5f,#1a9ca0);color:#fff;padding:1.1rem 1.2rem;display:flex;align-items:center;gap:.9rem;min-height:5.5rem;}
.w-karta.jasny .w-gora{background:linear-gradient(135deg,#f59e0b,#ff6b6b);}
.w-karta .w-gora i{font-size:2rem;}
.w-karta .w-gora h3{font-size:1.05rem;margin:0;font-weight:600;}
.w-karta .w-dol{display:flex;gap:.5rem;padding:.8rem 1.2rem;background:#fff;}
</style>
<div class="w-grupa"><i class="bi bi-diagram-3"></i><h2>Wizualizacja SCADA</h2></div>
<div class="row g-3">
	<div class="col-md-6 col-xl-3"><div class="card w-karta"><div class="w-gora"><i class="bi bi-diagram-3"></i><h3>SCADA – wizualizacja budynku</h3></div><div class="w-dol"><a class="btn btn-sm btn-primary flex-fill" href="s_scada.php">Otwórz</a></div></div></div>
	<div class="col-md-6 col-xl-3"><div class="card w-karta"><div class="w-gora"><i class="bi bi-graph-up"></i><h3>Wykresy temperatur</h3></div><div class="w-dol"><a class="btn btn-sm btn-primary flex-fill" href="s_wykresy.php">Otwórz</a></div></div></div>
	<div class="col-md-6 col-xl-3"><div class="card w-karta"><div class="w-gora"><i class="bi bi-sliders"></i><h3>Wirtualny sterownik – formularz</h3></div><div class="w-dol"><a class="btn btn-sm btn-primary flex-fill" href="s_formularz.php">Otwórz</a></div></div></div>
	<div class="col-md-6 col-xl-3"><div class="card w-karta"><div class="w-gora"><i class="bi bi-table"></i><h3>Tabela pomiarów</h3></div><div class="w-dol"><a class="btn btn-sm btn-primary flex-fill" href="s_tabela.php">Otwórz</a></div></div></div>
</div>
<div class="w-grupa"><i class="bi bi-geo-alt"></i><h2>Goście portalu</h2></div>
<div class="row g-3">
	<div class="col-md-6 col-xl-3"><div class="card w-karta jasny"><div class="w-gora"><i class="bi bi-geo-alt"></i><h3>Geolokalizacja i przeglądarka gości</h3></div><div class="w-dol"><a class="btn btn-sm btn-primary flex-fill" href="wizyty.php">Otwórz</a></div></div></div>
	<div class="col-md-6 col-xl-3"><div class="card w-karta jasny"><div class="w-gora"><i class="bi bi-journal-check"></i><h3>Moje logowania</h3></div><div class="w-dol"><a class="btn btn-sm btn-primary flex-fill" href="goscie_podglad.php">Otwórz</a></div></div></div>
</div>
<div class="w-grupa"><i class="bi bi-layers"></i><h2>Poprzednie zadania</h2></div>
<div class="row g-3">
	<div class="col-md-6 col-xl-3"><div class="card w-karta"><div class="w-gora"><i class="bi bi-layers"></i><h3>Zadanie 11 – Warstwy i SVG</h3></div><div class="w-dol"><a class="btn btn-sm btn-primary flex-fill" href="w_start.php">Otwórz</a></div></div></div>
</div>
<?php if ($wizytaId > 0): ?>
<script src="klient.js"></script>
<script>wyslijDaneKlienta(<?php echo $wizytaId; ?>, <?php echo json_encode(wizyta_token($wizytaId)); ?>);</script>
<?php endif; ?>
<?php require 'dol.php'; ?>
