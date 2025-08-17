<?php

namespace App\Controller;

use App\Entity\HistoriqueConnexion;
use App\Entity\Message;
use App\Form\MessageType;
use App\Repository\MessageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class MemberController extends AbstractController
{
    #[Route('/espace-membre', name: 'app_espace_membre')]
    #[IsGranted('ROLE_USER')]
    public function index(
        Request $request,
        EntityManagerInterface $em,
        MessageRepository $messageRepository
    ): Response {
        $user = $this->getUser();

        // 1. Historique de connexion (version optimisée)
        $this->logConnection($user, $em);

        // 2. Gestion des messages
        $form = $this->handleMessageForm($request, $em);
        if ($form instanceof Response) {
            return $form;
        }

        // 3. Récupération des messages (via le repository)
        $messages = $messageRepository->findBy(
            ['auteur' => $user],
            ['dateEnvoi' => 'DESC']
        );

        return $this->render('member/espace_membre.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
            'messages' => $messages,
        ]);
    }

    private function logConnection($user, EntityManagerInterface $em): void
    {
        $history = (new HistoriqueConnexion())
            ->setUtilisateur($user)
            ->setDateConnexion(new \DateTimeImmutable())
            ->setRoleAuMoment($user->getRoles()[0] ?? 'ROLE_USER');
        
        $em->persist($history);
        $em->flush();
    }

    private function handleMessageForm(
        Request $request, 
        EntityManagerInterface $em
    ) {
        $message = new Message();
        $form = $this->createForm(MessageType::class, $message);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $message->setAuteur($this->getUser())  // Modification ici
                   ->setDateEnvoi(new \DateTimeImmutable())
                   ->setStatus(Message::STATUS_EN_ATTENTE);
            
            $em->persist($message);
            $em->flush();

            $this->addFlash('success', 'Votre message a bien été envoyé.');
            return $this->redirectToRoute('app_espace_membre');
        }

        return $form;
    }
}