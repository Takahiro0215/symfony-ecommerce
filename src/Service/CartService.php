<?php

namespace App\Service;

use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    private $session;
    private ProductRepository $productRepository;

    public function __construct(RequestStack $requestStack, ProductRepository $productRepository)
    {
        $this->session = $requestStack->getSession();
        $this->productRepository = $productRepository;
    }

    private function getCart(): array
    {
        return $this->session->get('cart', []);
    }

    private function saveCart(array $cart): void
    {
        $this->session->set('cart', $cart);
    }

    public function add(int $productId): void
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            $cart[$productId]++;
        } else {
            $cart[$productId] = 1;
        }

        $this->saveCart($cart);
    }

    public function increase(int $productId): void
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            $cart[$productId]++;
            $this->saveCart($cart);
        }
    }

    public function decrease(int $productId): void
    {
        $cart = $this->getCart();

        if (!isset($cart[$productId])) {
            return;
        }

        if ($cart[$productId] > 1) {
            $cart[$productId]--;
        } else {
            unset($cart[$productId]);
        }

        $this->saveCart($cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            $this->saveCart($cart);
        }
    }

    public function clear(): void
    {
        $this->session->remove('cart');
    }

    public function getCartItemsDetailed(): array
    {
        $cart = $this->getCart();
        $items = [];

        foreach ($cart as $id => $qty) {
            $product = $this->productRepository->find($id);

            if ($product) {
                $items[] = [
                    'product'  => $product,
                    'id'       => $id,
                    'name'     => $product->getName(),
                    'price'    => $product->getPrice(),
                    'image'    => $product->getImage(),
                    'qty'      => $qty,
                    'subtotal' => $product->getPrice() * $qty,
                ];
            }
        }

        return $items;
    }

    public function getTotal(): float
    {
        $cart = $this->getCart();
        $total = 0;

        foreach ($cart as $id => $qty) {
            $product = $this->productRepository->find($id);

            if ($product) {
                $total += $product->getPrice() * $qty;
            }
        }

        return $total;
    }
}
