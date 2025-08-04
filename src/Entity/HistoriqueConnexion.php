<?php

namespace App\Entity;

use App\Repository\HistoriqueConnexionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: HistoriqueConnexionRepository::class)]
class HistoriqueConnexion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // * Date de connexion (peut être nulle si en cours)
    #[ORM\Column(nullable: true)]
    #[Assert\Type(\DateTimeImmutable::class)]
    private ?\DateTimeImmutable $dateConnexion = null;

    // * Date de déconnexion (peut être nulle si pas encore déco)
    #[ORM\Column(nullable: true)]
    #[Assert\Type(\DateTimeImmutable::class)]
    private ?\DateTimeImmutable $dateDeconnexion = null;

    // * Role de l'utilisateur au moment de la connexion
    #[ORM\Column(length: 50, nullable: true)]
    #[Assert\Length(
        max: 50,
        maxMessage: 'Le rôle ne peut pas dépasser {{ limit }} caractères.'
    )]
    private ?string $roleAuMoment = null;

    // * L'utilisateur concerné - obligatoire pour un historique valide
    #[ORM\ManyToOne(inversedBy: 'historiqueConnexions')]
    #[Assert\NotNull(message: 'L\'utilisateur doit être renseigné dans l\'historique de connexion.')]
    private ?Utilisateur $utilisateur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateConnexion(): ?\DateTimeImmutable
    {
        return $this->dateConnexion;
    }

    public function setDateConnexion(?\DateTimeImmutable $dateConnexion): static
    {
        $this->dateConnexion = $dateConnexion;
        return $this;
    }

    public function getDateDeconnexion(): ?\DateTimeImmutable
    {
        return $this->dateDeconnexion;
    }

    public function setDateDeconnexion(?\DateTimeImmutable $dateDeconnexion): static
    {
        $this->dateDeconnexion = $dateDeconnexion;
        return $this;
    }

    public function getRoleAuMoment(): ?string
    {
        return $this->roleAuMoment;
    }

    public function setRoleAuMoment(?string $roleAuMoment): static
    {
        $this->roleAuMoment = $roleAuMoment;
        return $this;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }

    /**
     * Validation personnalisée : si les deux dates sont fournies, la déconnexion ne peut pas précéder la connexion.
     */
    #[Assert\Callback]
    public function validateDates(ExecutionContextInterface $context, $payload): void
    {
        if ($this->dateConnexion && $this->dateDeconnexion) {
            if ($this->dateDeconnexion < $this->dateConnexion) {
                $context->buildViolation('La date de déconnexion ne peut pas être antérieure à la date de connexion.')
                    ->atPath('dateDeconnexion')
                    ->addViolation();
            }
        }
    }
}