<?php

namespace App\Service;

use App\Entity\Cart;
use App\Entity\CartItem;
use App\Repository\CartRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security as SecurityBundleSecurity;
use App\Entity\Order;
use App\Entity\OrderProduct;

class CartService
{
    private CartRepository $cartRepository;
    private ProductRepository $productRepository;
    private EntityManagerInterface $em;
    private SecurityBundleSecurity $security;

    public function __construct(
        CartRepository $cartRepository,
        ProductRepository $productRepository,
        EntityManagerInterface $em,
        SecurityBundleSecurity $security
    ) {
        $this->cartRepository = $cartRepository;
        $this->productRepository = $productRepository;
        $this->em = $em;
        $this->security = $security;
    }

    public function getUserCart(): Cart
    {
        $user = $this->security->getUser();
        $cart = $this->cartRepository->findOneBy(['user' => $user, 'status' => 'open']);

        if (!$cart) {
            $cart = new Cart();
            $cart->setUser($user);
            $this->em->persist($cart);
            $this->em->flush();
        }

        return $cart;
    }

    public function addProductToCart(int $productId): void
    {
        $cart = $this->getUserCart();
        $product = $this->productRepository->find($productId);

        if (!$product) {
            throw new \Exception('Product not found.');
        }

        foreach ($cart->getCartItems() as $item) {
            if ($item->getProduct()->getId() === $productId) {
                $newQuantity = $item->getQuantity() + 1;
                if ($newQuantity > $product->getStock()) {
                    throw new \Exception('There is not enough stock for this product right now');
                }
                $item->setQuantity($newQuantity);
                $cart->setLastUpdated(new \DateTimeImmutable());
                $this->em->persist($cart);
                $this->em->flush();
                return;
            }
        }

        $cartItem = new CartItem();
        $cartItem->setProduct($product);
        $cartItem->setQuantity(1);

        $cart->addCartItem($cartItem);
        $cart->setLastUpdated(new \DateTimeImmutable());

        $this->em->persist($cart);
        $this->em->flush();
    }

    public function removeProductFromCart(int $productId): void
    {
        $cart = $this->getUserCart();

        foreach ($cart->getCartItems() as $item) {
            if ($item->getProduct()->getId() === $productId) {
                $cart->removeCartItem($item);
                $this->em->remove($item);
                break;
            }
        }

        $cart->setLastUpdated(new \DateTimeImmutable());
        $this->em->persist($cart);
        $this->em->flush();
    }

    public function getCartData(): array
    {
        $cart = $this->getUserCart();
        $total = 0;
        $items = [];

        foreach ($cart->getCartItems() as $item) {
            $total += $item->getQuantity() * $item->getProduct()->getPrice();
            $items[] = $item;
        }

        return [
            'cart' => $cart,
            'items' => $items,
            'total' => $total
        ];
    }

    public function increaseQuantity(int $productId): void
    {
        $cart = $this->getUserCart();

        foreach ($cart->getCartItems() as $item) {
            if ($item->getProduct()->getId() === $productId) {
                $currentQty = $item->getQuantity();
                $stock = $item->getProduct()->getStock();

                if ($currentQty + 1 > $stock) {
                    throw new \Exception("There is not enough stock for this product right now");
                }

                $item->setQuantity($currentQty + 1);
                $cart->setLastUpdated(new \DateTimeImmutable());
                $this->em->persist($cart);
                $this->em->flush();
                return;
            }
        }
    }

    public function decreaseQuantity(int $productId): void
    {
        $cart = $this->getUserCart();

        foreach ($cart->getCartItems() as $item) {
            if ($item->getProduct()->getId() === $productId) {
                $newQty = $item->getQuantity() - 1;

                if ($newQty <= 0) {
                    $cart->removeCartItem($item);
                    $this->em->remove($item);
                } else {
                    $item->setQuantity($newQty);
                }

                $cart->setLastUpdated(new \DateTimeImmutable());
                $this->em->persist($cart);
                $this->em->flush();
                return;
            }
        }
    }

