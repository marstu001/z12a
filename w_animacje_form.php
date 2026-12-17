<?php declare(strict_types=1);
require_once 'w_lib.php';
wymagaj_logowania();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="pl">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title>Stube</title>
</head>
<body>
<?php foreach (flash_pobierz() as [$typ, $tekst]): ?>
  <p><b><?php echo e($tekst); ?></b></p>
<?php endforeach; ?>
  <form method="post" action="w_animacje_add.php">
    <?php echo csrf_pole(); ?>
    <input type="hidden" name="powrot" value="w_index8.php">
    Pozycja początkowa X <input type="number" name="x0" min="0" max="<?php echo W_SCENA_SZER; ?>" required><br>
    Pozycja początkowa Y <input type="number" name="y0" min="0" max="<?php echo W_SCENA_WYS; ?>" required><br>
    Przesunięcie w poziomie <input type="number" name="x_delta" min="-<?php echo W_SCENA_SZER; ?>" max="<?php echo W_SCENA_SZER; ?>" required><br>
    Przesunięcie w pionie <input type="number" name="y_delta" min="-<?php echo W_SCENA_WYS; ?>" max="<?php echo W_SCENA_WYS; ?>" required><br>
    Opóźnienie startu (s) <input type="number" name="begin" step="any" min="0" max="60" required><br>
    Średnica (px) <input type="number" name="diameter" min="2" max="100" required><br>
    Czas przejścia (s) <input type="number" name="time" step="any" min="0.1" max="60" required><br>
    Kolor <input type="color" name="color" value="#ff0000" required><br>
    <input type="submit" value="Dodaj kulkę">
  </form>
  <p><a href="w_index8.php">Wizualizacja animacji</a></p>
</body>
</html>
