<?php declare(strict_types=1);
require_once 's_lib.php';
wymagaj_logowania();
$link = s_polacz();
$o = s_ostatni($link);
$ostatnie = array_reverse(s_wiersze($link, 6));
mysqli_close($link);
$tytul = 'Wirtualny sterownik';
require 'gora.php';
?>
<link rel="stylesheet" href="s_styl.css?v=8">
<?php foreach (flash_pobierz() as [$typ, $tekst]): ?>
<div class="alert alert-<?php echo e($typ); ?>" role="alert"><?php echo e($tekst); ?></div>
<?php endforeach; ?>
<form method="post" action="s_add.php" class="row g-3">
	<?php echo csrf_pole(); ?>
	<div class="col-lg-6">
		<div class="card s-karta h-100">
			<div class="card-header"><i class="bi bi-thermometer-half"></i> Czujniki temperatury</div>
			<div class="card-body">
<?php foreach (S_CZUJNIKI as $k => $d): ?>
				<div class="s-wiersz s-temp">
					<span class="s-c s-id" style="box-shadow: inset 6px 0 0 <?php echo S_KOLORY[(int)substr($k, 1) - 1]; ?>"><?php echo strtoupper($k); ?></span>
					<span class="s-c"><?php echo e($d['nazwa']); ?></span>
					<input type="number" step="any" class="form-control" name="<?php echo $k; ?>" min="<?php echo S_MIN; ?>" max="<?php echo S_MAX; ?>" value="<?php echo $o ? e((string)$o[$k]) : ''; ?>" required>
					<span class="s-c s-jedn">°C</span>
				</div>
<?php endforeach; ?>
			</div>
		</div>
	</div>
	<div class="col-lg-6">
		<div class="card s-karta h-100">
			<div class="card-header"><i class="bi bi-sliders"></i> Systemy budynku</div>
			<div class="card-body">
				<div class="s-wiersz s-sys">
					<span class="s-c"><i class="bi bi-fan me-2"></i> Wentylacja</span>
					<select class="form-select" name="wentylacja">
						<option value="auto" selected>auto – wg temperatury</option>
<?php foreach (['wyłączona (awaria)', 'bieg 1 (wolno)', 'bieg 2 (szybko)'] as $i => $t): ?>
						<option value="<?php echo $i; ?>"><?php echo $i . ' – ' . $t; ?></option>
<?php endforeach; ?>
					</select>
				</div>
				<div class="s-wiersz s-sys">
					<span class="s-c"><i class="bi bi-snow me-2"></i> Klimatyzacja (CRAH)</span>
					<select class="form-select" name="klimatyzacja">
						<option value="auto" selected>auto – stale włączona</option>
						<option value="0">0 – wyłączona (awaria)</option>
						<option value="1">1 – włączona</option>
					</select>
				</div>
<?php foreach (['pozar' => 'bi-fire', 'zalanie' => 'bi-droplet-half', 'wlamanie' => 'bi-shield-exclamation'] as $k => $ik): ?>
				<div class="s-wiersz s-sys">
					<span class="s-c"><i class="bi <?php echo $ik; ?> me-2"></i> <?php echo e(S_SYSTEMY[$k]['nazwa']); ?></span>
					<select class="form-select" name="<?php echo $k; ?>">
						<option value="0"<?php echo ($o[$k] ?? 0) === 0 ? ' selected' : ''; ?>>0 – nieaktywny</option>
						<option value="1"<?php echo ($o[$k] ?? 0) === 1 ? ' selected' : ''; ?>>1 – aktywny</option>
					</select>
				</div>
<?php endforeach; ?>
			</div>
		</div>
	</div>
	<div class="col-12">
		<button class="btn btn-primary btn-lg" type="submit"><i class="bi bi-send"></i> Wyślij</button>
		<a class="btn btn-outline-secondary btn-lg" href="s_scada.php"><i class="bi bi-diagram-3"></i> SCADA</a>
	</div>
</form>
<div class="card s-karta mt-3">
	<div class="card-header"><i class="bi bi-clock-history"></i> Ostatnio wysłane pomiary</div>
	<div class="table-responsive">
		<table class="table table-sm table-striped align-middle mb-0 s-ostatnie">
			<thead><tr><th>Nr</th><th>Data/Godzina</th><th>X1</th><th>X2</th><th>X3</th><th>X4</th><th>X5</th><th>X6</th><th>X7</th><th>X8</th><th>Wentylacja</th><th>Klimatyzacja</th><th>Pożar</th><th>Zalanie</th><th>Włamanie</th></tr></thead>
			<tbody>
<?php foreach ($ostatnie as $w): ?>
				<tr><td><?php echo $w['id']; ?></td><td><?php echo e($w['czas']); ?></td><td><?php echo $w['x1']; ?></td><td><?php echo $w['x2']; ?></td><td><?php echo $w['x3']; ?></td><td><?php echo $w['x4']; ?></td><td><?php echo $w['x5']; ?></td><td><?php echo $w['x6']; ?></td><td><?php echo $w['x7']; ?></td><td><?php echo $w['x8']; ?></td><td><?php echo e(s_menu_stan('wentylacja', $w['wentylacja'])); ?></td><td><?php echo e(s_menu_stan('klimatyzacja', $w['klimatyzacja'])); ?></td><td><?php echo e(s_menu_stan('pozar', $w['pozar'])); ?></td><td><?php echo e(s_menu_stan('zalanie', $w['zalanie'])); ?></td><td><?php echo e(s_menu_stan('wlamanie', $w['wlamanie'])); ?></td></tr>
<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
<?php require 'dol.php'; ?>
