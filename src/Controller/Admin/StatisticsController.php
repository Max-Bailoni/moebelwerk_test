<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Entity\Statistic;
use App\Repository\UserRepository;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted as AttributeIsGranted;

#[AttributeIsGranted('ROLE_ADMIN')]
#[Route('/admin')]
class StatisticsController extends AbstractController
{
    #[Route('/', name: 'admin_statistics')]
    public function index(
        UserRepository $userRepository,
        OrderRepository $orderRepository,
        ProductRepository $productRepository,
        EntityManagerInterface $em
    ): Response {

        $totalUsers = $userRepository->count([]);
        $totalOrders = $orderRepository->count([]);
        $totalProducts = $productRepository->count([]);
        $totalStock = $productRepository->createQueryBuilder('p')
            ->select('SUM(p.stock)')
            ->getQuery()
            ->getSingleScalarResult();

        $ordersPerMonth = $orderRepository->createQueryBuilder('o')
            ->select("DATE_FORMAT(o.createdAt, '%Y-%m') as month, COUNT(o.id) as count")
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->getQuery()
            ->getResult();

        $salesPerMonth = $orderRepository->createQueryBuilder('o')
            ->select("DATE_FORMAT(o.createdAt, '%Y-%m') as month, SUM(o.priceTotal) as total")
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->getQuery()
            ->getResult();

        $topProducts = $orderRepository->createQueryBuilder('o')
            ->join('o.orderProducts', 'op')
            ->join('op.product', 'p')
            ->select('p.name as productName, SUM(op.quantity) as totalSold')
            ->groupBy('p.id')
            ->orderBy('totalSold', 'DESC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();

        $usersPerMonth = $userRepository->createQueryBuilder('u')
            ->select("DATE_FORMAT(u.createdAt, '%Y-%m') as month, COUNT(u.id) as count")
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->getQuery()
            ->getResult();

        $statistic = $em->getRepository(Statistic::class)->findOneBy([]);
        if (!$statistic) {
            $statistic = new Statistic();
        }

        $statistic->setTotalUsers((int)$totalUsers);
        $statistic->setTotalOrders((int)$totalOrders);
        $statistic->setTotalProducts((int)$totalProducts);
        $statistic->setTotalStock((int)$totalStock);

        $statistic->setOrdersPerMonth($ordersPerMonth);
        $statistic->setSalesPerMonth($salesPerMonth);
        $statistic->setTopProducts($topProducts);
        $statistic->setUsersPerMonth($usersPerMonth);

        $statistic->setUpdatedAt(new \DateTimeImmutable());

        $em->persist($statistic);
        $em->flush();

        /** @var User|null $user */
        $user = $this->getUser();


        return $this->render('admin/statistics/index.html.twig', [
            'totalUsers' => $totalUsers,
            'totalOrders' => $totalOrders,
            'totalProducts' => $totalProducts,
            'totalStock' => $totalStock,
            'orderMonths' => array_column($ordersPerMonth, 'month'),
            'orderCounts' => array_column($ordersPerMonth, 'count'),
            'salesMonths' => array_column($salesPerMonth, 'month'),
            'salesTotals' => array_map(fn($v) => (float)$v['total'], $salesPerMonth),
            'topProductNames' => array_column($topProducts, 'productName'),
            'topProductCounts' => array_column($topProducts, 'totalSold'),
            'userMonths' => array_column($usersPerMonth, 'month'),
            'userCounts' => array_column($usersPerMonth, 'count'),
            'user' => $user,
        ]);
    }
}
