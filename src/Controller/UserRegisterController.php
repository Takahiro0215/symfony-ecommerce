<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserFormType;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class UserRegisterController extends AbstractController
{
    public function __construct(
        private readonly UserRepository $userRepository
    ) {}

    #[Route('/{_locale}/user/register', name: 'app.user.register', requirements: ['_locale' => 'en|fr'], methods: ['GET','POST'])]
public function register(
    Request $request,
    UserPasswordHasherInterface $passwordHasher
): Response
{
    $user = new User();

    $form = $this->createForm(UserFormType::class, $user);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {

        $hashedPassword = $passwordHasher->hashPassword(
            $user,
            $user->getPassword()
        );
        $user->setPassword($hashedPassword);

        $user->setRole('ROLE_USER');
        $user->setIsActive(true);
        $user->setCreatedAt(new \DateTimeImmutable());

        $this->userRepository->save($user, true);

        return $this->redirectToRoute('app_login', [
            '_locale' => $request->getLocale()
        ]);
    }

    return $this->render('user_register/register.html.twig', [
        'form' => $form->createView(),
    ]);
}

}
