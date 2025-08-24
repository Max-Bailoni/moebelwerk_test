<?php

namespace App\Twig;

use App\Service\CartService;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class AppExtension extends AbstractExtension implements GlobalsInterface
{
    private CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function getGlobals(): array
    {
        try {
            $quantity = $this->cartService->getTotalQuantity();
        } catch (\Throwable $e) {
            $quantity = 0;
        }

        return [
            'cartQuantity' => $quantity,
        ];
    }
}
