<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Service\CartService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CartController extends AbstractController
{
    #[Route('/{_locale}/cart', name: 'cart.index', requirements: ['_locale' => 'en|fr'], methods: ['GET'])]
    public function index(CartService $cartService): Response
    {
        $cart = $cartService->getCartItemsDetailed();
        $total = $cartService->getTotal();

        return $this->render('cart/index.html.twig', [
            'cart' => $cart,
            'total' => $total,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'cart.add', methods: ['GET'])]
    public function add(int $id, CartService $cartService): Response
    {
        $cartService->add($id);

        return $this->redirectToRoute('product.show', ['id' => $id]);
    }

    #[Route('/cart/increase/{id}', name: 'cart.increase')]
    public function increase(int $id, CartService $cartService): Response
    {
        $cartService->increase($id);
        return $this->redirectToRoute('cart.index');
    }

    #[Route('/cart/decrease/{id}', name: 'cart.decrease')]
    public function decrease(int $id, CartService $cartService): Response
    {
        $cartService->decrease($id);
        return $this->redirectToRoute('cart.index');
    }

    #[Route('/cart/remove/{id}', name: 'cart.remove')]
    public function remove(int $id, CartService $cartService): Response
    {
        $cartService->remove($id);
        return $this->redirectToRoute('cart.index');
    }

}
