<?php include("../inc/header.php"); ?>

<?php include("../inc/left-menu.php"); ?>

<div class="content">
	<h1>To Write Diary Note</h1>

	<?php
	include("../config.php");
	$id = $_POST['id'] ?? '';
	$user_id = $_SESSION['id'];

	$stmt = mysqli_prepare($conn, "SELECT * FROM posts WHERE ID = ? AND user_id = ?");
	mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
	mysqli_stmt_execute($stmt);
	$result = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

	if (!$result) {
		header("location: post.php");
		exit;
	}
	?>
	<form class="compose" action="updatepost.php" method="post">
		<div id="ORIGINAL_IDWidgContainer" class="widgContainer">
			<input type="hidden" name="id" value="<?php echo e($result['ID']); ?>">
			<?php echo csrf_field(); ?>
			<textarea id="ORIGINAL_IDWidgTextarea" class="widgEditor" name="post">
			   	<?php echo $result['post_content']; ?>
			</textarea>
		</div>
		<br><br>
		<input type="submit" value="Post">
	</form>
</div>

<?php include("../inc/footer.php"); ?>
