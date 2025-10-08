<?php

namespace App\Entity;

use App\Repository\CatalogueRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CatalogueRepository::class)]
class Catalogue
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column]
    private ?bool $publiée = null;

    #[ORM\ManyToOne(inversedBy: 'catalogues')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Member $Member = null;

    /**
     * @var Collection<int, JeuVideo>
     */
    #[ORM\ManyToMany(targetEntity: JeuVideo::class, inversedBy: 'catalogues')]
    private Collection $JeuVideos;

    public function __construct()
    {
        $this->JeuVideos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function isPubliée(): ?bool
    {
        return $this->publiée;
    }

    public function setPubliée(bool $publiée): static
    {
        $this->publiée = $publiée;

        return $this;
    }

    public function getMember(): ?Member
    {
        return $this->Member;
    }

    public function setMember(?Member $Member): static
    {
        $this->Member = $Member;

        return $this;
    }

    /**
     * @return Collection<int, JeuVideo>
     */
    public function getJeuVideos(): Collection
    {
        return $this->JeuVideos;
    }

    public function addJeuVideo(JeuVideo $jeuVideo): static
    {
        if (!$this->JeuVideos->contains($jeuVideo)) {
            $this->JeuVideos->add($jeuVideo);
        }

        return $this;
    }

    public function removeJeuVideo(JeuVideo $jeuVideo): static
    {
        $this->JeuVideos->removeElement($jeuVideo);

        return $this;
    }
}
