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
    public const STATUS_EN_ATTENTE = 'en_attente';
    public const STATUS_VALIDE = 'valide';
    public const STATUS_REFUSE = 'refuse';

    private const ALLOWED_STATUSES = [
        self::STATUS_EN_ATTENTE,
        self::STATUS_VALIDE,
        self::STATUS_REFUSE,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\NotBlank(message: 'Le contenu du message ne peut pas être vide.')]
    #[Assert\Length(
        min: 10,
        minMessage: 'Le message doit contenir au moins {{ limit }} caractères.',
        max: 5000,
        maxMessage: 'Le message ne peut pas dépasser {{ limit }} caractères.'
    )]
    private ?string $contenu = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Type(\DateTimeImmutable::class)]
    private ?\DateTimeImmutable $dateEnvoi = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\NotBlank(message: 'Le statut doit être défini.')]
    #[Assert\Choice(
        choices: self::ALLOWED_STATUSES,
        message: 'Le statut "{{ value }}" n\'est pas valide. Valeurs autorisées : {{ choices }}.'
    )]
    private ?string $status = null;

    #[ORM\ManyToOne(inversedBy: 'messages')]
    #[Assert\NotNull(message: 'L\'auteur du message doit être renseigné.')]
    private ?Utilisateur $auteur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(?string $contenu): static
    {
        $this->contenu = $contenu;
        return $this;
    }

    public function getDateEnvoi(): ?\DateTimeImmutable
    {
        return $this->dateEnvoi;
    }

    public function setDateEnvoi(?\DateTimeImmutable $dateEnvoi): static
    {
        $this->dateEnvoi = $dateEnvoi;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): static
    {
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

    /**
     * Règles métiers supplémentaires :
     * - La date d'envoi ne peut pas être dans le futur
     * - Si le statut est valide, le message doit avoir un contenu non vide (déjà couvert par NotBlank)
     */
    #[Assert\Callback]
    public function validateMessage(ExecutionContextInterface $context, $payload): void
    {
        // Date ne peut pas être dans le futur
        if ($this->dateEnvoi instanceof \DateTimeImmutable) {
            $now = new \DateTimeImmutable();
            if ($this->dateEnvoi > $now) {
                $context->buildViolation('La date d\'envoi ne peut pas être dans le futur.')
                    ->atPath('dateEnvoi')
                    ->addViolation();
            }
        }

        // Statut cohérent (redondant avec Choice mais sécurise)
        if ($this->status !== null && !in_array($this->status, self::ALLOWED_STATUSES, true)) {
            $context->buildViolation('Statut invalide.')
                ->atPath('status')
                ->addViolation();
        }
    }
}