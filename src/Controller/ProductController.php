<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductFormType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

final class ProductController extends AbstractController
{
    use TargetPathTrait;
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

            return $this->redirectToRoute('app.product.add.success', [
                '_locale' => $request->getLocale()
            ]);
        }

        return $this->redirectToRoute('app.product.add', [
            '_locale' => $request->getLocale()
        ]);
    }

    #[Route(path: '/{_locale}/product/add-success',name: 'app.product.add.success',requirements: ['_locale' => 'en|fr'],defaults: ['_locale' => 'fr'],methods: ['GET'])]
    public function addSuccess(): Response
    {
        return $this->render('product/add-success.html.twig');
    }

    #[Route('/products', name: 'product.list', methods: ['GET'])]
    public function list(): Response
    {
        $products = $this->productRepository->findAll();

        return $this->render('product/list.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/{_locale}/products/{id}', name: 'product.show', requirements: ['_locale' => 'en|fr'], methods: ['GET'])]
    public function show(int $id): Response
    {
        $product = $this->productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException("Produit non trouvé");
        }

        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/buy/{id}', name: 'buy.now')]
    public function buyNow(
        int $id,
        Security $security,
        Request $request,
        EntityManagerInterface $em
    ): Response 
    {
        if (!$security->getUser()) {
            $this->saveTargetPath($request->getSession(), 'main', $request->getUri());
            return $this->redirectToRoute('app_login');
        }

        $product = $this->productRepository->find($id);
        if (!$product) {
            throw $this->createNotFoundException("Produit non trouvé");
        }

        $order = new \App\Entity\Order();
        $order->setUser($security->getUser());
        $order->setStatus("pending");
        $order->setCreatedAt(new \DateTimeImmutable());

        $tax = $product->getPrice() * 0.15;
        $total = $product->getPrice() + $tax;

        $order->setTaxAmount($tax);
        $order->setTotalAmount($total);

        $item = new \App\Entity\OrderItem();
        $item->setOrderEntity($order);
        $item->setProduct($product);
        $item->setQuantity(1);
        $item->setUnitPrice($product->getPrice());
        $item->setTotalPrice($product->getPrice());
        $item->setCreatedAt(new \DateTimeImmutable());

        $em->persist($order);
        $em->persist($item);
        $em->flush();

        return $this->redirectToRoute('checkout.success');
    }
}
