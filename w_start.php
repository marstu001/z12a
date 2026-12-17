<?php declare(strict_types=1);
require_once 'lib.php';
wymagaj_logowania();
$tytul = 'Zadanie 11 – Warstwy i SVG';
require 'gora.php';
?>
<link rel="stylesheet" href="p_styl.css">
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
<div class="w-grupa"><i class="bi bi-layers"></i><h2>Warstwy i widoczność</h2></div>
<div class="row g-3">
	<div class="col-md-6 col-xl-3"><div class="card w-karta"><div class="w-gora"><i class="bi bi-layers"></i><h3>Z-index</h3></div><div class="w-dol"><a class="btn btn-sm btn-outline-primary flex-fill" href="w_index1.php">Wersja podstawowa</a><a class="btn btn-sm btn-primary flex-fill" href="w_bs1.php">Bootstrap</a></div></div></div>
	<div class="col-md-6 col-xl-3"><div class="card w-karta"><div class="w-gora"><i class="bi bi-eye"></i><h3>Przełączanie widoczności elementów</h3></div><div class="w-dol"><a class="btn btn-sm btn-outline-primary flex-fill" href="w_index2.php">Wersja podstawowa</a><a class="btn btn-sm btn-primary flex-fill" href="w_bs2.php">Bootstrap</a></div></div></div>
	<div class="col-md-6 col-xl-3"><div class="card w-karta"><div class="w-gora"><i class="bi bi-bezier2"></i><h3>Przełączanie elementów SVG</h3></div><div class="w-dol"><a class="btn btn-sm btn-outline-primary flex-fill" href="w_index3.php">Wersja podstawowa</a><a class="btn btn-sm btn-primary flex-fill" href="w_bs3.php">Bootstrap</a></div></div></div>
	<div class="col-md-6 col-xl-3"><div class="card w-karta"><div class="w-gora"><i class="bi bi-toggles"></i><h3>Przełączanie kwadratów</h3></div><div class="w-dol"><a class="btn btn-sm btn-outline-primary flex-fill" href="w_index4.php">Wersja podstawowa</a><a class="btn btn-sm btn-primary flex-fill" href="w_bs4.php">Bootstrap</a></div></div></div>
</div>
<div class="w-grupa"><i class="bi bi-play-circle"></i><h2>Animacje</h2></div>
<div class="row g-3">
	<div class="col-md-6 col-xl-3"><div class="card w-karta jasny"><div class="w-gora"><i class="bi bi-emoji-smile"></i><h3>Ikona SVG z animacją CSS</h3></div><div class="w-dol"><a class="btn btn-sm btn-outline-primary flex-fill" href="w_index5.php">Wersja podstawowa</a><a class="btn btn-sm btn-primary flex-fill" href="w_bs5.php">Bootstrap</a></div></div></div>
	<div class="col-md-6 col-xl-3"><div class="card w-karta jasny"><div class="w-gora"><i class="bi bi-arrow-repeat"></i><h3>Obracanie elementów</h3></div><div class="w-dol"><a class="btn btn-sm btn-outline-primary flex-fill" href="w_index6.php">Wersja podstawowa</a><a class="btn btn-sm btn-primary flex-fill" href="w_bs6.php">Bootstrap</a></div></div></div>
	<div class="col-md-6 col-xl-3"><div class="card w-karta jasny"><div class="w-gora"><i class="bi bi-play-circle"></i><h3>Animacja SVG</h3></div><div class="w-dol"><a class="btn btn-sm btn-outline-primary flex-fill" href="w_index7.php">Wersja podstawowa</a><a class="btn btn-sm btn-primary flex-fill" href="w_bs7.php">Bootstrap</a></div></div></div>
	<div class="col-md-6 col-xl-3"><div class="card w-karta jasny"><div class="w-gora"><i class="bi bi-database"></i><h3>Animacje z bazy danych</h3></div><div class="w-dol"><a class="btn btn-sm btn-outline-primary flex-fill" href="w_index8.php">Wersja podstawowa</a><a class="btn btn-sm btn-primary flex-fill" href="w_bs8.php">Bootstrap</a></div></div></div>
</div>
<?php require 'dol.php'; ?>
