<?php declare(strict_types=1);
require_once 'lib.php';
wymagaj_logowania();
$tytul = 'Obracanie elementów – Bootstrap';
require 'gora.php';
?>
<style>
  #rotate
  {
    width:50px; height:50px; background-color:red; margin:10px; float:left;
    transform:translate(-15px,90px) scale(2);transform-origin:0 100%;transition: all 2s ease;
  }
  #rotate:hover { background-color:black; transform:translate(-15px,0px) scale(1) rotate(50deg); }
  #donot_rotate{ width:50px; height:50px; background-color:yellow; margin:10px; float:left; }
  #rotate_green
  {
    width:50px; height:50px; background-color:green; margin:10px; float:left;
    transform:translate(-15px,90px) scale(2);transform-origin:0 100%;transition: all 2s ease;
  }
  #rotate_green:hover { background-color:black; transform:translate(-15px,0px) scale(1) rotate(360deg); }
  #rotate_blue
  {
    width:50px; height:50px; background-color:blue; margin:10px; float:left;
    transform:translate(-15px,90px) scale(2);transform-origin:0 100%;transition: all 2s ease;
  }
  #rotate_blue:hover { background-color:black; transform:translate(-15px,0px) scale(1) rotate(720deg); }
	.w-obrot { position: relative; height: 260px; overflow: hidden; }
</style>
<div class="card shadow-sm"><div class="card-body w-obrot">
    <div id="rotate">1</div> <br/>
    <div id="rotate">2</div> <br/>
    <div id="donot_rotate">3</div> <br/>
    <div id="rotate_green">4</div> <br/>
    <div id="rotate_blue">5</div> <br/>
</div></div>
<?php require 'dol.php'; ?>
