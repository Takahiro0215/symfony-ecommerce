<?php

namespace App\Controller;

use App\Entity\Order;
use Dompdf\Dompdf;
use Dompdf\Options;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class OrderPdfController extends AbstractController
{
    #[Route('/{_locale}/orders/{id}/pdf', name: 'order.pdf', requirements: ['_locale' => 'en|fr'])]
    public function pdf(
        int $id,
        EntityManagerInterface $em
    ): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $order = $em->getRepository(Order::class)->find($id);

        if (!$order) {
            throw $this->createNotFoundException('Order not found');
        }

        if ($order->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $items = $order->getOrderItems();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);

        $html = $this->renderView('order/pdf.html.twig', [
            'order' => $order,
            'items' => $items,
        ]);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return new Response(
            $dompdf->output(),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="order_'.$order->getId().'.pdf"',
            ]
        );
    }
}