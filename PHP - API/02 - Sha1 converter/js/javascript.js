window.addEventListener("load", () => {    
    let node = document.querySelector("#texte");

    node.onkeyup = () => {
        let txt = node.value;

        let formData = new FormData();
        formData.append("megatron", txt);

        // <form action="ajax.php" method="post"> ... m
        fetch("ajax.php", {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // Créer un div, mettre data dedans, et mettre dans div#result
            let parent = document.querySelector("#result");

            let newNode = document.createElement("div");
            newNode.innerText = data;

            parent.append(newNode);
        })
    }
})