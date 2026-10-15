<?php
    require_once("action/ProductsAddAction.php");

    $action = new ProductsAddAction();
    $data = $action->execute();

    echo json_encode($data["result"]);