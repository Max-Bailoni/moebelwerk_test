<?php

namespace App\Controller\Admin;

use App\Entity\Flag;
use App\Entity\User;
use App\Form\FlagUserType;
use App\Form\User1Type;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('admin/user')]
#[IsGranted('ROLE_ADMIN')]

final class UserController extends AbstractController
{
    #[Route('/', name: 'app_user_index', methods: ['GET'])]
    public function index(UserRepository $userRepository): Response
    {
        $users = $userRepository->findAll();

        foreach ($users as $user) {
            $roles = $user->getRoles();
            $rolesReadable = array_map(function ($role) {
                return match ($role) {
                    'ROLE_ADMIN' => 'Admin',
                    'ROLE_USER'  => 'User',
                    default      => $role,
                };
            }, $roles);

            // if there is admin as role there only show "admin"
            // This is needed because Symfony automatically gives every user at least ROLE_USER – even if you only have ROLE_ADMIN stored in the database.
            if (in_array('Admin', $rolesReadable, true)) {
                $rolesReadable = ['Admin'];
            }
            // temporariyl for displaying in the twig
            $user->rolesReadable = implode(', ', $rolesReadable);
        }

        return $this->render('admin/user/index.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(User1Type::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/user/edit.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/flag', name: 'app_user_flag', methods: ['GET', 'POST'])]
    public function flagUser(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        $flag = new Flag();
        $flag->setUser($user);
        $flag->setCreatedAt(new \DateTimeImmutable());

        $form = $this->createForm(FlagUserType::class, $flag);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($flag);
            $entityManager->flush();

            $this->addFlash('success', sprintf('User %s has been flagged.', $user->getEmail()));

            return $this->redirectToRoute('app_user_index');
        }

        return $this->render('admin/user/flag.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }
}
