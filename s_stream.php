<?php declare(strict_types=1);
require_once 's_lib.php';
sesja_start();
if (empty($_SESSION['loggedin'])) { http_response_code(403); exit(); }
session_write_close();
$link = db_polacz();
if (!$link) { http_response_code(500); exit(); }
set_time_limit(0);
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('X-Accel-Buffering: no');
echo "retry: 2000\n\n";
$ostatnie = (int)($_SERVER['HTTP_LAST_EVENT_ID'] ?? 0);
$start = time();
$tik = 0;
while (!connection_aborted() && time() - $start < 50) {
	$o = s_ostatni($link);
	if ($o !== null && $o['id'] !== $ostatnie) {
		$ostatnie = $o['id'];
		echo 'id: ' . $o['id'] . "\n" . 'data: ' . json_encode($o, JSON_UNESCAPED_UNICODE) . "\n\n";
	} elseif ($o === null && $tik === 0) {
		echo "data: null\n\n";
	} elseif (++$tik % 10 === 0) {
		echo ": ping\n\n";
	}
	while (ob_get_level() > 0) { ob_end_flush(); }
	flush();
	usleep(700000);
}
mysqli_close($link);
