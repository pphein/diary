<?php

require_once("../inc/auth.php");
require_login();

require_once("../inc/helpers.php");
verify_csrf();

include("../config.php");

$id = $_POST['id'] ?? '';
$user_id = $_SESSION['id'];

if ($id !== '') {
	$select = mysqli_prepare($conn, "SELECT file_name FROM images WHERE id = ? AND user_id = ?");
	mysqli_stmt_bind_param($select, "ii", $id, $user_id);
	mysqli_stmt_execute($select);
	$row = mysqli_fetch_assoc(mysqli_stmt_get_result($select));

	if ($row) {
		$delete = mysqli_prepare($conn, "DELETE FROM images WHERE id = ? AND user_id = ?");
		mysqli_stmt_bind_param($delete, "ii", $id, $user_id);
		mysqli_stmt_execute($delete);

		$path = $user_id . '/' . basename($row['file_name']);
		if (is_file($path)) {
			unlink($path);
		}
	}
}

header("Location: photo.php");
exit;
