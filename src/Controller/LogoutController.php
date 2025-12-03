<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LogoutController extends AbstractController
{
    #[Route('/logout-success', name: 'app_logout_success')]
    public function logoutSuccess(Request $request): Response
    {
        return $this->redirectToRoute('app_login', [
            '_locale' => $request->getLocale()
        ]);
    }
}
