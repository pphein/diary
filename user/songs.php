<?php include("../inc/header.php"); ?>

<?php include("../inc/left-menu.php"); ?>

<div class="content">
	<h1>Your Songs are here:</h1>
	<center>
		<?php echo e($_SESSION['msg'] ?? ''); unset($_SESSION['msg']); ?>
	</center>
	<form action="upload-songs.php" method="post" enctype="multipart/form-data">
		Select Song Files to Upload:
		<input type="file" name="files[]" multiple>
		<?php echo csrf_field(); ?>
		<input type="submit" name="submit" value="UPLOAD">
	</form>
	<div class="usrlist">
		<ol>
			<?php
			include "../config.php";
			$user_id = $_SESSION['id'];
			$stmt = mysqli_prepare($conn, "SELECT * FROM user_songs WHERE user_id = ?");
			mysqli_stmt_bind_param($stmt, "i", $user_id);
			mysqli_stmt_execute($stmt);
			$presult = mysqli_stmt_get_result($stmt);

			while ($res = mysqli_fetch_array($presult)) { ?>
				<li>
					<div class="list">
						<br>
						<a href="serve.php?file=<?php echo rawurlencode($res['song_title']); ?>"><?php echo e($res['song_title']); ?></a>
						<div class="editlist">
							<form action="deletesong.php" method="post" style="display:inline">
								<input type="hidden" name="id" value="<?php echo e($res['ID']); ?>">
								<?php echo csrf_field(); ?>
								<button type="submit" class="link-button">X</button>
							</form>
						</div>
					</div>
				</li>
			<?php } ?>
		</ol>
	</div>
	<div class="bottom">
		<a href="#"><button>Top Back</button></a>
	</div>
</div>

<?php include("../inc/footer.php"); ?>
