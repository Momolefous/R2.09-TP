# TP1 compte rendu des questions

>Mohamed CHIBOUB
BUT RT 
Tiers Temps



### __**Exercice: 1**__
 
1-1) 
***Sans redirection*** :
```
$date = date("d-m-Y");
$heure = date("H:i"); 
Print("Nous sommes le $date et il est $heure");
```

***2eme methode avec redirection*** :
```
    #[Route('/hd', name: 'heure')]
    public function test(): Response
    {
        $date = date("d-m-Y"); 
        $heure = date("H:i");
        return new Response('<html><body>On est le '.$date.' et il est '.$heure.' </body></html>');
    }
```
1-2)
On fait un formulaire 
```
    <form action="/ma-page-de-traitement" method="post">
  <ul>
    <li>
      <label for="name">Nom:</label>
      <input type="text" id="name" name="user_name" />
    </li>
    <li>
      <label for="Family name">E-mail:</label>
      <input type="text" id="fname" name="user_fname" />
    </li>
    <li>
      <label for="msg">Message:</label>
      <textarea id="msg" name="user_message"></textarea>
    </li>
    <button type='submit' name='btn'>Go</button/>


```

On fait la page de taritement :
```
<h1>Votre prénom est {{ name }} , votre nom de famille est  {{ fname }} et vottre message est {{message}}</h1>
```

On ajoute dans le controller
```
use \pdo;

 #[Route('/ma-page-de-traitement', name: 'taritement')]
    public function tarite(): Response
    {
        $date = date("d-m-Y"); 
        $heure = date("H:i");      
        
        $name = $_POST['user_name']; 
        $fname = $_POST['user_fname'];
        $message =  $_POST['user_message'];
        return $this->render('test/ma-page-de-traitement.html.twig', [
            'controller_name' => $date, 
            'test' => $heure ,
            'name' => $name,
            'fname' => $fname,
            'message' => $message
        ]);
```



### __**Exercice: 2**__

>>>tout ce qui suit est réalisé sur index.html.twig

2-1)
```
<button id="Boutton_age">Calculer mon âge</button>
<p id="id_Age"></p>

<script>
    // le bouton
    document.getElementById('Boutton_age').addEventListener('click', function() {
        // Demander l'année de naissance à l'utilisateur
        let anneeNaissance = prompt("Veuillez entrer votre année de naissance :");

        // verifier est numérique et non vide
        if (anneeNaissance === null || anneeNaissance.trim() === "" || isNaN(anneeNaissance)) {
            alert("Veuillez entrer un nombre valide pour l'année de naissance.");
            return;
        }

        // convertir en nombre entier
        anneeNaissance = parseInt(anneeNaissance, 10);

        // obtenir l'année actuelle
        const anneeActuelle = new Date().getFullYear();

        // calculer l'âge
        const age = anneeActuelle - anneeNaissance;

        // afficher l'âge
        document.getElementById('id_Age').textContent = "Vous avez " + age + " ans.";
    });
</script>
```
2-2)
 ```
<p id="monParagraphe">texte avec un secret.</p>

<script>
    const paragraphe = document.getElementById("monParagraphe");

    // la souris
    paragraphe.addEventListener("mouseover", function() {
        paragraphe.style.fontSize = "30px";
        paragraphe.style.fontStyle = "italic";
        paragraphe.style.color = "red";
    });

    // souris quitte le paragraphe
    paragraphe.addEventListener("mouseout", function() {
        paragraphe.style.fontSize = "";
        paragraphe.style.fontStyle = "";
        paragraphe.style.color = "";
    });
</script>
 ```

