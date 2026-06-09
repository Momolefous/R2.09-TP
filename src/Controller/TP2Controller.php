<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TP2Controller extends AbstractController
{
    #[Route('/t/p2', name: 'app_t_p2')]
    public function index(): Response
    {
        return $this->render('tp2/index.html.twig', [
            'controller_name' => 'TP2Controller',
        ]);
    }
}
