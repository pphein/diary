<?php include("../inc/header.php"); ?>

<?php include("../inc/left-menu.php"); ?>

<div class="content">
	<h1>Your Photos are here:</h1>
	<center>
		<?php echo e($_SESSION['msg'] ?? ''); unset($_SESSION['msg']); ?>
	</center>
	<form action="upload-photo.php" method="post" enctype="multipart/form-data">
		Select Image Files to Upload:
		<input type="file" name="files[]" multiple>
		<?php echo csrf_field(); ?>
		<input type="submit" name="submit" value="UPLOAD">
	</form>
	<div class="photo">
		<ul>
			<?php
			include "../config.php";
			$user_id = $_SESSION['id'];
			$stmt = mysqli_prepare($conn, "SELECT * FROM images WHERE user_id = ?");
			mysqli_stmt_bind_param($stmt, "i", $user_id);
			mysqli_stmt_execute($stmt);
			$photoresult = mysqli_stmt_get_result($stmt);

			while ($res = mysqli_fetch_array($photoresult)) { ?>
				<li>
					<div class="pic">
						<img src="serve.php?file=<?php echo rawurlencode($res['file_name']); ?>">
						<form class="edit" action="deletephoto.php" method="post">
							<input type="hidden" name="id" value="<?php echo e($res['id']); ?>">
							<?php echo csrf_field(); ?>
							<input type="submit" value="X">
						</form>
					</div>
				</li>
			<?php	} ?>
		</ul>
	</div>
	<div class="bottom">
		<a href="#"><button>Top Back</button></a>
	</div>
</div>

<?php include("../inc/footer.php"); ?>
