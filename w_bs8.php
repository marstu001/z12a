<?php declare(strict_types=1);
require_once 'w_lib.php';
wymagaj_logowania();
$link = db_polacz();
$animacje = $link ? w_animacje($link) : [];
if ($link) { mysqli_close($link); }
$tytul = 'Wizualizacja animacji z bazy danych';
require 'gora.php';
?>
<?php foreach (flash_pobierz() as [$typ, $tekst]): ?>
<div class="alert alert-<?php echo e($typ); ?>" role="alert"><?php echo e($tekst); ?></div>
<?php endforeach; ?>
<div class="row g-3">
	<div class="col-xl-7">
		<div class="card shadow-sm h-100">
			<div class="card-header"><i class="bi bi-diagram-3"></i> Animowane kulki (<?php echo count($animacje); ?>)</div>
			<div class="card-body p-3"><?php echo w_scena_svg($animacje, isset($_GET['nowa'])); ?></div>
		</div>
	</div>
	<div class="col-xl-5">
		<div class="card shadow-sm mb-3">
			<div class="card-header"><i class="bi bi-plus-circle"></i> Dodaj nową kulkę</div>
			<div class="card-body">
				<form method="post" action="w_animacje_add.php" class="row g-2">
					<?php echo csrf_pole(); ?>
					<input type="hidden" name="powrot" value="w_bs8.php">
					<div class="col-6"><label class="form-label" for="f-x0">Pozycja początkowa X</label><input class="form-control" id="f-x0" type="number" name="x0" min="0" max="<?php echo W_SCENA_SZER; ?>" required></div>
					<div class="col-6"><label class="form-label" for="f-y0">Pozycja początkowa Y</label><input class="form-control" id="f-y0" type="number" name="y0" min="0" max="<?php echo W_SCENA_WYS; ?>" required></div>
					<div class="col-6"><label class="form-label" for="f-dx">Przesunięcie w poziomie</label><input class="form-control" id="f-dx" type="number" name="x_delta" min="-<?php echo W_SCENA_SZER; ?>" max="<?php echo W_SCENA_SZER; ?>" required></div>
					<div class="col-6"><label class="form-label" for="f-dy">Przesunięcie w pionie</label><input class="form-control" id="f-dy" type="number" name="y_delta" min="-<?php echo W_SCENA_WYS; ?>" max="<?php echo W_SCENA_WYS; ?>" required></div>
					<div class="col-6"><label class="form-label" for="f-b">Opóźnienie startu (s)</label><input class="form-control" id="f-b" type="number" name="begin" step="any" min="0" max="60" required></div>
					<div class="col-6"><label class="form-label" for="f-d">Średnica (px)</label><input class="form-control" id="f-d" type="number" name="diameter" min="2" max="100" required></div>
					<div class="col-6"><label class="form-label" for="f-t">Czas przejścia (s)</label><input class="form-control" id="f-t" type="number" name="time" step="any" min="0.1" max="60" required></div>
					<div class="col-6"><label class="form-label" for="f-c">Kolor</label><input class="form-control form-control-color w-100" id="f-c" type="color" name="color" value="#ff0000" required></div>
					<div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg"></i> Dodaj kulkę</button></div>
				</form>
			</div>
		</div>
		<div class="card shadow-sm">
			<div class="card-header"><i class="bi bi-table"></i> Zapisane animacje</div>
			<div class="table-responsive" style="max-height: 20rem; overflow: auto">
				<table class="table table-sm table-striped align-middle mb-0">
					<thead class="table-dark"><tr><th>Nr</th><th>X</th><th>Y</th><th>Δ poziomo</th><th>Δ pionowo</th><th>Start (s)</th><th>Średnica</th><th>Czas (s)</th><th>Kolor</th><th></th></tr></thead>
					<tbody>
<?php foreach ($animacje as $a): ?>
						<tr>
							<td><?php echo (int)$a['id']; ?></td><td><?php echo (int)$a['x0']; ?></td><td><?php echo (int)$a['y0']; ?></td><td><?php echo (int)$a['x_delta']; ?></td><td><?php echo (int)$a['y_delta']; ?></td><td><?php echo e((string)$a['begin']); ?></td><td><?php echo (int)$a['diameter']; ?></td><td><?php echo e((string)$a['time']); ?></td>
							<td><span class="badge" style="background: <?php echo e((string)$a['color']); ?>">&nbsp;&nbsp;</span></td>
							<td>
								<form method="post" action="w_animacje_add.php" class="m-0">
									<?php echo csrf_pole(); ?>
									<input type="hidden" name="powrot" value="w_bs8.php">
									<input type="hidden" name="akcja" value="usun">
									<input type="hidden" name="id" value="<?php echo (int)$a['id']; ?>">
									<button class="btn btn-sm btn-outline-danger py-0" type="submit"><i class="bi bi-trash"></i></button>
								</form>
							</td>
						</tr>
<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
<?php require 'dol.php'; ?>
