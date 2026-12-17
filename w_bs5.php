<?php declare(strict_types=1);
require_once 'lib.php';
wymagaj_logowania();
$tytul = 'Ikona SVG z animacją CSS – Bootstrap';
require 'gora.php';
?>
<link rel="stylesheet" href="w_face.css">
<div class="card shadow-sm"><div class="card-body">
  <p>background-image</p>
  <div> <p>img src</p> <img src="w_face.svg"/> </div>
  <div> <p>php1</p> <?php echo file_get_contents("w_face.svg"); ?> </div>
  <div> <p>php2</p> <?php readfile("w_face.svg"); ?> </div>
  <div> <p>object</p> <object type="image/svg+xml" data="w_face.svg"></object> </div>
  <div>
    <p>iframe</p>
    <iframe src="w_face.svg" scrolling="no" style="border:1px solid black;overflow:hidden;height:63;width:42;"></iframe>
  </div>
</div></div>
<?php require 'dol.php'; ?>
