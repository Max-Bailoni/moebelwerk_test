<?php

namespace App\Controller\Admin;

use App\Entity\Question;
use App\Form\QuestionAnswerType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/questions')]
class QuestionController extends AbstractController
{
    #[Route('/', name: 'admin_questions_list')]
    public function list(EntityManagerInterface $em): Response
    {
        $questions = $em->getRepository(Question::class)->findBy([], ['createdAt' => 'DESC']);

        return $this->render('admin/question/index.html.twig', [
            'questions' => $questions,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_question_edit')]
    public function edit(Question $question, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(QuestionAnswerType::class, $question);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $question->setAnsweredAt(new \DateTimeImmutable());

            $em->flush();

            $this->addFlash('success', 'Answer saved.');

            return $this->redirectToRoute('admin_questions_list');
        }

        return $this->render('admin/question/edit.html.twig', [
            'question' => $question,
            'form' => $form->createView(),
        ]);
    }


    #[Route('/{id}/delete', name: 'admin_question_delete', methods: ['POST'])]
    public function delete(Request $request, Question $question, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete-question-' . $question->getId(), $request->request->get('_token'))) {
            $em->remove($question);
            $em->flush();
            $this->addFlash('success', 'Question deleted successfully.');
        } else {
            $this->addFlash('error', 'Invalid CSRF token.');
        }

        return $this->redirectToRoute('admin_questions_list');
    }
}
