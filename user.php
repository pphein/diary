<?php
session_start();
include("config.php");
include_once("inc/helpers.php");

verify_csrf();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$agreement = !empty($_POST['agreement']) ? 1 : 0;

$nameValid = (bool) preg_match('/^[_A-Za-z0-9]+$/', $name);
$emailValid = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;

if (!$nameValid || !$emailValid || strlen($password) < 4 || !$agreement) {
	$_SESSION['msg'] = "Please fill out the form correctly.";
	header("location: signup.php");
	exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($result) {
	$_SESSION['msg'] = "Your Email has been registered! Try with Another Email!";
	header("location: signup.php");
	exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = mysqli_prepare($conn, "INSERT INTO user (name, email, password, user_registered, agreement) VALUES (?, ?, ?, now(), ?)");
mysqli_stmt_bind_param($insert, "sssi", $name, $email, $hash, $agreement);
mysqli_stmt_execute($insert);

$user_id = mysqli_insert_id($conn);

session_regenerate_id(true);
$_SESSION['auth'] = true;
$_SESSION['id'] = $user_id;
$_SESSION['email'] = $email;
$_SESSION['name'] = $name;
header("location: user/diary.php");
exit;
