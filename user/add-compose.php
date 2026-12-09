<?php

require_once("../inc/auth.php");
require_login();

require_once("../inc/helpers.php");
verify_csrf();

include("../config.php");
$post = $_POST['post'] ?? '';
$user_id = $_SESSION['id'];

if ($post !== '') {
	$post = sanitize_html($post);
	$stmt = mysqli_prepare($conn, "INSERT INTO posts (user_id, post_content, post_date, post_modified) VALUES (?, ?, now(), now())");
	mysqli_stmt_bind_param($stmt, "is", $user_id, $post);
	mysqli_stmt_execute($stmt);
}
header("location: post.php");
exit;
