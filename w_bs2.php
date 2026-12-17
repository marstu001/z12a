<?php declare(strict_types=1);
require_once 'lib.php';
wymagaj_logowania();
$tytul = 'Przełączanie widoczności elementów – Bootstrap';
require 'gora.php';
?>
<style>
	.w-scena { position: relative; height: 200px; }
</style>
<div class="w-scena">
	<div id="layer1" style="position:absolute;width:100px;height:100px;background-color:yellow;left:50px;top:50px;visibility:visible;"></div>
	<div id="layer2" style="position:absolute;width:100px;height:100px;background-color:brown;left:150px;top:50px;visibility:hidden;"></div>
	<div id="layer3" style="position:absolute;width:100px;height:100px;background-color:red;left:250px;top:50px;visibility:hidden;"></div>
	<div id="layer4" style="position:absolute;width:100px;height:100px;background-color:green;left:350px;top:50px;visibility:hidden;"></div>
</div>
<div class="mt-3">
	<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="rd1" id="r1" onclick="myShowLayer('layer1');" checked><label class="form-check-label" for="r1">yellow</label></div>
	<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="rd1" id="r2" onclick="myShowLayer('layer2');"><label class="form-check-label" for="r2">brown</label></div>
	<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="rd1" id="r3" onclick="myShowLayer('layer3');"><label class="form-check-label" for="r3">red</label></div>
	<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="rd1" id="r4" onclick="myShowLayer('layer4');"><label class="form-check-label" for="r4">green</label></div>
</div>
<script>
function myShowLayer(id)
{
	['layer1', 'layer2', 'layer3', 'layer4'].forEach(function (l) { document.getElementById(l).style.visibility = 'hidden'; });
	document.getElementById(id).style.visibility = 'visible';
}
</script>
<?php require 'dol.php'; ?>
