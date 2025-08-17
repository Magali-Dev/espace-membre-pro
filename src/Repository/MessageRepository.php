<?php

namespace App\Repository;

use App\Entity\Message;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Message|null find($id, $lockMode = null, $lockVersion = null)
 * @method Message|null findOneBy(array $criteria, array $orderBy = null)
 * @method Message[]    findAll()
 * @method Message[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Message::class);
    }

    /**
     * Récupère les messages d'un utilisateur triés par date (du plus récent au plus ancien)
     * 
     * @param User $user L'utilisateur dont on veut les messages
     * @return Message[] Tableau des messages triés
     */
    public function findByUserOrderedByDate(User $user): array
    {
        return $this->findBy(
        ['auteur' => $user],
        ['dateEnvoi' => 'DESC']
    );
    }
}