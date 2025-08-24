<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\OrderProduct;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Repository\ReviewRepository;
use App\Repository\QuestionRepository;
use App\Entity\Review;
use App\Form\ReviewType;
use App\Entity\Question;
use App\Form\QuestionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
class ShopController extends AbstractController
{
    #[Route('/shop', name: 'app_shop')]
    public function index(): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_shop_product_index');
        }
        return $this->render('shop/home.html.twig');
    }

    #[Route('/shop/products', name: 'app_shop_product_index', methods: ['GET'])]
    public function productIndex(
        Request $request,
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository
    ): Response {

        $categoryId = $request->query->get('category');
        $sort       = $request->query->get('sort');
        $search     = $request->query->get('q');

        $products = $productRepository->findFilteredProducts($categoryId, $search, $sort);
        $categories  = $categoryRepository->findAll();

        return $this->render('shop/product/index.html.twig', [
            'products'         => $products,
            'categories'       => $categories,
            'currentCategory'  => $categoryId,
            'currentSort'      => $sort,
            'currentSearch'    => $search,
        ]);
    }

    #[Route('/shop/product/{id}', name: 'app_shop_product_show', methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function show(
        int $id,
        ProductRepository $productRepository,
        ReviewRepository $reviewRepository,
        QuestionRepository $questionRepository,
        EntityManagerInterface $entityManager,
        Request $request
    ): Response {
        $product = $productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Product not found.');
        }

        $user = $this->getUser();

        // Check if the user purchased the product
        $hasPurchased = (bool) $entityManager->createQueryBuilder()
            ->select('COUNT(o.id)')
            ->from('App\Entity\Order', 'o')
            ->join('o.orderProducts', 'op')
            ->where('o.user = :user')
            ->andWhere('op.product = :product')
            ->setParameter('user', $user)
            ->setParameter('product', $product->getId())
            ->getQuery()
            ->getSingleScalarResult();

        // Check if the user already reviewed the product
        $hasReviewed = (bool) $reviewRepository->findOneBy([
            'product' => $product,
            'user' => $user
        ]);

        $reviews = $reviewRepository->findBy(['product' => $product], ['createdAt' => 'DESC']);
        $questions = $questionRepository->findBy(['product' => $product], ['createdAt' => 'DESC']);

        // Review form
        $review = new Review();
        $reviewForm = $this->createForm(ReviewType::class, $review);
        $reviewForm->handleRequest($request);

        if ($reviewForm->isSubmitted() && $reviewForm->isValid()) {
            $review->setProduct($product);
            $review->setUser($user);
            $entityManager->persist($review);
            $entityManager->flush();

            return $this->redirectToRoute('app_shop_product_show', ['id' => $id]);
        }

        // Question form
        $question = new Question();
        $questionForm = $this->createForm(QuestionType::class, $question);
        $questionForm->handleRequest($request);

        if ($questionForm->isSubmitted() && $questionForm->isValid()) {
            $question->setProduct($product);
            $question->setUser($user);
            $question->setCreatedAt(new \DateTimeImmutable());
            $entityManager->persist($question);
            $entityManager->flush();

            return $this->redirectToRoute('app_shop_product_show', ['id' => $id]);
        }

        return $this->render('shop/product/show.html.twig', [
            'product' => $product,
            'reviews' => $reviews,
            'questions' => $questions,
            'reviewForm' => $reviewForm->createView(),
            'questionForm' => $questionForm->createView(),
            'hasPurchased' => $hasPurchased,
            'hasReviewed' => $hasReviewed,
        ]);
    }


    #[Route('/shop/category', name: 'app_shop_product_category')]
    public function productCategory(ProductRepository $productRepository): Response
    {
        $products = $productRepository->findAll();

        return $this->render('shop/product/category.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/filter/{type}', name: 'app_product_filter', methods: ['GET'])]
    public function filter(ProductRepository $productRepository, $category): Response
    {
        return $this->render('product/filter.html.twig', [
            'products' => $productRepository->findBy(["category" => $category])
        ]);
    }
}
