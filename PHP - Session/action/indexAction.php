<?php
	session_start(); // Autrement, pas de session, pas de crayon, donc pas de variable de session
	function execute() {
		$email = null;
		$connectionError = false;
		$email = $_SESSION["courriel"] ?? null;
		
		
		if (isset($_POST["courriel"]) && isset($_POST["motDePasse"])) {
			if ($_POST["courriel"] === "test@test.com" &&
			$_POST["motDePasse"] === "test") {
				
				// On doit se rappeler que la connexion a fonctionné
				
				$_SESSION["estConnecte"] = true;
				$_SESSION["courriel"] = $_POST["courriel"];
				
				$email = $_POST["courriel"];
			}
			else {
				$connectionError = true;
			}
		}
		$isLoggedIn = $_SESSION["estConnecte"] ?? false;
		
		return compact("email", "connectionError", "isLoggedIn");
	}