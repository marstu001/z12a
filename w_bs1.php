<?php declare(strict_types=1);
require_once 'lib.php';
wymagaj_logowania();
$tytul = 'Z-index – Bootstrap';
require 'gora.php';
?>
<style>
	.w-scena { position: relative; height: 270px; }
</style>
<div class="w-scena">
	<div id="layer1" style="position:absolute;width:150px;height:150px;background-color:yellow;left:100px;top:60px;visibility:visible;">Yellow</div>
	<div id="layer2" style="position:absolute;width:100px;height:100px;background-color:orange;left:70px;top:90px;visibility:visible;">Orange</div>
	<div id="layer3" style="position:absolute;width:100px;height:100px;background-color:red;left:130px;top:120px;visibility:visible;">Red</div>
	<div id="layer4" style="position:absolute;width:100px;height:100px;background-color:blue;left:160px;top:50px;visibility:visible;">Blue</div>
	<div id="layer5" style="position:absolute;width:100px;height:100px;background-color:green;left:190px;top:100px;visibility:visible;">Green</div>
</div>
<div class="mt-3">
	<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="rd1" id="r1" onclick="ontop('layer1');"><label class="form-check-label" for="r1">Yellow</label></div>
	<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="rd1" id="r2" onclick="ontop('layer2');"><label class="form-check-label" for="r2">Orange</label></div>
	<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="rd1" id="r3" onclick="ontop('layer3');"><label class="form-check-label" for="r3">Red</label></div>
	<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="rd1" id="r4" onclick="ontop('layer4');"><label class="form-check-label" for="r4">Blue</label></div>
	<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="rd1" id="r5" onclick="ontop('layer5');"><label class="form-check-label" for="r5">Green</label></div>
</div>
<script>
function ontop(id)
{
	['layer1', 'layer2', 'layer3', 'layer4', 'layer5'].forEach(function (l) { document.getElementById(l).style.zIndex = 0; });
	document.getElementById(id).style.zIndex = 1;
}
</script>
<?php require 'dol.php'; ?>
