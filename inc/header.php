<?php

include_once("auth.php");
require_login();
$auth = true;

include_once("../config.php");
include_once("helpers.php");
?>

<!DOCTYPE html>
<meta utf="8" lang="myan">
<html>

<head>
	<link rel="stylesheet" type="text/css" href="../widgEditor/css/widgContent.css">
	<link rel="stylesheet" type="text/css" href="../widgEditor/css/widgEditor.css">
	<script src="../widgEditor/scripts/widgEditor.js"></script>
	<title><?php echo e($_SESSION['name']); ?>'s Diary</title>
	<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>

<body>
	<div class="header">
		<ul class="menu">
			<li><a href="../user/diary.php">Diary</a></li>
			<li><a href="../user/post.php">Post</a></li>
			<li><a href="../user/photo.php">Photos</a></li>
			<li><a href="../logout.php">Log out</a></li>
			<li>
				<a href=""><?php echo e($_SESSION['name']); ?></a>
			</li>
		</ul>
	</div>
	<div class="main-body">
