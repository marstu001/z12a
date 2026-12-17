<?php declare(strict_types=1);
require_once 'lib.php';
wymagaj_logowania();
$tytul = 'Przełączanie kwadratów – Bootstrap';
require 'gora.php';
?>
<style>
	.w-scena { position: relative; height: 140px; }
</style>
<div class="w-scena">
	<div id="layer1" style="position:absolute;width:100px;height:100px;background-color:yellow;left:50px;top:20px;visibility:visible;"></div>
	<div id="layer2" style="position:absolute;width:100px;height:100px;background-color:red;left:150px;top:20px;visibility:visible;"></div>
	<div id="layer3" style="position:absolute;width:100px;height:100px;background-color:blue;left:250px;top:20px;visibility:visible;"></div>
	<div id="layer4" style="position:absolute;width:100px;height:100px;background-color:brown;left:350px;top:20px;visibility:visible;"></div>
	<div id="layer5" style="position:absolute;width:100px;height:100px;background-color:green;left:450px;top:20px;visibility:visible;"></div>
</div>
<div class="mt-3">
	<input type="checkbox" class="btn-check" id="btn-check-outlined1" autocomplete="off" onclick="toggleLayer(1)" checked>
	<label class="btn btn-outline-primary" for="btn-check-outlined1">Layer 1</label>
	<input type="checkbox" class="btn-check" id="btn-check-outlined2" autocomplete="off" onclick="toggleLayer(2)" checked>
	<label class="btn btn-outline-primary" for="btn-check-outlined2">Layer 2</label>
	<input type="checkbox" class="btn-check" id="btn-check-outlined3" autocomplete="off" onclick="toggleLayer(3)" checked>
	<label class="btn btn-outline-primary" for="btn-check-outlined3">Layer 3</label>
	<input type="checkbox" class="btn-check" id="btn-check-outlined4" autocomplete="off" onclick="toggleLayer(4)" checked>
	<label class="btn btn-outline-primary" for="btn-check-outlined4">Layer 4</label>
	<input type="checkbox" class="btn-check" id="btn-check-outlined5" autocomplete="off" onclick="toggleLayer(5)" checked>
	<label class="btn btn-outline-primary" for="btn-check-outlined5">Layer 5</label>
</div>
<script>
function toggleLayer(i)
{
	var x = document.getElementById('layer' + i);
	x.style.visibility = x.style.visibility === 'hidden' ? 'visible' : 'hidden';
}
</script>
<?php require 'dol.php'; ?>
