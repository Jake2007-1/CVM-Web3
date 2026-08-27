<!DOCTYPE html>
<html lang="fr">
	<head>
		<title>Boucles</title>
		<meta charset="utf-8" />
	</head>
	<body>
		<h1>Champs radio</h1>
		<?php
			
			for($i = 0; $i < 20; $i++){
				?>
				<div>
				<input type='radio' name = "choix" value="<?= $i?>"> <?= $i; ?>
				</div>
				<?php
			}

			$tab = array(); // [];
			array_push($tab, "elem1");
			$tab[] = "elem2";
			$tab[] = "elem3";

			foreach( $tab as $elem){
				echo $elem . " - ";
			}

			var_dump($tab);
			
		?>
	</body>
</html>







