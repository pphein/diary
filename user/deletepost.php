<?php

require_once("../inc/auth.php");
require_login();

require_once("../inc/helpers.php");
verify_csrf();

include("../config.php");

$id = $_POST['id'] ?? '';
$user_id = $_SESSION['id'];

if ($id !== '') {
	$stmt = mysqli_prepare($conn, "DELETE FROM posts WHERE ID = ? AND user_id = ?");
	mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
	mysqli_stmt_execute($stmt);
	$_SESSION['msg'] = mysqli_stmt_affected_rows($stmt) > 0 ? "success" : "Sorry";
} else {
	$_SESSION['msg'] = "Sorry";
}

header("location: post.php");
exit;
