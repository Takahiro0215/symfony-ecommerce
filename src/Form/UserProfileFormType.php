<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserProfileFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom : ',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Nom utilisateur',
                    'id' => 'name',
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'E-mail : ',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Adresse e-mail',
                    'id' => 'email',
                ],
            ])
            ->add('submitButton', SubmitType::class, [
                'label' => 'Mettre à jour',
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
