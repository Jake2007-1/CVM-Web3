<?php
	// À compléter
	require_once("utils/morse-utils.php");
	 function execute(){

	 	if (!empty($_POST["message-traduire"])) {
	 		$message = $_POST["message-traduire"];
	 		$messageTraduit = encodeMorse($message);
	 	} elseif (!empty($_POST["message-traduit"])) {
	 		$message = $_POST["message-traduit"];
	 		$messageTraduit = decodeMorse($message);
	 	} else {
	 		$messageTraduit = "";
	 	}

	 	return compact("messageTraduit");
	 }