2-3)
 ```
 

<head>
    <meta charset="UTF-8">
    <title>Liste </title>
</head>
<body>

<h2>Liste</h2>
<ul id="listeBUT">
    <li>BUT RT</li>
    <li>BUT GIM</li>
</ul>




<input type="text" id="nouveauBUT" placeholder="Ajouter un BUT">
<button onclick="ajouterBUT()">Ajouter</button>
<button onclick="supprimerDernierBUT()">Supprimer le dernier</button>



<script>
    // fonction pour ajouter un élément à la liste
    function ajouterBUT() {
        const input = document.getElementById('nouveauBUT');
        const valeur = input.value.trim();

        if (valeur === "") {
            alert("Veuillez entrer un nom de BUT.");
            return;
        }

        const liste = document.getElementById('listeBUT');
        const nouvelElement = document.createElement('li');
        nouvelElement.textContent = valeur;

        liste.appendChild(nouvelElement);
        input.value = ""; // réinitialiser le champ
    }

    // fonction pour supprimer
    function supprimerDernierBUT() {
        const liste = document.getElementById('listeBUT');
        if (liste.lastElementChild) {
            liste.removeChild(liste.lastElementChild);
        } else {
            alert("La liste est déjà vide !");
        }
    }
</script>

 ```
2-4)
 ```
 <button id="btnAge">Calculer mon âge</button>
<p id="id_Age"></p>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script>
$(document).ready(function() {
    $("#btnAge").click(function() {
        let anneeNaissance = prompt("Veuillez entrer votre année de naissance :");

        if (!anneeNaissance || isNaN(anneeNaissance)) {
            alert("Veuillez entrer un nombre valide pour l'année de naissance.");
            return;
        }

        anneeNaissance = parseInt(anneeNaissance, 10);
        const anneeActuelle = new Date().getFullYear();
        const age = anneeActuelle - anneeNaissance;

        $("#id_Age").text("Vous avez " + age + " ans.");
    });
});
</script>

<p id="monParagraphe">Survolez ce texte avec la souris.</p>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script>
$(document).ready(function() {
    $("#monParagraphe").hover(
        function() { // souris sur le paragraphe
            $(this).css({
                "font-size": "30px",
                "font-style": "italic",
                "color": "red"
            });
        },
        function() { // souris quittant le paragraphe
            $(this).css({
                "font-size": "",
                "font-style": "",
                "color": ""
            });
        }
    );
});
</script>


<ul id="listeBUT">
    <li>BUT RT</li>
    <li>BUT GIM</li>
</ul>

<input type="text" id="nouveauBUT" placeholder="Ajouter un BUT">
<button id="btnAjouter">Ajouter</button>
<button id="btnSupprimer">Supprimer le dernier</button>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script>
$(document).ready(function() {
    $("#btnAjouter").click(function() {
        const valeur = $("#nouveauBUT").val().trim();
        if (!valeur) {
            alert("Veuillez entrer un nom de BUT.");
            return;
        }
        $("#listeBUT").append("<li>" + valeur + "</li>");
        $("#nouveauBUT").val(""); // vider le champ
    });

    $("#btnSupprimer").click(function() {
        $("#listeBUT li:last").remove();
    });
});
</script>
 ```

### __**Exercice: 3**__
 les question de cette parte se trouve dans la page /exercice 3 et dans le fichier exercice2.html.twig

 3-1)

 ```
 #[Route('/testbd', name: 'heure')]
    public function testbd(): Response
    {
      try{
$bd=new PDO("mysql:host=database:3306;dbname=R209_db","root","root") ;
$bd->exec('SET NAMES utf8') ;
}
catch (Exception $e){
die("Erreur : Connexion impossible") ;
}
$sql="SELECT * FROM Connexion WHERE Password='Momo'" ;
$req=$bd->prepare($sql) ; // étape 1 : Préparation
$req->execute() ; // étape 2 : Exécution
$lesEnreg=$req->fetchall() ; // étape 3 :Récupération
$req->closeCursor() ; // étape 4 : Destruction
$languages = array();
foreach($lesEnreg as $r) {
    $login=$r['Login'];
    $mdp=$r['Password'];
}
        return new Response($mdp);
    
    }
}
 ```

3-2
 ``` 
 ```
 

