<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ErrorController extends AbstractController
{
    #[Route('/notfound', name: 'app_notfound')]
    public function index(): Response
    {
        return $this->render('error/notfound.html.twig', [
            'controller_name' => 'ErrorController',
        ]);
    }
     #[Route('/forbidden', name: 'app_forbidden')]
    public function forbidden(): Response
    {
        return $this->render('error/forbidden.html.twig', [
            'controller_name' => 'ErrorController',
        ]);
    }
}
