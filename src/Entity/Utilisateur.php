<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $username = null;

    #[ORM\Column(length: 180)]
    private $roles = [];// Stockage des rôles en JSON (recommandé)

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    /**
     * @var Collection<int, Message>
     */
    #[ORM\OneToMany(targetEntity: Message::class, mappedBy: 'auteur')]
    private Collection $messages;

    /**
     * @var Collection<int, HistoriqueConnexion>
     */
    #[ORM\OneToMany(targetEntity: HistoriqueConnexion::class, mappedBy: 'utilisateur')]
    private Collection $historiqueConnexions;

    public function __construct()
    {
        $this->messages = new ArrayCollection();
        $this->historiqueConnexions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getRoles(): array
    {
       
    // Si les rôles sont stockés en chaîne (ex: "ROLE_USER,ROLE_ADMIN")
    $roles = $this->roles ? explode(',', $this->roles) : [];
    
    // Ajout de ROLE_USER par défaut
    $roles[] = 'ROLE_USER';
    return array_unique($roles); // Évite les doublons
    }

    public function setRoles(string $roles): static
    {
        $this->roles = $roles;

        return $this;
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

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @return Collection<int, Message>
     */
    public function getMessages(): Collection
    {
        return $this->messages;
    }

    public function addMessage(Message $message): static
    {
        if (!$this->messages->contains($message)) {
            $this->messages->add($message);
            $message->setAuteur($this);
        }

        return $this;
    }

    public function removeMessage(Message $message): static
    {
        if ($this->messages->removeElement($message)) {
            // set the owning side to null (unless already changed)
            if ($message->getAuteur() === $this) {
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

    public function addHistoriqueConnexion(HistoriqueConnexion $historiqueConnexion): static
    {
        if (!$this->historiqueConnexions->contains($historiqueConnexion)) {
            $this->historiqueConnexions->add($historiqueConnexion);
            $historiqueConnexion->setUtilisateur($this);
        }

        return $this;
    }

    public function removeHistoriqueConnexion(HistoriqueConnexion $historiqueConnexion): static
    {
        if ($this->historiqueConnexions->removeElement($historiqueConnexion)) {
            // set the owning side to null (unless already changed)
            if ($historiqueConnexion->getUtilisateur() === $this) {
                $historiqueConnexion->setUtilisateur(null);
            }
        }

        return $this;
    }

    public function getUserIdentifier(): string 
        {
            return $this->email ?? "";

        }
        // Ajoutez cette méthode manquante
    public function getSalt(): ?string
    {
        // Pas nécessaire avec les algorithmes modernes comme bcrypt/argon2i
        return null;
    }
     public function eraseCredentials(): void 
     { 
         // Efface les données temporaires sensibles si nécessaire
     }
    }