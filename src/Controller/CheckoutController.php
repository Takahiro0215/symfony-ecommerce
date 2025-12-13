<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Service\CartService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Util\TargetPathTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Service\PayPalService;

class CheckoutController extends AbstractController
{
    use TargetPathTrait;
#[Route('/{_locale}/checkout',name: 'checkout',requirements: ['_locale' => 'en|fr'], defaults: ['_locale' => 'fr'])]

    public function checkout(CartService $cartService): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        $cartItems = $cartService->getCartItemsDetailed();
        $total = $cartService->getTotal();

        return $this->render('checkout/confirm.html.twig', [
            'cart' => $cartItems,
            'total' => $total,
        ]);
    }

    #[Route('/checkout/confirm', name: 'checkout.confirm')]
    public function confirm(Request $request, CartService $cartService, EntityManagerInterface $em): Response
    {
        if (!$this->getUser()) {
            $this->saveTargetPath($request->getSession(), 'main', $request->getUri());
            return $this->redirectToRoute('app_login');
        }

        $user = $this->getUser();
        $cartItems = $cartService->getCartItemsDetailed();

        if (empty($cartItems)) {
            return $this->redirectToRoute('cart.index');
        }

        $order = new Order();
        $order->setUser($user);
        $order->setCreatedAt(new \DateTimeImmutable());
        $order->setStatus("pending");
        $order->setTaxAmount(0);
        $order->setTotalAmount(0);

        $em->persist($order);

        $totalAmount = 0;

        foreach ($cartItems as $item) {

            $product = $item['product'];

            $orderItem = new OrderItem();
            $orderItem->setOrderEntity($order);
            $orderItem->setProduct($product);
            $orderItem->setQuantity($item['qty']);
            $orderItem->setUnitPrice($product->getPrice());

            $subtotal = $product->getPrice() * $item['qty'];
            $orderItem->setTotalPrice($subtotal);

            $orderItem->setCreatedAt(new \DateTimeImmutable());

            $totalAmount += $subtotal;

            $em->persist($orderItem);
        }

        $order->setTotalAmount($totalAmount);

        $em->flush();

        $cartService->clear();

        return $this->redirectToRoute('checkout.success', [
            '_locale' => $request->getLocale()
        ]);

    }

#[Route('/{_locale}/checkout/success', name: 'checkout.success', requirements: ['_locale' => 'en|fr'])]
    public function success(): Response
    {
        return $this->render('checkout/success.html.twig');
    }

    #[Route('/{_locale}/checkout/pay', name: 'checkout.pay')]
    public function pay(CartService $cartService, PayPalService $paypalService)
    {
        $total = $cartService->getTotal();

        if ($total <= 0) {
            $this->addFlash('error', "Votre panier est vide.");
            return $this->redirectToRoute('cart.index');
        }

        $approvalLink = $paypalService->createOrder($total);

        return $this->redirect($approvalLink);
    }
}
