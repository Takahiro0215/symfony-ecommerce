<?php

namespace App\Form;

use App\Entity\Product;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom du vêtement : ',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Nom du vêtement',
                    'id' => 'name',
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description : ',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Description du vêtement',
                    'id' => 'description',
                ],
            ])
            ->add('price', NumberType::class, [
                'label' => 'Prix (CAD) : ',
                'scale' => 2,
                'required' => true,
                'attr' => [
                    'placeholder' => 'Prix en dollars Canadiens',
                    'id' => 'price',
                ],
            ])
            ->add('stock', NumberType::class, [
                'label' => 'Stock : ',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Quantité en stock',
                    'id' => 'stock',
                ],
            ])
            ->add('image', TextType::class, [
                'label' => 'Nom de l’image : ',
                'required' => true,
                'help' => 'Nom du fichier dans le dossier "products"',
                'attr' => [
                    'placeholder' => 'ex: t-shirt1.jpg',
                    'id' => 'image',
                ],
            ])
            ->add('submitButton', SubmitType::class, [
                'label' => 'Enregistrer',
                'attr' => [
                    'id' => 'submitButton',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
        ]);
    }
}
