<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserProfileFormType;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfileController extends AbstractController
{
    #[Route(
        '/{_locale}/profile',
        name: 'app_profile',
        requirements: ['_locale' => 'en|fr'],
        methods: ['GET', 'POST']
    )]
    public function index(Request $request, UserRepository $userRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute('app_login', [
                '_locale' => $request->getLocale()
            ]);
        }

        $form = $this->createForm(UserProfileFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $user->setUpdatedAt(new \DateTime());
            $userRepository->save($user, true);

            $this->addFlash('success', 'profile.success');

            return $this->redirectToRoute('app_profile', [
                '_locale' => $request->getLocale()
            ]);
        }

        return $this->render('profile/index.html.twig', [
            'form' => $form,
        ]);
    }
}
