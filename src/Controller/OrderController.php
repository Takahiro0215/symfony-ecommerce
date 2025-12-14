<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Dompdf\Dompdf;
use Dompdf\Options;

class OrderController extends AbstractController
{
    #[Route('/{_locale}/orders', name: 'order.history')]
    public function history(OrderRepository $orderRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();

        $orders = $orderRepository->findBy(
            ['user' => $user],
            ['createdAt' => 'DESC']
        );

        return $this->render('order/index.html.twig', [
            'orders' => $orders,
        ]);
    }

#[Route('/{_locale}/orders/{id}', name: 'order.show', requirements: ['_locale' => 'en|fr'])]
    public function show(
        int $id,
        EntityManagerInterface $em
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $order = $em->getRepository(Order::class)->find($id);

        if (!$order) {
            throw $this->createNotFoundException('Order not found');
        }

        if ($order->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $orderItems = $em->getRepository(OrderItem::class)
            ->findBy(['orderEntity' => $order]);

        return $this->render('order/show.html.twig', [
            'order' => $order,
            'items' => $orderItems,
        ]);
    }
}