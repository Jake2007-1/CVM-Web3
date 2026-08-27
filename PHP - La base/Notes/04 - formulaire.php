<?php
	$showBox = false;
	// $_GET si en get
	// $_POST si en post

	// Sécurité, accès au données, traitement formulaire, avant DOCTYPE
	if (!empty($_GET["info"])){
		$info = $_GET["info"];
		$showBox = true;
	}
	$info2 = $_GET["info"] ?? "";
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<title>Les formulaires</title>
		<meta charset="utf-8" />
	</head>
	<body>
		<?php
			if ($showBox){
				?>
				<div style="color:green;background-color: rgba(0,255,0 ,0,2)"> Bravo!!! </div>
				<?php 
			}
		?>
		<form action="" method="get">
			<div>
				Info : <input type="text" name="info" />
			</div>
			<div>
				<!-- <input type="submit" value="Go!" /> -->
				<button type="submit">Envoyer</button>
			</div>
		</form>
	</body>
</html>







