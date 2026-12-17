<?php declare(strict_types=1);
require_once 'w_lib.php';
wymagaj_logowania();
$link = db_polacz();
$animacje = $link ? w_animacje($link) : [];
if ($link) { mysqli_close($link); }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="pl">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title>Stube</title>
</head>
<body>
  <?php echo w_scena_svg($animacje, isset($_GET['nowa'])); ?>
  <p><a href="w_animacje_form.php">Dodaj kulkę</a> | liczba kulek: <?php echo count($animacje); ?></p>
</body>
</html>
