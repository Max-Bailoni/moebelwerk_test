<?php

namespace App\Controller;

use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Address;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address as EmailAddress;
use Symfony\Component\Mailer\MailerInterface;

class CartController extends AbstractController
{
    #[Route('/user/cart', name: 'cart_index')]
    public function index(CartService $cartService): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_shop_product_index');
        }
        $summary = $cartService->getCartSummary();

        return $this->render('shop/cart/index.html.twig', [
            'items' => $summary['items'],
            'total' => $summary['total'],
            'shipping' => $summary['shipping'],
            'finalTotal' => $summary['finalTotal'],
        ]);
    }

    #[Route('/cart/add/{id}', name: 'cart_add', methods: ['POST'])]
    public function add(int $id, CartService $cartService, Request $request): JsonResponse
    {
        $quantity = (int) $request->request->get('quantity', 1);
        if ($quantity < 1) {
            $quantity = 1;
        }

        try {
            $cartService->addProductToCartWithQuantity($id, $quantity);

            $totalQuantity = $cartService->getTotalQuantity();

            return new JsonResponse([
                'success' => true,
                'totalQuantity' => $totalQuantity,
            ]);
        } catch (\Exception $e) {
            return new JsonResponse([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    #[Route('/cart/remove/{id}', name: 'cart_remove')]
    public function remove(int $id, CartService $cartService): RedirectResponse
    {
        $cartService->removeProductFromCart($id);
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/cart/increase/{id}', name: 'cart_increase')]
    public function increase(int $id, CartService $cartService): RedirectResponse
    {
        $cartService->increaseQuantity($id);
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/cart/decrease/{id}', name: 'cart_decrease')]
    public function decrease(int $id, CartService $cartService): RedirectResponse
    {
        $cartService->decreaseQuantity($id);
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/checkout/complete', name: 'checkout_complete')]
    public function checkout(
        CartService $cartService,
        MailerInterface $mailer
    ): Response {
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_shop_product_index');
        }

        try {
            $order = $cartService->checkout();

            $user = $this->getUser();

            if (!$user) {
                throw new \RuntimeException('No user is logged in.');
            }

            $emailAddress = $user->getEmail();
            $firstName = $user->getFirstName() ?? 'Customer';

            if (!$emailAddress || !filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('Invalid or missing user email address.');
            }

            $email = (new Email())
                ->from(new EmailAddress('no-reply@moebelwerk.test', 'Möbelwerk'))
                ->to(new EmailAddress($emailAddress, $firstName))
                ->subject('Order Confirmation - Möbelwerk')
                ->html($this->renderView('emails/order_confirmation.html.twig', [
                    'user' => $user,
                    'order' => $order,
                    'logoCid' => 'logo_cid',
                ]));

            $email->embedFromPath(
                __DIR__ . '/../../public/images/logo/logo_black.png',
                'logo_cid'
            );

            $mailer->send($email);
        } catch (\Exception $e) {
            $this->addFlash('danger', 'Checkout failed: ' . $e->getMessage());
            return $this->redirectToRoute('checkout_show');
        }

        // Nota: aquí el carrito ya está vacío, así que no podrás obtener items del cartService

        return $this->render('shop/cart/confirmation.html.twig', [
            'order' => $order,
        ]);
    }

    #[Route('/checkout', name: 'checkout_show')]
    public function showCheckoutPage(
        CartService $cartService,
        Request $request,
        EntityManagerInterface $em
    ): Response {

        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_shop_product_index');
        }

        $summary = $cartService->getCartSummary();

        $user = $this->getUser();
        /** @var \App\Entity\User $user */

        $address = $user ? $user->getAddress() : null;

        if (!$address || !$address->getId()) {
            $address = new Address();
            $address->setUser($user);
            $user->setAddress($address);
        }

        $form = $this->createFormBuilder($address)
            ->add('street', TextType::class, [
                'required' => true,
                'constraints' => [new NotBlank(['message' => 'Street is required.'])],
            ])
            ->add('zipCode', TextType::class, [
                'required' => true,
                'constraints' => [new NotBlank(['message' => 'Zip code is required.'])],
            ])
            ->add('city', TextType::class, [
                'required' => true,
                'constraints' => [new NotBlank(['message' => 'City is required.'])],
            ])
            ->add('country', TextType::class, [
                'required' => true,
                'constraints' => [new NotBlank(['message' => 'Country is required.'])],
            ])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($user);
            $em->persist($address);
            $em->flush();

            $this->addFlash('success', 'Address saved.');
            return $this->redirectToRoute('checkout_show');
        } elseif ($form->isSubmitted()) {
            $this->addFlash('danger', 'Please correct the address form errors.');
        }

        return $this->render('shop/cart/checkout.html.twig', [
            'items' => $summary['items'],
            'total' => $summary['total'],
            'shipping' => $summary['shipping'],
            'finalTotal' => $summary['finalTotal'],

            'address' => $address && $address->getId() ? $address : null,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/cart/update-quantity', name: 'cart_update_quantity', methods: ['POST'])]
    public function updateQuantity(Request $request, CartService $cartService): JsonResponse
    {
        $productId = (int) $request->request->get('productId');
        $quantity = (int) $request->request->get('quantity');

        try {
            $cartService->updateQuantity($productId, $quantity);
            return new JsonResponse(['success' => true]);
        } catch (\Exception $e) {
            return new JsonResponse(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }
}
