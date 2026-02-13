<?php

namespace App\Entity;

use App\Repository\MembreRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MembreRepository::class)]
class Membre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $telephone = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateNaissance = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateAdhesion = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    #[ORM\Column(length: 255)]
    private ?string $fonction = null;

    #[ORM\Column(length: 255)]
    private ?string $nomPere = null;

    #[ORM\Column(length: 255)]
    private ?string $nomMere = null;

    #[ORM\Column(length: 255)]
    private ?string $lieuNaissance = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateConversion = null;

    #[ORM\Column(length: 255)]
    private ?string $lieuConversion = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateBapteme = null;

    #[ORM\Column(length: 255)]
    private ?string $lieuBapteme = null;

    #[ORM\Column(length: 255)]
    private ?string $nomComplet = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTelephone(): ?int
    {
        return $this->telephone;
    }

    public function setTelephone(int $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getDateNaissance(): ?\DateTime
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(\DateTime $dateNaissance): static
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }

    public function getDateAdhesion(): ?\DateTime
    {
        return $this->dateAdhesion;
    }

    public function setDateAdhesion(\DateTime $dateAdhesion): static
    {
        $this->dateAdhesion = $dateAdhesion;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getFonction(): ?string
    {
        return $this->fonction;
    }

    public function setFonction(string $fonction): static
    {
        $this->fonction = $fonction;

        return $this;
    }

    public function getNomPere(): ?string
    {
        return $this->nomPere;
    }

    public function setNomPere(string $nomPere): static
    {
        $this->nomPere = $nomPere;

        return $this;
    }

    public function getNomMere(): ?string
    {
        return $this->nomMere;
    }

    public function setNomMere(string $nomMere): static
    {
        $this->nomMere = $nomMere;

        return $this;
    }

    public function getLieuNaissance(): ?string
    {
        return $this->lieuNaissance;
    }

    public function setLieuNaissance(string $lieuNaissance): static
    {
        $this->lieuNaissance = $lieuNaissance;

        return $this;
    }

    public function getDateConversion(): ?\DateTime
    {
        return $this->dateConversion;
    }

    public function setDateConversion(\DateTime $dateConversion): static
    {
        $this->dateConversion = $dateConversion;

        return $this;
    }

    public function getLieuConversion(): ?string
    {
        return $this->lieuConversion;
    }

    public function setLieuConversion(string $lieuConversion): static
    {
        $this->lieuConversion = $lieuConversion;

        return $this;
    }

    public function getDateBapteme(): ?\DateTime
    {
        return $this->dateBapteme;
    }

    public function setDateBapteme(\DateTime $dateBapteme): static
    {
        $this->dateBapteme = $dateBapteme;

        return $this;
    }

    public function getLieuBapteme(): ?string
    {
        return $this->lieuBapteme;
    }

    public function setLieuBapteme(string $lieuBapteme): static
    {
        $this->lieuBapteme = $lieuBapteme;

        return $this;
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
}
