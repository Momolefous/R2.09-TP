<?php



namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use \pdo;
final class TestController extends AbstractController
{
    
    #[Route('/', name: 'app_terest')]
    public function index(): Response
    {
        $date = date("d-m-Y"); 
        $heure = date("H:i"); 

        return $this->render('test/index.html.twig', [
            'controller_name' => $date, 
            'test' => $heure ,
        ]);
            
        return new Response('<html><body>'.$date.'</body></html>');
    }

    #[Route('/hd', name: 'heure')]



    public function test(): Response
    {
        $date = date("d-m-Y"); 
        $heure = date("H:i");
        return new Response('<html><body>On est le '.$date.' et il est '.$heure.' </body></html>');
    }

    #[Route('/exercice3', name: 'app_test')]
    public function exerci3(): Response
    {
        return $this->render('test/exercice3.html.twig');
            
        return new Response('<html><body>'.$date.'</body></html>');
    }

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
    }  
    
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