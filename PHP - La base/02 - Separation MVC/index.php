<?php
	require_once("action/indexAction.php");
	// Appel du controleur pour exécuter la logique
	// Exécute la logique, et retourne les variables
	// dans un disctionnaire ($data)
	$data = execute();
	require_once("partial/header.php");
?>

	
			<h1>
				Authentification nécessaire
			</h1>
			<?php
				if($data["showError"]){
					?>
					<div style="color:red; background-color:pink; padding:3px">
						mot de passe erroné
					</div>
					<?php
				}
			?>
			<form action="" method="post">
				<div class="formLabel"><label for="courriel"> Courriel : </label></div>
				<div class="formInput"><input type="text" name="champCourriel" /></div>
				<div class="formSeparator"></div>
				
				<div class="formLabel"><label for="pwd"> Mot de passe : </label> </div>
				<div class="formInput"><input type="password" name="champMotDePasse" /></div>
				<div class="formSeparator"></div>
				
				<div class="formLabel">&nbsp;</div>
				<div class="formInput"><input type="image" src="images/submit.png" /></div>
				<div class="formSeparator"></div>
			</form>
		
<?php
	require_once("partial/footer.php");	
