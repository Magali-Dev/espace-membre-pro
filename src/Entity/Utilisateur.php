<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[UniqueEntity(
    fields: ['email'],
    message: 'Cette adresse email est déjà utilisée.',
    errorPath: 'email',
    
)]
/**
 * Entité Utilisateur représentant un utilisateur du système
 * Implémente les interfaces requises par le système d'authentification Symfony
 */
#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    /**
     * Identifiant unique de l'utilisateur
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Adresse email de l'utilisateur (unique)
     * Utilisée comme identifiant de connexion
     */
    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank(groups: ['registration'])]
    #[Assert\Email(groups: ['registration'])]
    private ?string $email = null;

    /**
     * Nom d'utilisateur (unique)
     */
    #[ORM\Column(length: 180,)]
    private ?string $username = null;

    /**
     * Rôles de l'utilisateur (stockés sous forme de tableau)
     * Par défaut, chaque utilisateur a ROLE_USER
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * Mot de passe hashé de l'utilisateur
     */
    #[ORM\Column(type: 'string', length: 255)]
    private string $password;

    /**
     * Collection des messages écrits par cet utilisateur
     * Relation OneToMany (un utilisateur peut avoir plusieurs messages)
     */
    #[ORM\OneToMany(
        targetEntity: Message::class, 
        mappedBy: 'auteur',  // Correspond à la propriété dans l'entité Message
        cascade: ['persist'] // Optionnel : cascade les opérations de persistance
    )]
    private Collection $messages;

    /**
     * Historique des connexions de l'utilisateur
     * Relation OneToMany (un utilisateur peut avoir plusieurs entrées d'historique)
     */
    #[ORM\OneToMany(
        targetEntity: HistoriqueConnexion::class, 
        mappedBy: 'utilisateur', // Correspond à la propriété dans HistoriqueConnexion
        orphanRemoval: true      // Supprime les historiques orphelins
    )]
    private Collection $historiqueConnexions;

    public function __construct()
    {
        // Initialisation des collections
        $this->messages = new ArrayCollection();
        $this->historiqueConnexions = new ArrayCollection();
    }

    // ======================================
    // METHODES D'ACCES (GETTERS/SETTERS)
    // ======================================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    /**
     * Méthode requise par UserInterface
     * Retourne l'identifiant utilisé pour l'authentification (email ici)
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * Méthode alternative pour getUsername()
     * Conservée pour compatibilité
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;
        return $this;
    }

    /**
     * Retourne les rôles de l'utilisateur
     * Garantit que ROLE_USER est toujours présent
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER'; // Rôle par défaut
        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    /**
     * Efface les données sensibles temporaires
     * Requise par UserInterface
     */
    public function eraseCredentials(): void
    {
        // Si vous stockez des données temporaires sensibles, effacez-les ici
        // Ex: $this->plainPassword = null;
    }

    /**
     * Retourne le mot de passe hashé
     * Requise par PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;
        return $this;
    }

    // ======================================
    // METHODES POUR LES RELATIONS
    // ======================================

    /**
     * @return Collection<int, Message>
     */
    public function getMessages(): Collection
    {
        return $this->messages;
    }

    /**
     * Ajoute un message à l'utilisateur
     * Gère la relation bidirectionnelle
     */
   // src/Entity/Utilisateur.php

public function addMessage(Message $message): string
{
    if (!$this->messages->contains($message)) {
        $this->messages->add($message);
        $message->setAuteur($this); // Correction: passez $this au lieu de $utilisateur
    }
    return $this;
}

public function removeMessage(Message $message): static  // Correction: retourne static
{
    if ($this->messages->removeElement($message)) {
        if ($message->getAuteur() === $this) {  // Correction: pas de paramètre
            $message->setAuteur(null);
        }
    }
    return $this;
}

    /**
     * @return Collection<int, HistoriqueConnexion>
     */
    public function getHistoriqueConnexions(): Collection
    {
        return $this->historiqueConnexions;
    }

    /**
     * Ajoute une entrée d'historique de connexion
     * Gère la relation bidirectionnelle
     */
    public function addHistoriqueConnexion(HistoriqueConnexion $historiqueConnexion): static
    {
        if (!$this->historiqueConnexions->contains($historiqueConnexion)) {
            $this->historiqueConnexions->add($historiqueConnexion);
            $historiqueConnexion->setUtilisateur($this);
        }
        return $this;
    }

    /**
     * Supprime une entrée d'historique de connexion
     * Gère la relation bidirectionnelle
     */
    public function removeHistoriqueConnexion(HistoriqueConnexion $historiqueConnexion): static
    {
        if ($this->historiqueConnexions->removeElement($historiqueConnexion)) {
            // Nettoie la relation si nécessaire
            if ($historiqueConnexion->getUtilisateur() === $this) {
                $historiqueConnexion->setUtilisateur(null);
            }
        }
        return $this;
    }
}