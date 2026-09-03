<!DOCTYPE html>
<html>
	<head>
		<title>Login</title>
		<link rel="stylesheet" href="css/global.css" />
	</head>
	<body>
		<div id="container">
			<header>
				<a href="index.php">Accueil</a> 
					<?php
						if ( $data["isLoggedIn"]){
							?>
							- <a href="prive.php">Privé</a> 
							- <a href="deconnexion.php"> Se Déconnecté </a>
							<?php
						}
					?>
					
			</header>