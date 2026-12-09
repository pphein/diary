<?php

require_once("../inc/auth.php");
require_login();

require_once("../inc/helpers.php");
verify_csrf();

include("../config.php");

if (isset($_POST['submit'])) {
	$user_id = $_SESSION['id'];
	ensure_user_upload_dir($user_id);

	$targetDir = "$user_id/";
	$allowTypes = array('mp3', 'mp4', 'mpeg', 'avi', 'mpg');
	$fileNames = array_filter($_FILES['files']['name']);
	$finfo = finfo_open(FILEINFO_MIME_TYPE);

	if (!empty($fileNames)) {
		$inserted = array();

		foreach ($_FILES['files']['name'] as $key => $val) {
			$fileName = basename($_FILES['files']['name'][$key]);
			while (file_exists($targetDir . $fileName)) {
				$fileName = '-' . $fileName;
			}
			$targetFilePath = $targetDir . $fileName;
			$fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
			$tmpName = $_FILES['files']['tmp_name'][$key];
			$mime = @finfo_file($finfo, $tmpName);
			$isMedia = $mime && (str_starts_with($mime, 'audio/') || str_starts_with($mime, 'video/'));

			if (in_array($fileType, $allowTypes, true) && $isMedia) {
				if (move_uploaded_file($tmpName, $targetFilePath)) {
					$inserted[] = $fileName;
				} else {
					$_SESSION['msg'] = "File Error";
				}
			} else {
				$_SESSION['msg'] = "Invalid file types";
			}
		}

		finfo_close($finfo);

		if (!empty($inserted)) {
			$stmt = mysqli_prepare($conn, "INSERT INTO user_songs (user_id, song_title, song_date, song_modified) VALUES (?, ?, NOW(), NOW())");
			foreach ($inserted as $fileName) {
				mysqli_stmt_bind_param($stmt, "is", $user_id, $fileName);
				mysqli_stmt_execute($stmt);
			}
			$_SESSION['msg'] = "Files are uploaded successfully.";
		}
	} else {
		$_SESSION['msg'] = 'Please select a file to upload.';
	}
}

header("location: songs.php");
exit;
