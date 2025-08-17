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

    /**
     * Date/heure de connexion de l'utilisateur
     * Peut être null si la connexion est en cours
     */
    #[ORM\Column(nullable: true)]
    #[Assert\Type(\DateTimeImmutable::class)] // Validation du type de données
    private ?\DateTimeImmutable $dateConnexion = null;

    /**
     * Date/heure de déconnexion de l'utilisateur
     * Peut être null si l'utilisateur est toujours connecté
     */
    #[ORM\Column(nullable: true)]
    #[Assert\Type(\DateTimeImmutable::class)] // Validation du type de données
    private ?\DateTimeImmutable $dateDeconnexion = null;

    /**
     * Rôle de l'utilisateur au moment de la connexion
     * Permet de conserver l'historique des rôles même s'ils changent
     */
    #[ORM\Column(length: 50, nullable: true)]
    #[Assert\Length(
        max: 50,
        maxMessage: 'Le rôle ne peut pas dépasser {{ limit }} caractères.'
    )]
    private ?string $roleAuMoment = null;

    /**
     * Relation ManyToOne vers l'entité Utilisateur
     * Un historique appartient à un seul utilisateur
     * Un utilisateur peut avoir plusieurs historiques de connexion
     * 
     * Paramètres :
     * - inversedBy: correspond à la propriété dans Utilisateur
     * - nullable: false rend la relation obligatoire
     */
    #[ORM\ManyToOne(targetEntity: Utilisateur::class, inversedBy: 'historiqueConnexions')]
    #[ORM\JoinColumn(nullable: false)] // La relation est obligatoire
    #[Assert\NotNull(message: 'L\'utilisateur doit être renseigné dans l\'historique de connexion.')]
    private ?Utilisateur $utilisateur = null;

    // ====================
    // GETTERS ET SETTERS
    // ====================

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

    // ====================
    // METHODES METIERS
    // ====================

    /**
     * Validation personnalisée des dates
     * Vérifie que la date de déconnexion n'est pas antérieure à la date de connexion
     * 
     * @param ExecutionContextInterface $context Contexte de validation
     * @param mixed $payload Données supplémentaires (non utilisées ici)
     */
    #[Assert\Callback]
    public function validateDates(ExecutionContextInterface $context, $payload): void
    {
        // On vérifie seulement si les deux dates sont renseignées
        if ($this->dateConnexion && $this->dateDeconnexion) {
            if ($this->dateDeconnexion < $this->dateConnexion) {
                $context->buildViolation('La date de déconnexion ne peut pas être antérieure à la date de connexion.')
                    ->atPath('dateDeconnexion') // Associe l'erreur au champ dateDeconnexion
                    ->addViolation(); // Ajoute l'erreur au contexte
            }
        }
    }
}