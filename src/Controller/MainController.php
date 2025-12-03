<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/{_locale}/main', name: 'app_main', requirements: ['_locale' => 'en|fr'])]
    public function index(): Response
    {
        return $this->render('main/index.html.twig');
    }
}
