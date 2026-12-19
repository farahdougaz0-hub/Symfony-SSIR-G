<?php

namespace App\Controller;

use App\Entity\Entreprise;
use App\Form\EntrepriseType;
use App\Repository\EntrepriseRepository;
use App\Service\FileUploader;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/entreprise')]
#[IsGranted('ROLE_ADMIN')]
final class EntrepriseController extends AbstractController
{
    #[Route(name: 'app_entreprise_index', methods: ['GET'])]
    public function index(EntrepriseRepository $entrepriseRepository): Response
    {
        return $this->render('entreprise/index.html.twig', [
            'entreprises' => $entrepriseRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_entreprise_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        #[Autowire(service: 'app.logo_uploader')] FileUploader $logoUploader,
    ): Response {
        $entreprise = new Entreprise();
        $form = $this->createForm(EntrepriseType::class, $entreprise);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $logoFile = $form->get('logoFile')->getData();
            if ($logoFile) {
                $entreprise->setLogo($logoUploader->upload($logoFile));
            }
            $em->persist($entreprise);
            $em->flush();
            $this->addFlash('success', 'Entreprise créée avec succès.');

            return $this->redirectToRoute('app_entreprise_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('entreprise/new.html.twig', [
            'entreprise' => $entreprise,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_entreprise_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Entreprise $entreprise): Response
    {
        return $this->render('entreprise/show.html.twig', ['entreprise' => $entreprise]);
    }

    #[Route('/{id}/edit', name: 'app_entreprise_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Entreprise $entreprise,
        EntityManagerInterface $em,
        #[Autowire(service: 'app.logo_uploader')] FileUploader $logoUploader,
    ): Response {
        $form = $this->createForm(EntrepriseType::class, $entreprise);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $logoFile = $form->get('logoFile')->getData();
            if ($logoFile) {
                $logoUploader->remove($entreprise->getLogo());
                $entreprise->setLogo($logoUploader->upload($logoFile));
            }
            $em->flush();
            $this->addFlash('success', 'Entreprise modifiée avec succès.');

            return $this->redirectToRoute('app_entreprise_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('entreprise/edit.html.twig', [
            'entreprise' => $entreprise,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_entreprise_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(
        Request $request,
        Entreprise $entreprise,
        EntityManagerInterface $em,
        #[Autowire(service: 'app.logo_uploader')] FileUploader $logoUploader,
    ): Response {
        if ($this->isCsrfTokenValid('delete' . $entreprise->getId(), $request->getPayload()->getString('_token'))) {
            $logo = $entreprise->getLogo();

            try {
                $em->remove($entreprise);
                $em->flush();
                $logoUploader->remove($logo); // le fichier n'est supprimé qu'après la suppression en base
                $this->addFlash('success', 'Entreprise supprimée.');
            } catch (ForeignKeyConstraintViolationException) {
                $this->addFlash('danger', 'Suppression impossible : cette entreprise est liée à des offres.');
            }
        } else {
            $this->addFlash('danger', 'Jeton de sécurité invalide : suppression annulée.');
        }

        return $this->redirectToRoute('app_entreprise_index', [], Response::HTTP_SEE_OTHER);
    }
}
