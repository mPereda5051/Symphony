<?php

namespace App\Controller;

use App\Entity\Calzado;
use App\Form\CalzadoType;
use App\Repository\CalzadoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/calzado')]
final class CalzadoController extends AbstractController
{
    #[Route(name: 'app_calzado_index', methods: ['GET'])]
    public function index(CalzadoRepository $calzadoRepository): Response
    {
        return $this->render('calzado/index.html.twig', [
            'calzados' => $calzadoRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_calzado_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $calzado = new Calzado();
        $form = $this->createForm(CalzadoType::class, $calzado);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($calzado);
            $entityManager->flush();

            return $this->redirectToRoute('app_calzado_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('calzado/new.html.twig', [
            'calzado' => $calzado,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_calzado_show', methods: ['GET'])]
    public function show(Calzado $calzado): Response
    {
        return $this->render('calzado/show.html.twig', [
            'calzado' => $calzado,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_calzado_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Calzado $calzado, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CalzadoType::class, $calzado);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_calzado_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('calzado/edit.html.twig', [
            'calzado' => $calzado,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_calzado_delete', methods: ['POST'])]
    public function delete(Request $request, Calzado $calzado, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$calzado->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($calzado);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_calzado_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/delete/talla/{talla}', name: 'app_calzado_delete_talla', methods: ['GET', 'POST'])]
    public function deleteByTalla(
        int $talla,
        CalzadoRepository $calzadoRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $calzados = $calzadoRepository->findBy(['talla' => $talla]);
        $total = count($calzados);

        foreach ($calzados as $item) {
            $entityManager->remove($item);
        }

        $entityManager->flush();

        $this->addFlash('success', "Se han eliminado $total registros de la talla $talla.");

        return $this->redirectToRoute('app_calzado_index');
    }
}
