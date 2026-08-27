<?php
	function hasher($mot){
		$salt = "barfoo4321";

		// return sha1($mot . $salt);
		return password_hash($mot, PASSWORD_DEFAULT);
	}
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<title>Les fonctions</title>
		<meta charset="utf-8" />
	</head>
	<body>
		<h1>Création d'un hash</h1>
		<div>
			<?= hasher("allo") ?>
		</div>
		<div>
			<?= hasher("allo") ?>
	</div>
	</body>
</html>







