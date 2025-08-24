<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;

class BannedController extends AbstractController
{
    #[Route('/banned', name: 'app_banned')]
    public function banned(SessionInterface $session): Response
    {
        $reason = $session->get('ban_reason', 'No reason provided');
        return $this->render('banned/index.html.twig', [
            'reason' => $reason
        ]);
    }
}
