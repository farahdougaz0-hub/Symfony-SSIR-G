<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\EditUserType;
use App\Repository\CategorieRepository;
use App\Repository\CompetenceRepository;
use App\Repository\EntrepriseRepository;
use App\Repository\UserRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin', name: 'admin_')]
#[IsGranted('ROLE_ADMIN')]
final class AdminController extends AbstractController
{
    #[Route('', name: 'dashboard')]
    public function dashboard(
        UserRepository $users,
        EntrepriseRepository $entreprises,
        CategorieRepository $categories,
        CompetenceRepository $competences,
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'nbUsers' => $users->count([]),
            'nbEntreprises' => $entreprises->count([]),
            'nbCategories' => $categories->count([]),
            'nbCompetences' => $competences->count([]),
        ]);
    }

    #[Route('/utilisateurs', name: 'users_list', methods: ['GET'])]
    public function usersList(Request $request, UserRepository $users): Response
    {
        $q = trim((string) $request->query->get('q', ''));

        return $this->render('admin/users.html.twig', [
            'users' => $users->search($q),
            'q' => $q,
        ]);
    }

    #[Route('/utilisateurs/modifier/{id}', name: 'edit_user', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editUser(Request $request, User $user, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(EditUserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Utilisateur modifié.');

            return $this->redirectToRoute('admin_users_list');
        }

        return $this->render('admin/editUser.html.twig', [
            'formUser' => $form,
            'user' => $user,
        ]);
    }

    #[Route('/utilisateurs/{id}/bloquer', name: 'toggle_user', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function toggleUser(Request $request, User $user, EntityManagerInterface $em): Response
    {
        if ($user === $this->getUser()) {
            $this->addFlash('danger', 'Vous ne pouvez pas bloquer votre propre compte.');
        } elseif ($this->isCsrfTokenValid('toggle' . $user->getId(), $request->getPayload()->getString('_token'))) {
            $user->setEstActif(!$user->isEstActif());
            $em->flush();
            $this->addFlash('success', $user->isEstActif() ? 'Compte débloqué.' : 'Compte bloqué.');
        } else {
            $this->addFlash('danger', 'Jeton de sécurité invalide : action annulée.');
        }

        return $this->redirectToRoute('admin_users_list');
    }

    #[Route('/utilisateurs/{id}/supprimer', name: 'delete_user', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function deleteUser(Request $request, User $user, EntityManagerInterface $em): Response
    {
        if ($user === $this->getUser()) {
            $this->addFlash('danger', 'Vous ne pouvez pas supprimer votre propre compte.');
        } elseif ($this->isCsrfTokenValid('delete' . $user->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $em->remove($user);
                $em->flush();
                $this->addFlash('success', 'Utilisateur supprimé.');
            } catch (ForeignKeyConstraintViolationException) {
                $this->addFlash('danger', 'Suppression impossible : cet utilisateur a des données liées (candidatures, favoris…). Bloquez son compte à la place.');
            }
        } else {
            $this->addFlash('danger', 'Jeton de sécurité invalide : suppression annulée.');
        }

        return $this->redirectToRoute('admin_users_list');
    }
}