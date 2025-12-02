<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom : ',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Votre nom',
                    'id' => 'name',
                ]
            ])
            ->add('email', EmailType::class, [
                'label' => 'E-mail : ',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Adresse e-mail',
                    'id' => 'email',
                ]
            ])
            ->add('password', PasswordType::class, [
                'label' => 'Mot de passe : ',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Mot de passe',
                    'id' => 'password',
                ]
            ])
            ->add('submitButton', SubmitType::class, [
                'label' => 'Créer le compte',
                'attr' => [
                    'id' => 'submitButton',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
