<?php

namespace App\Command;

use App\Entity\Statistic;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class UpdateStatisticsCommand extends Command
{
    protected static $defaultName = 'app:update-statistics';

    private EntityManagerInterface $em;
    private UserRepository $userRepository;
    private OrderRepository $orderRepository;
    private ProductRepository $productRepository;

    public function __construct(EntityManagerInterface $em, UserRepository $userRepository, OrderRepository $orderRepository, ProductRepository $productRepository)
    {
        parent::__construct();
        $this->em = $em;
        $this->userRepository = $userRepository;
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
    }

    protected function configure()
    {
        $this->setDescription('Update statistics in the dashboard');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('Updating statistics...');
        $totalUsers = $this->userRepository->count([]);
        $totalOrders = $this->orderRepository->count([]);
        $totalProducts = $this->productRepository->count([]);

        $totalStock = $this->productRepository->createQueryBuilder('p')
            ->select('SUM(p.stock)')
            ->getQuery()
            ->getSingleScalarResult();


        $ordersPerMonth = $this->orderRepository->getOrdersCountPerMonth();
        $salesPerMonth = $this->orderRepository->getSalesSumPerMonth();

        $topProducts = $this->productRepository->getTopSellingProducts(5);

        $usersPerMonth = $this->userRepository->getUsersCountPerMonth();


        $statistic = $this->em->getRepository(Statistic::class)->findOneBy([], ['updatedAt' => 'DESC']);

        if (!$statistic) {
            $statistic = new Statistic();
        }

        $statistic->setTotalUsers((int) $totalUsers);
        $statistic->setTotalOrders((int) $totalOrders);
        $statistic->setTotalProducts((int) $totalProducts);
        $statistic->setTotalStock((int) $totalStock);

        $statistic->setOrdersPerMonth($ordersPerMonth);
        $statistic->setSalesPerMonth($salesPerMonth);
        $statistic->setTopProducts($topProducts);
        $statistic->setUsersPerMonth($usersPerMonth);

        $statistic->setUpdatedAt(new \DateTimeImmutable());

        $this->em->persist($statistic);
        $this->em->flush();

        $output->writeln('Statistics successfully updated');

        return Command::SUCCESS;
    }
}
