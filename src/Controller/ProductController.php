<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductFormType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    public function __construct(private readonly ProductRepository $productRepository) {}

    #[Route(path: '/product/add', name: 'app.product.add', methods: ['GET'])]
    public function addForm(): Response
    {
        $form = $this->createForm(ProductFormType::class);

        return $this->render('product/add-form.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route(path: '/product/store', name: 'app.product.store', methods: ['POST'])]
    public function store(Request $request, EntityManagerInterface $em): Response
    {
        $product = new Product();
        $product->setCreatedAt(new \DateTimeImmutable());

        $form = $this->createForm(ProductFormType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $product->setUpdatedAt(new \DateTime());

            $em->persist($product);
            $em->flush();

            return $this->redirect('/product/add-success');
        }

        return $this->redirect('/product/add');
    }

    #[Route(path: '/product/add-success', name: 'app.product.add.success', methods: ['GET'])]
    public function addSuccess(): Response
    {
        return $this->render('product/add-success.html.twig');
    }
}
