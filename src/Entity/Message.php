<?php

namespace App\Entity;

use App\Repository\MessageRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: MessageRepository::class)]
class Message
{
    // Définition des statuts sous forme de constante
    public const STATUS_EN_ATTENTE = 'en_attente';
    public const STATUS_VALIDE = 'valide';
    public const STATUS_REFUSE = 'refuse';

    // Liste des statuts disponibles pour la validation
    public const STATUS_CHOICES = [
        'En attente' => self::STATUS_EN_ATTENTE,
        'Validé' => self::STATUS_VALIDE,
        'Refusé' => self::STATUS_REFUSE
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le message ne peut pas être vide')]
    #[Assert\Length(
        min: 10,
        max: 5000,
        minMessage: 'Le message doit faire au moins {{ limit }} caractères',
        maxMessage: 'Le message ne peut dépasser {{ limit }} caractères'
    )]
    private ?string $contenu = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private ?\DateTimeImmutable $dateEnvoi = null;

    #[ORM\Column(length: 20)]
    private ?string $status = self::STATUS_EN_ATTENTE;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $auteur = null;

    public function __construct()
    {
        $this->dateEnvoi = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): static
    {
        $this->contenu = $contenu;
        return $this;
    }

    public function getDateEnvoi(): ?\DateTimeImmutable
    {
        return $this->dateEnvoi;
    }

    public function setDateEnvoi(\DateTimeImmutable $dateEnvoi): static
    {
        $this->dateEnvoi = $dateEnvoi;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getStatusLabel(): string
    {
        return array_flip(self::STATUS_CHOICES)[$this->status] ?? 'Inconnu';
    }

    public function setStatus(string $status): static
    {
        if (!array_key_exists($status, array_flip(self::STATUS_CHOICES))) {
            throw new \InvalidArgumentException(sprintf(
                'Statut invalide "%s". Les statuts valides sont : %s',
                $status,
                implode(', ', self::STATUS_CHOICES)
            ));
        }

        $this->status = $status;
        return $this;
    }

    public function getAuteur(): ?Utilisateur
    {
        return $this->auteur;
    }

    public function setAuteur(?Utilisateur $auteur): static
    {
        $this->auteur = $auteur;
        return $this;
    }

    #[Assert\Callback]
    public function validate(ExecutionContextInterface $context): void
    {
        if ($this->dateEnvoi > new \DateTimeImmutable()) {
            $context->buildViolation('La date ne peut être dans le futur')
                   ->atPath('dateEnvoi')
                   ->addViolation();
        }
    }
}