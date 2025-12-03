<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home_root')]
    public function root(): Response
    {
        return $this->render('home/index.html.twig');
    }

    #[Route('/{_locale}', name: 'app_home', requirements: ['_locale' => 'en|fr'])]
    public function index(): Response
    {
        return $this->render('home/index.html.twig');
    }
}
