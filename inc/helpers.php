<?php

function load_env($path)
{
	if (!is_file($path)) {
		return;
	}

	foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
		$line = trim($line);
		if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
			continue;
		}

		[$name, $value] = explode('=', $line, 2);
		$name = trim($name);
		$value = trim($value, " \t\n\r\0\x0B\"'");

		if (getenv($name) === false) {
			putenv("$name=$value");
		}
	}
}

function e($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token()
{
	if (empty($_SESSION['csrf_token'])) {
		$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
	}
	return $_SESSION['csrf_token'];
}

function csrf_field()
{
	return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function ensure_user_upload_dir($user_id)
{
	$dir = (string) $user_id;

	if (!is_dir($dir)) {
		mkdir($dir, 0700);
	}

	$htaccess = $dir . '/.htaccess';
	if (!is_file($htaccess)) {
		file_put_contents($htaccess, "<IfModule mod_authz_core.c>\n\tRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n\tOrder allow,deny\n\tDeny from all\n</IfModule>\n");
	}

	return $dir;
}

function sanitize_html($html)
{
	// The diary editor only ever produces a small set of formatting tags.
	// Strip everything else, plus inline event handlers / javascript: URLs,
	// so stored posts can't carry a script payload.
	$allowedTags = '<p><br><b><strong><i><em><u><ul><ol><li><a><img><h1><h2><h3><h4><h5><h6><blockquote><span><div>';
	$html = strip_tags((string) $html, $allowedTags);
	$html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
	$html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $html);

	return $html;
}

function verify_csrf()
{
	$token = $_POST['csrf_token'] ?? '';
	if ($token === '' || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
		http_response_code(403);
		exit('Invalid or missing security token. Please go back and try again.');
	}
}
