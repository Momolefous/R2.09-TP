<?php

namespace App\Controller;
///namespace App\Repository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Universite;
//use AppBundle\Entity\Universite;


final class TP1Ex1Q1Controller extends AbstractController
{
    #[Route('/t/p1/ex1/q1', name: 'app_t_p1_ex1_q1')]
    public function index(): Response
    {
        return $this->render('tp1_ex1_q1/index.html.twig', [
            'controller_name' => 'TP1Ex1Q1Controller',
        ]);
    }

     #[Route('/create', name: 'app_t_p1_ex1_q1')]
 public function create_product(ManagerRegistry $doctrine): Response
    {
        $entityManager = $doctrine->getManager();

        $product = new Universite();
        $product->setNom('Keyboard2');
        $product->setLogo('momo.png');
        //$product->setDescription('Ergonomic and stylish!');

        // tell Doctrine you want to (eventually) save the Product (no queries yet)
        $entityManager->persist($product);

        // actually executes the queries (i.e. the INSERT query)
        $entityManager->flush();

        return new Response('Saved new university with id '.$product->getId());
    }


     #[Route('/vue', name: 'app_t_p1_ex1_q1')]
 public function create_vue(ManagerRegistry $doctrine): Response
    {
        $products = $doctrine
        ->getRepository(Universite::class);
        $id=3;
        $article = $products->find($id);
        //$nom=$article['nom'];
        //$products = $doctrine
        //->getRepository(Universite::class)
        //->findAll('Nom');
        //foreach ($products as $cle=> $valeur) {
 //echo $cle.' - '.$valeur.'<br />'."\n";
 //echo $article->getNom();
 return new Response($article->getNom());
//}
    

    }
#[Route('/formulaire', name: 'app_t_p1_ex1_q1')]
 public function form(ManagerRegistry $doctrine): Response
    {
        $products = $doctrine
        ->getRepository(Universite::class);
        $id=3;
        $article = $products->find($id);
        //$nom=$article['nom'];
        //$products = $doctrine
        //->getRepository(Universite::class)
        //->findAll('Nom');
        //foreach ($products as $cle=> $valeur) {
 //echo $cle.' - '.$valeur.'<br />'."\n";
 //echo $article->getNom();
return $this->render('tp1_ex1_q1/index.html.twig', [
            'controller_name' => 'TP1Ex1Q1Controller',
        ]);
}
}




