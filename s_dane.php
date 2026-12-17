<?php declare(strict_types=1);
require_once 's_lib.php';
sesja_start();
if (empty($_SESSION['loggedin'])) { http_response_code(403); exit(); }
session_write_close();
$n = max(1, min(500, (int)($_GET['n'] ?? 50)));
$link = s_polacz();
$wiersze = s_wiersze($link, $n);
mysqli_close($link);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode(['ostatni' => $wiersze ? $wiersze[count($wiersze) - 1] : null, 'wiersze' => array_reverse($wiersze)], JSON_UNESCAPED_UNICODE);
