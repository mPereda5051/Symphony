<?php

namespace App\Controller;

use App\Entity\Pantalon;
use App\Form\PantalonType;
use App\Repository\PantalonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pantalon')]
final class PantalonController extends AbstractController
{
    #[Route(name: 'app_pantalon_index', methods: ['GET'])]
    public function index(PantalonRepository $pantalonRepository): Response
    {
        return $this->render('pantalon/index.html.twig', [
            'pantalons' => $pantalonRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_pantalon_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $pantalon = new Pantalon();
        $form = $this->createForm(PantalonType::class, $pantalon);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($pantalon);
            $entityManager->flush();

            return $this->redirectToRoute('app_pantalon_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('pantalon/new.html.twig', [
            'pantalon' => $pantalon,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_pantalon_show', methods: ['GET'])]
    public function show(Pantalon $pantalon): Response
    {
        return $this->render('pantalon/show.html.twig', [
            'pantalon' => $pantalon,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_pantalon_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Pantalon $pantalon, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PantalonType::class, $pantalon);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_pantalon_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('pantalon/edit.html.twig', [
            'pantalon' => $pantalon,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_pantalon_delete', methods: ['POST'])]
    public function delete(Request $request, Pantalon $pantalon, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$pantalon->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($pantalon);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_pantalon_index', [], Response::HTTP_SEE_OTHER);
    }
}
