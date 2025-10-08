<?php

namespace App\Entity;

use App\Repository\JeuVideoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JeuVideoRepository::class)]
class JeuVideo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    private ?string $categorie = null;

    #[ORM\Column(length: 255)]
    private ?string $platforme = null;

    #[ORM\Column]
    private ?int $AnneeSortie = null;

    #[ORM\ManyToOne(inversedBy: 'jeuxVideo')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Biblioteque $biblioteque = null;

    /**
     * @var Collection<int, Catalogue>
     */
    #[ORM\ManyToMany(targetEntity: Catalogue::class, mappedBy: 'JeuVideos')]
    private Collection $catalogues;

    public function __construct()
    {
        $this->catalogues = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(string $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getPlatforme(): ?string
    {
        return $this->platforme;
    }

    public function setPlatforme(string $platforme): static
    {
        $this->platforme = $platforme;

        return $this;
    }

    public function getAnneeSortie(): ?int
    {
        return $this->AnneeSortie;
    }

    public function setAnneeSortie(int $AnneeSortie): static
    {
        $this->AnneeSortie = $AnneeSortie;

        return $this;
    }

    public function getBiblioteque(): ?Biblioteque
    {
        return $this->biblioteque;
    }

    public function setBiblioteque(?Biblioteque $biblioteque): static
    {
        $this->biblioteque = $biblioteque;

        return $this;
    }

    /**
     * @return Collection<int, Catalogue>
     */
    public function getCatalogues(): Collection
    {
        return $this->catalogues;
    }

    public function addCatalogue(Catalogue $catalogue): static
    {
        if (!$this->catalogues->contains($catalogue)) {
            $this->catalogues->add($catalogue);
            $catalogue->addJeuVideo($this);
        }

        return $this;
    }

    public function removeCatalogue(Catalogue $catalogue): static
    {
        if ($this->catalogues->removeElement($catalogue)) {
            $catalogue->removeJeuVideo($this);
        }

        return $this;
    }
}
