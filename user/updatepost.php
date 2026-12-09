<?php

require_once("../inc/auth.php");
require_login();

require_once("../inc/helpers.php");
verify_csrf();

include("../config.php");

$id = $_POST['id'] ?? '';
$post = $_POST['post'] ?? '';
$user_id = $_SESSION['id'];

if ($post !== '') {
	$post = sanitize_html($post);
	$stmt = mysqli_prepare($conn, "UPDATE posts SET post_content = ?, post_modified = now() WHERE ID = ? AND user_id = ?");
	mysqli_stmt_bind_param($stmt, "sii", $post, $id, $user_id);
	mysqli_stmt_execute($stmt);
	$_SESSION['msg'] = "Successfully UPDATED";
} else {
	$_SESSION['msg'] = "OOps Sorry Something is wrong";
}

header("location: post.php");
exit;
