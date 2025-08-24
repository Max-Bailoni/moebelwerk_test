<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Address;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Form\UserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_user_profile')]
    public function profile(): Response
    {
        /** @var User|null $user */
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('You must be logged in to view this page.');
        }

        return $this->render('shop/user_profile/show.html.twig', [
            'user' => $user,
            'address' => $user->getAddress(),
        ]);
    }

    #[Route('/profile/edit', name: 'app_user_profile_edit')]
    public function edit(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        /** @var User|null $user */
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('You must be logged in to edit your profile.');
        }

        $existingAddress = $user->getAddress();


        if (!$existingAddress) {
            $existingAddress = new Address();
            $user->setAddress($existingAddress);
        }


        $form = $this->createForm(UserType::class, $user, []);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $plainPassword = $form->get('plainPassword')->getData();
            if ($plainPassword) {
                $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
                $user->setPassword($hashedPassword);
            }

            $submittedAddress = $user->getAddress();


            $existingAddress->setStreet($submittedAddress->getStreet());
            $existingAddress->setZipCode($submittedAddress->getZipCode());
            $existingAddress->setCity($submittedAddress->getCity());
            $existingAddress->setCountry($submittedAddress->getCountry());


            $user->setAddress($existingAddress);

            $em->persist($existingAddress);
            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Profile updated successfully.');

            return $this->redirectToRoute('app_user_profile');
        }

        return $this->render('shop/user_profile/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/profile/delete', name: 'app_user_profile_delete', methods: ['POST'])]
    public function delete(EntityManagerInterface $em, Request $request): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('You must be logged in to delete your profile.');
        }

        if ($this->isCsrfTokenValid('delete-profile', $request->request->get('_token'))) {

            $address = $user->getAddress();

            $this->container->get('security.token_storage')->setToken(null);
            $request->getSession()->invalidate();

            if ($address) {
                $em->remove($address);
            }

            $em->remove($user);
            $em->flush();

            $this->addFlash('success', 'Your profile has been deleted.');

            return $this->redirectToRoute('app_user_goodbye');
        }

        $this->addFlash('error', 'Invalid request.');

        return $this->redirectToRoute('app_user_profile');
    }


    #[Route('/goodbye', name: 'app_user_goodbye')]
    public function goodbye(): Response
    {
        return $this->render('shop/user_profile/goodbye.html.twig');
    }
}
