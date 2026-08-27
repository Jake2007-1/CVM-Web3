<?php
	// 	$showBox = false;

	// if (!empty($_GET["searchBox"])){
	// 	$info = $_GET["searchBox"];
	// 	$showBox = true;
	// }
	$letterCount = 0;
	$mot = "";
	if (!empty($_GET["searchBox"])){
		$letterCount = strlen($_GET["searchBox"]);
		$mot = $_GET["searchBox"];
	}

	
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>String stats</title>
        <meta charset="utf-8" />
		<link href="css/global.css" rel="stylesheet" />
	</head>
	<body>
		<div>
			
			<div id="analyze-icon">
						
			</div>
			
			<form action="" method="get">
					<?php
						if($letterCount > 0){
							?>
							<div style="text-align:center">
								<?= $letterCount  ?>
						</div>
							<?php
						}
					?>
					<div id="analyze-result">
						<!--  <?php
							if ($showBox){
								?>
								<div >
									Longeur = <?= strlen($info)?> </div>
								<?php 
							}
						?> -->

						Entrez une chaîne de caractères et appuyez sur analyser
					</div>
					<div id="search-line">
						<div>
							<input type="text" name="searchBox" placeholder="Texte à analyser" value="<?=$mot?>" />
						</div>
						<div class="btn">
							<button type="submit">Analyser</button>
						</div>
				</form>
			</div>
		</div>
	</body>
</html>