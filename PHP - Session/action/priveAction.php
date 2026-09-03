<?php
	session_start();
	
	function execute() {
		$cc = "4540 1233 5645 3453";

		if(empty($_SESSION["estConnecte"]) ){
			$_SESSION["estConnecte"] = false;
		}

		if( !$_SESSION["estConnecte"] ){
			header("location:index.php");
			exit;
		}
		$isLoggedIn = $_SESSION["estConnecte"] ?? false;
		
		return compact("cc", "isLoggedIn");
	}