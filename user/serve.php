<?php

require_once("../inc/auth.php");
require_login();

$user_id = $_SESSION['id'];
$file = basename($_GET['file'] ?? '');

if ($file === '') {
	http_response_code(400);
	exit('Bad request');
}

$path = $user_id . '/' . $file;

if (!is_file($path)) {
	http_response_code(404);
	exit('Not found');
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $path);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="' . rawurlencode($file) . '"');
readfile($path);
exit;