    public function updateQuantity(int $productId, int $newQuantity): void
    {
        if ($newQuantity < 1) {
            throw new \InvalidArgumentException("The quantity must be at least 1");
        }

        $cart = $this->getUserCart();

        foreach ($cart->getCartItems() as $item) {
            if ($item->getProduct()->getId() === $productId) {
                $productStock = $item->getProduct()->getStock();

                if ($newQuantity > $productStock) {
                    throw new \Exception("There is not enough stock for this product right now");
                }

                $item->setQuantity($newQuantity);
                $cart->setLastUpdated(new \DateTimeImmutable());

                $this->em->persist($cart);
                $this->em->flush();

                return;
            }
        }

        throw new \Exception("Product not found.");
    }

    public function checkout(): Order
    {
        $cart = $this->getUserCart();
        $user = $this->security->getUser();

        if ($cart->getCartItems()->isEmpty()) {
            throw new \Exception("Cannot checkout an empty cart.");
        }

        $order = new Order();
        $order->setUser($user);
        $order->setStatus('pending');
        $order->setCreatedAt(new \DateTime());
        $order->setPriceTotal(0);

        $total = 0;

        foreach ($cart->getCartItems() as $cartItem) {
            $product = $cartItem->getProduct();
            $quantity = $cartItem->getQuantity();

            if ($product->getStock() < $quantity) {
                throw new \Exception("There is not enough quantity for this product right now: " . $product->getName());
            }
            $product->setStock($product->getStock() - $quantity);

            $lineTotal = $product->getPrice() * $quantity;

            $orderProduct = new OrderProduct();
            $orderProduct->setOrderId($order);
            $orderProduct->setProduct($product);
            $orderProduct->setQuantity($quantity);
            $orderProduct->setPrice($product->getPrice());
            $orderProduct->setDiscountApplied(false);

            $order->addOrderProduct($orderProduct);
            $total += $lineTotal;

            $this->em->persist($product);
            $this->em->persist($orderProduct);
        }

        $order->setPriceTotal($total);

        $this->em->persist($order);

        // Clear cart
        foreach ($cart->getCartItems() as $item) {
            $this->em->remove($item);
        }
        $cart->getCartItems()->clear();
        $cart->setLastUpdated(new \DateTimeImmutable());

        $this->em->flush();

        return $order;
    }


    public function getTotalQuantity(): int
    {
        $cart = $this->getUserCart();
        $total = 0;

        foreach ($cart->getCartItems() as $item) {
            $total += $item->getQuantity();
        }

        return $total;
    }

    public function addProductToCartWithQuantity(int $productId, int $quantity): void
    {
        if ($quantity < 1) {
            $quantity = 1;
        }

        $cart = $this->getUserCart();
        $product = $this->productRepository->find($productId);

        if (!$product) {
            throw new \Exception('Product not found.');
        }

        foreach ($cart->getCartItems() as $item) {
            if ($item->getProduct()->getId() === $productId) {
                $newQuantity = $item->getQuantity() + $quantity;
                if ($newQuantity > $product->getStock()) {
                    throw new \Exception('There is not enough stock for this product right now');
                }
                $item->setQuantity($newQuantity);
                $cart->setLastUpdated(new \DateTimeImmutable());
                $this->em->persist($cart);
                $this->em->flush();
                return;
            }
        }

        if ($quantity > $product->getStock()) {
            throw new \Exception('There is not enough stock for this product right now');
        }

        $cartItem = new CartItem();
        $cartItem->setProduct($product);
        $cartItem->setQuantity($quantity);

        $cart->addCartItem($cartItem);
        $cart->setLastUpdated(new \DateTimeImmutable());

        $this->em->persist($cart);
        $this->em->flush();
    }



    public function getCartSummary(): array
    {
        $cart = $this->getUserCart();
        $items = $cart->getCartItems();
        $total = 0;


        foreach ($items as $item) {
            $total += $item->getProduct()->getPrice() * $item->getQuantity();
        }

        $shipping = ($total >= 500) ? 0 : 50;
        $finalTotal = $total + $shipping;

        return [
            'items' => $items,
            'total' => $total,
            'shipping' => $shipping,
            'finalTotal' => $finalTotal,
        ];
    }
}
