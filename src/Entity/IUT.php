<?php

namespace App\Entity;

use App\Repository\IUTRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: IUTRepository::class)]
class IUT
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $ville = null;

    #[ORM\Column(length: 255)]
    private ?string $logo = null;

    #[ORM\ManyToOne(inversedBy: 'iUTs')]
    private ?Universite $Universite = null;

    /**
     * @var Collection<int, IUTFormation>
     */
    #[ORM\ManyToMany(targetEntity: IUTFormation::class, mappedBy: 'iut')]
    private Collection $iUTFormations;

    public function __construct()
    {
        $this->iUTFormations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(string $logo): static
    {
        $this->logo = $logo;

        return $this;
    }

    public function getUniversite(): ?Universite
    {
        return $this->Universite;
    }

    public function setUniversite(?Universite $Universite): static
    {
        $this->Universite = $Universite;

        return $this;
    }

    /**
     * @return Collection<int, IUTFormation>
     */
    public function getIUTFormations(): Collection
    {
        return $this->iUTFormations;
    }

    public function addIUTFormation(IUTFormation $iUTFormation): static
    {
        if (!$this->iUTFormations->contains($iUTFormation)) {
            $this->iUTFormations->add($iUTFormation);
            $iUTFormation->addIut($this);
        }

        return $this;
    }

    public function removeIUTFormation(IUTFormation $iUTFormation): static
    {
        if ($this->iUTFormations->removeElement($iUTFormation)) {
            $iUTFormation->removeIut($this);
        }

        return $this;
    }
}
