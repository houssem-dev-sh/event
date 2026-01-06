<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/dash')]
final class DashboardController extends AbstractController
{
    public function checkRole(){
        $user = $this->getUser();
        if (!$user) {
            // not logged in
            return $this->redirectToRoute('app_login');
        }

        if ($user->getRole()->getName() !== 'ADMIN') {
            return $this->redirectToRoute('app_forbidden');
        }
        if (!$roleChecker->isAdmin()) {
        throw $this->createAccessDeniedException();
    }
    }
    #[Route(name: 'app_dash_index', methods: ['GET'])]
    public function index(): Response
    {
        $this->checkRole();
        return $this->render('role/dashboard.html.twig');
    }

}
