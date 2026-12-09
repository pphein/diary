<?php

session_start();
include "config.php";
include_once "inc/helpers.php";

verify_csrf();

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$valid = false;
if ($result) {
	if (password_verify($password, $result['password'])) {
		$valid = true;
	} elseif ($result['password'] === md5($password)) {
		// Legacy md5 hash from before the password_hash migration: accept once, then upgrade it.
		$valid = true;
		$newHash = password_hash($password, PASSWORD_DEFAULT);
		$update = mysqli_prepare($conn, "UPDATE user SET password = ? WHERE ID = ?");
		mysqli_stmt_bind_param($update, "si", $newHash, $result['ID']);
		mysqli_stmt_execute($update);
	}
}

if ($valid) {
	session_regenerate_id(true);
	$_SESSION['auth'] = true;
	$_SESSION['id'] = $result['ID'];
	$_SESSION['name'] = $result['name'];
	$_SESSION['email'] = $result['email'];

	header("location: user/diary.php");
	exit;
} else {
	$_SESSION['error'] = "Invalid Email and password";
	header("location: login-form.php");
	exit;
}
