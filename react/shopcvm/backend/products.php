<?php
    require_once("action/ProductAction.php");
	
	$action = new ProductAction();
	$data = $action->execute();
	
	echo json_encode($data["result"]);