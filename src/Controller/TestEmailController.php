<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestEmailController extends AbstractController
{
    #[Route('/test-email/order-confirmation', name: 'test_email_order_confirmation')]
    public function orderConfirmation(): Response
    {
        // example User
        $user = (object) [
            'firstName' => 'Tom',
            'lastName'  => 'Mustermann'
        ];

        // example order
        $order = (object) [
            'id'        => 1234,
            'total'     => 499.95,
            'createdAt' => new \DateTime('2025-08-11')
        ];

        return $this->render('emails/order_confirmation.html.twig', [
            'user'  => $user,
            'order' => $order
        ]);
    }
}
