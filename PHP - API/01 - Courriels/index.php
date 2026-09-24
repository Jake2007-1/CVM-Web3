<?php
	require_once("action/IndexAction.php");

	$action = new IndexAction();
	$data = $action->execute();
?>
<!DOCTYPE html>
<html>
	<head>
			<title>Mon engin de courriels</title>
			<meta charset="utf-8">
			<link rel="stylesheet" href="css/global.css">
			<script>
				const checkEmails = () => {
					let formData = new FormData(); // <form>
					formData.append("username", "ken"); // <input type="text" name="username" value="asdf">
					formData.append("password", "AAAaaa111");

					fetch("ajax.php", {
						method: 'post',
						body: formData,
					})					// Appelle la page ajax.php (comme si c'était un navigateur)
					.then(response => response.json())	// Lorsque tu reçois la réponse, fais un JSON.parse des données reçues
					.then(data => {						// Lorsque le parse est terminé, alors faire etc.
						console.log(data);
						// Prendre data, le mettre dans contenantCourriels
						document.querySelector("#contenantCourriels").innerText = data;
						setTimeout(checkEmails, 100);
					})

				}		
			</script>
	</head>
	<body>
		<div class="container">
			<h1>Mes courriels</h1>
	
			<p>Vous avez actuellement</p>
			<div id="contenantCourriels">--</div> 
			<p>nouveaux courriels.</p>

			<div class="refresh-section">
				<button onclick="checkEmails()">
					<img src="images/refresh.png" alt="Rafraîchir">
				</button>
			</div>
		</div>
	</body>
</html>
