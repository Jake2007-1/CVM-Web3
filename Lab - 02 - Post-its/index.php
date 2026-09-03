<?php
	require_once("action/indexAction.php");

	$data = execute();
	require_once("partial/header.php");
?>


		<?php
		$postList = $data["tab"];
			foreach($postList as $post){
				?>
					<div><img src="images/post-it.png" alt=""> <div style='position:absolute'><?= $post[0] ?></div></div>
				<?php
			}
		?>
	
	<?php
		require_once("partial/footer.php");
	?>
	