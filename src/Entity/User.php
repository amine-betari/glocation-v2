<?php

namespace App\Entity;

use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    private ?int $id = null;
    private string $username = '';
    private string $usernameCanonical = '';
    private string $email = '';
    private string $emailCanonical = '';
    private bool $enabled = true;
    private ?string $salt = null;
    private string $password = '';
    private ?\DateTimeInterface $lastLogin = null;
    private ?string $confirmationToken = null;
    private ?\DateTimeInterface $passwordRequestedAt = null;
    private string $roles = 'a:0:{}';
    private ?string $nom = null;
    private ?string $prenom = null;

    public function getId(): ?int { return $this->id; }
    public function getUsername(): string { return $this->username; }
    public function setUsername(string $username): self { $this->username = $username; $this->usernameCanonical = mb_strtolower($username); return $this; }
    public function getUserIdentifier(): string { return $this->username; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): self { $this->email = $email; $this->emailCanonical = mb_strtolower($email); return $this; }
    public function isEnabled(): bool { return $this->enabled; }
    public function setEnabled(bool $enabled): self { $this->enabled = $enabled; return $this; }
    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): self { $this->password = $password; return $this; }
    public function getSalt(): ?string { return $this->salt; }
    public function getConfirmationToken(): ?string { return $this->confirmationToken; }
    public function setConfirmationToken(?string $confirmationToken): self { $this->confirmationToken = $confirmationToken; return $this; }
    public function getPasswordRequestedAt(): ?\DateTimeInterface { return $this->passwordRequestedAt; }
    public function setPasswordRequestedAt(?\DateTimeInterface $passwordRequestedAt): self { $this->passwordRequestedAt = $passwordRequestedAt; return $this; }
    public function getRoles(): array
    {
        $roles = @unserialize($this->roles, ['allowed_classes' => false]);
        $roles = is_array($roles) ? $roles : [];
        $roles[] = 'ROLE_USER';

        return array_values(array_unique($roles));
    }
    public function setRoles(array $roles): self { $this->roles = serialize(array_values(array_unique($roles))); return $this; }
    public function getNom(): ?string { return $this->nom; }
    public function setNom(?string $nom): self { $this->nom = $nom; return $this; }
    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(?string $prenom): self { $this->prenom = $prenom; return $this; }
    public function eraseCredentials(): void {}
    public function __toString(): string { return $this->username; }
}
