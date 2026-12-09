<?php include("../inc/header.php"); ?>

<?php include("../inc/left-menu.php"); ?>

<div class="content">
	<h1>Your Books are here:</h1>
	<center><?php echo e($_SESSION['msg'] ?? ''); unset($_SESSION['msg']); ?></center>

	<form action="upload-books.php" method="post" enctype="multipart/form-data">
		Select Ebook Files to Upload:
		<input type="file" name="files[]" multiple>
		<?php echo csrf_field(); ?>
		<input type="submit" name="submit" value="UPLOAD">
	</form>
	<div class="usrlist">
		<ol>
			<?php
			include "../config.php";
			$user_id = $_SESSION['id'];

			$stmt = mysqli_prepare($conn, "SELECT * FROM books WHERE user_id = ?");
			mysqli_stmt_bind_param($stmt, "i", $user_id);
			mysqli_stmt_execute($stmt);
			$presult = mysqli_stmt_get_result($stmt);

			while ($res = mysqli_fetch_array($presult)) { ?>
				<li>
					<div class="list">
						<br>
						<a href="serve.php?file=<?php echo rawurlencode($res['book_title']); ?>"><?php echo e($res['book_title']); ?></a>
						<div class="editlist">
							<form action="deletebook.php" method="post" style="display:inline">
								<input type="hidden" name="id" value="<?php echo e($res['ID']); ?>">
								<?php echo csrf_field(); ?>
								<button type="submit" class="link-button">X</button>
							</form>
						</div>
					</div>
				</li>
			<?php	} ?>
		</ol>
	</div>
</div>

<?php include("../inc/footer.php"); ?>
