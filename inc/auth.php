<?php

function require_login()
{
	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}

	if (empty($_SESSION['auth']) || empty($_SESSION['id'])) {
		header("Location: ../index.php");
		exit;
	}
}
