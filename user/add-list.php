<?php

require_once("../inc/auth.php");
require_login();

require_once("../inc/helpers.php");
verify_csrf();

include("../config.php");

$list = $_POST['list'] ?? '';
$user_id = $_SESSION['id'];

if ($list !== '') {
	$stmt = mysqli_prepare($conn, "INSERT INTO user_lists (user_id, list_content, list_date, list_modified) VALUES (?, ?, now(), now())");
	mysqli_stmt_bind_param($stmt, "is", $user_id, $list);
	mysqli_stmt_execute($stmt);
	$_SESSION['msg'] = "Successfully Added.";
} else {
	$_SESSION['msg'] = "OOps sorry Something was wrong.";
}

header("location: todolist.php");
exit;
