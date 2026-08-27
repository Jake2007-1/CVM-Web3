<?php 
	// phpt
	$valeur = "a";
	$nom = "Jacob";
	if ($valeur == "a"){
		$valeur = $valeur . 4;
		// La concatenation est le .
		// $valeur = $valeur + 4;
		// + est uniquement pour les additions de nombre
	}
	echo $valeur;
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<title>Variables</title>
		<meta charset="utf-8" />
	</head>
	<body>
		Nom : <?php echo $valeur ?>
		<br>
		<!-- Snippet phpe -->
		Nom (version alternative) <?= $valeur?>
		
	</body>
	
</html>







