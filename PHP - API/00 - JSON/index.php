<?php
	$tab = array("asfd", 123, "asdfasfd");
	$tab = json_encode($tab); // prend la structure/tableau ou autre, et transforme en JSON
	// $tab = json_decode($tab);
	echo $tab;
?>
<!DOCTYPE html>
<html>
	<head>
			<title>JSON</title>
			<meta charset="utf-8">
	</head>
	<body>
		<div>
			<script>
				let tab = JSON.stringify(new Array("safdfs", 333, "aaa"));
				console.log(tab);
				tab = JSON.parse(tab);
				console.log(tab);
			</script>
		</div>
	</body>
</html>
