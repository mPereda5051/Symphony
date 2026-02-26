<?php

namespace App\Controller;

use App\Entity\Camiseta;
use App\Form\CamisetaType;
use App\Repository\CamisetaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/camiseta')]
final class CamisetaController extends AbstractController
{
    #[Route(name: 'app_camiseta_index', methods: ['GET'])]
    public function index(Request $request, CamisetaRepository $camisetaRepository): Response
    {
        // get the size
        $talla = $request->query->get('talla');

        if ($talla) {
            $camisetas = $camisetaRepository->findBy(['talla' => $talla]);
        } else {
            $camisetas = $camisetaRepository->findAll();
        }

        return $this->render('camiseta/index.html.twig', [
            'camisetas' => $camisetas,
        ]);
    }


    #[Route('/new', name: 'app_camiseta_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $camisetum = new Camiseta();
        $form = $this->createForm(CamisetaType::class, $camisetum);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($camisetum);
            $entityManager->flush();

            return $this->redirectToRoute('app_camiseta_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('camiseta/new.html.twig', [
            'camisetum' => $camisetum,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_camiseta_show', methods: ['GET'])]
    public function show(Camiseta $camisetum): Response
    {
        return $this->render('camiseta/show.html.twig', [
            'camisetum' => $camisetum,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_camiseta_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Camiseta $camisetum, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CamisetaType::class, $camisetum);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_camiseta_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('camiseta/edit.html.twig', [
            'camisetum' => $camisetum,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_camiseta_delete', methods: ['POST'])]
    public function delete(Request $request, Camiseta $camisetum, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$camisetum->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($camisetum);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_camiseta_index', [], Response::HTTP_SEE_OTHER);
    }
}
