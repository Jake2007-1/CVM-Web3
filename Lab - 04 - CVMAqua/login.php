<?php
    require_once("action/Action.php");

    $action = new Action();
    $data = $action->execute();

    require_once("partial/header.php");
?>
    <form action="POST">
        <input type="text" name="username">
        <input type="text" name="password">


    </form>

<?php
    require_once("partial/footer.php");