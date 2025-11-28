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

    #[Route('/user/register', name: 'app.user.register', methods: ['GET'])]
    public function registerForm(): Response
    {
        $form = $this->createForm(UserFormType::class);

        return $this->render('user_register/register.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/user/register/store', name: 'app.user.register.store', methods: ['POST'])]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher
    ): Response
    {
        $form = $this->createForm(UserFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $user = new User();
            $user->setName($form->get('name')->getData());
            $user->setEmail($form->get('email')->getData());

            $hashedPassword = $passwordHasher->hashPassword(
                $user,
                $form->get('password')->getData()
            );
            $user->setPassword($hashedPassword);

            $user->setRole("ROLE_USER");
            $user->setIsActive(true);
            $user->setCreatedAt(new \DateTimeImmutable());

            $this->userRepository->save($user, true);

            return $this->redirect('/login');
        }

        return $this->redirect('/user/register');
    }

}
