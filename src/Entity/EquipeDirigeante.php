<?php
// src/Entity/EquipeDirigeante.php

namespace App\Entity;

use App\Repository\EquipeDirigeanteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EquipeDirigeanteRepository::class)]
class EquipeDirigeante
{
    // Constantes pour les rôles
    public const ROLE_PASTEUR = 'Pasteur';
    public const ROLE_PASTEUR_ADJOINT = 'Pasteur Adjoint';
    public const ROLE_ANCIEN = 'Ancien';
    public const ROLE_DIACRE = 'Diacre';
    public const ROLE_DIACONESSE = 'Diaconesse';
    public const ROLE_RESPONSABLE_JEUNESSE = 'Responsable Jeunesse';
    public const ROLE_RESPONSABLE_ENFANTS = 'Responsable Enfants';
    public const ROLE_RESPONSABLE_FEMMES = 'Responsable des Femmes';
    public const ROLE_RESPONSABLE_HOMMES = 'Responsable des Hommes';
    public const ROLE_RESPONSABLE_MUSIQUE = 'Responsable Musique';
    public const ROLE_RESPONSABLE_ACCUEIL = 'Responsable Accueil';
    public const ROLE_SECRETAIRE = 'Secrétaire';
    public const ROLE_TRESORIER = 'Trésorier';
    public const ROLE_CONSEILLER = 'Conseiller';
    public const ROLE_AUTRE = 'Autre';

    // Catégories de rôles pour le classement
    public const CATEGORIE_PASTORALE = 'pastorale';
    public const CATEGORIE_ANCIENS = 'anciens';
    public const CATEGORIE_DIACRES = 'diacres';
    public const CATEGORIE_DIACONESSES = 'diaconesses';
    public const CATEGORIE_RESPONSABLES = 'responsables';
    public const CATEGORIE_ADMIN = 'administration';
    public const CATEGORIE_AUTRE = 'autre';

    // Mapping des rôles vers leurs catégories
    public const ROLE_CATEGORIES = [
        self::ROLE_PASTEUR => self::CATEGORIE_PASTORALE,
        self::ROLE_PASTEUR_ADJOINT => self::CATEGORIE_PASTORALE,
        self::ROLE_ANCIEN => self::CATEGORIE_ANCIENS,
        self::ROLE_DIACRE => self::CATEGORIE_DIACRES,
        self::ROLE_DIACONESSE => self::CATEGORIE_DIACONESSES,
        self::ROLE_RESPONSABLE_JEUNESSE => self::CATEGORIE_RESPONSABLES,
        self::ROLE_RESPONSABLE_ENFANTS => self::CATEGORIE_RESPONSABLES,
        self::ROLE_RESPONSABLE_FEMMES => self::CATEGORIE_RESPONSABLES,
        self::ROLE_RESPONSABLE_HOMMES => self::CATEGORIE_RESPONSABLES,
        self::ROLE_RESPONSABLE_MUSIQUE => self::CATEGORIE_RESPONSABLES,
        self::ROLE_RESPONSABLE_ACCUEIL => self::CATEGORIE_RESPONSABLES,
        self::ROLE_SECRETAIRE => self::CATEGORIE_ADMIN,
        self::ROLE_TRESORIER => self::CATEGORIE_ADMIN,
        self::ROLE_CONSEILLER => self::CATEGORIE_ANCIENS,
        self::ROLE_AUTRE => self::CATEGORIE_AUTRE,
    ];

    // Couleurs par catégorie
    public const CATEGORY_COLORS = [
        self::CATEGORIE_PASTORALE => 'primary',
        self::CATEGORIE_ANCIENS => 'success',
        self::CATEGORIE_DIACRES => 'info',
        self::CATEGORIE_DIACONESSES => 'warning',
        self::CATEGORIE_RESPONSABLES => 'secondary',
        self::CATEGORIE_ADMIN => 'dark',
        self::CATEGORIE_AUTRE => 'light',
    ];

    // Icônes par catégorie
    public const CATEGORY_ICONS = [
        self::CATEGORIE_PASTORALE => 'fa-solid fa-cross',
        self::CATEGORIE_ANCIENS => 'fa-solid fa-crown',
        self::CATEGORIE_DIACRES => 'fa-solid fa-hand-holding-heart',
        self::CATEGORIE_DIACONESSES => 'fa-solid fa-hand-holding-heart',
        self::CATEGORIE_RESPONSABLES => 'fa-solid fa-users',
        self::CATEGORIE_ADMIN => 'fa-solid fa-building',
        self::CATEGORIE_AUTRE => 'fa-solid fa-user',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $nomComplet = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    private ?string $role = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telephone = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\Column(nullable: true)]
    private ?int $ordre = 0;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    // Getters et Setters...

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomComplet(): ?string
    {
        return $this->nomComplet;
    }

    public function setNomComplet(string $nomComplet): static
    {
        $this->nomComplet = $nomComplet;
        return $this;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): static
    {
        $this->role = $role;
        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): static
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): static
    {
        $this->photo = $photo;
        return $this;
    }

    public function getOrdre(): ?int
    {
        return $this->ordre;
    }

    public function setOrdre(?int $ordre): static
    {
        $this->ordre = $ordre;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    // Méthodes utilitaires
    public function getCategory(): string
    {
        return self::ROLE_CATEGORIES[$this->role] ?? self::CATEGORIE_AUTRE;
    }

    public function getCategoryColor(): string
    {
        return self::CATEGORY_COLORS[$this->getCategory()] ?? 'secondary';
    }

    public function getCategoryIcon(): string
    {
        return self::CATEGORY_ICONS[$this->getCategory()] ?? 'fa-solid fa-user';
    }

    public static function getAvailableRoles(): array
    {
        return [
            self::ROLE_PASTEUR,
            self::ROLE_PASTEUR_ADJOINT,
            self::ROLE_ANCIEN,
            self::ROLE_DIACRE,
            self::ROLE_DIACONESSE,
            self::ROLE_RESPONSABLE_JEUNESSE,
            self::ROLE_RESPONSABLE_ENFANTS,
            self::ROLE_RESPONSABLE_FEMMES,
            self::ROLE_RESPONSABLE_HOMMES,
            self::ROLE_RESPONSABLE_MUSIQUE,
            self::ROLE_RESPONSABLE_ACCUEIL,
            self::ROLE_SECRETAIRE,
            self::ROLE_TRESORIER,
            self::ROLE_CONSEILLER,
            self::ROLE_AUTRE,
        ];
    }

    public static function getRolesByCategory(): array
    {
        $rolesByCategory = [];
        foreach (self::ROLE_CATEGORIES as $role => $category) {
            $rolesByCategory[$category][] = $role;
        }
        return $rolesByCategory;
    }

    public static function getCategoryLabel(string $category): string
    {
        return match($category) {
            self::CATEGORIE_PASTORALE => 'Équipe Pastorale',
            self::CATEGORIE_ANCIENS => 'Conseil des Anciens',
            self::CATEGORIE_DIACRES => 'Diacres',
            self::CATEGORIE_DIACONESSES => 'Diaconesses',
            self::CATEGORIE_RESPONSABLES => 'Responsables de Départements',
            self::CATEGORIE_ADMIN => 'Administration',
            self::CATEGORIE_AUTRE => 'Autres Rôles',
            default => 'Non catégorisé',
        };
    }
 }
