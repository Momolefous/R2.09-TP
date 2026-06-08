# TP1 compte rendu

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
