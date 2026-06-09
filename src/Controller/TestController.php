<?php



namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use \pdo;
final class TestController extends AbstractController
{
    
    #[Route('/', name: 'app_test')]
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
}