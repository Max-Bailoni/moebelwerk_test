<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        $googleApiKey = $_SERVER['GOOGLE_MAPS_API_KEY'] ?? null;

        return $this->render('shop/contact/contact.html.twig', [
            'google_api_key' => $googleApiKey,
        ]);
    }
}
