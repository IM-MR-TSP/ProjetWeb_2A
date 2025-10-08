<?php

namespace App\Entity;

use App\Repository\BibliotequeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BibliotequeRepository::class)]
class Biblioteque
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    /**
     * @var Collection<int, JeuVideo>
     */
    #[ORM\OneToMany(targetEntity: JeuVideo::class, mappedBy: 'biblioteque', orphanRemoval: true)]
    private Collection $jeuxVideo;

    #[ORM\OneToOne(mappedBy: 'Biblioteque', cascade: ['persist', 'remove'])]
    private ?Member $member = null;

    public function __construct()
    {
        $this->jeuxVideo = new ArrayCollection();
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

    /**
     * @return Collection<int, JeuVideo>
     */
    public function getJeuxVideo(): Collection
    {
        return $this->jeuxVideo;
    }

    public function addJeuxVideo(JeuVideo $jeuxVideo): static
    {
        if (!$this->jeuxVideo->contains($jeuxVideo)) {
            $this->jeuxVideo->add($jeuxVideo);
            $jeuxVideo->setBiblioteque($this);
        }

        return $this;
    }

    public function removeJeuxVideo(JeuVideo $jeuxVideo): static
    {
        if ($this->jeuxVideo->removeElement($jeuxVideo)) {
            // set the owning side to null (unless already changed)
            if ($jeuxVideo->getBiblioteque() === $this) {
                $jeuxVideo->setBiblioteque(null);
            }
        }

        return $this;
    }

    public function getMember(): ?Member
    {
        return $this->member;
    }

    public function setMember(Member $member): static
    {
        // set the owning side of the relation if necessary
        if ($member->getBiblioteque() !== $this) {
            $member->setBiblioteque($this);
        }

        $this->member = $member;

        return $this;
    }
}
