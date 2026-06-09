<?php

namespace App\Entity;

use App\Repository\FormationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FormationRepository::class)]
class Formation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $intitule = null;

    #[ORM\Column(length: 255)]
    private ?string $logo = null;

    /**
     * @var Collection<int, IUTFormation>
     */
    #[ORM\ManyToMany(targetEntity: IUTFormation::class, mappedBy: 'formation')]
    private Collection $iUTFormations;

    public function __construct()
    {
        $this->iUTFormations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getIntitule(): ?string
    {
        return $this->intitule;
    }

    public function setIntitule(string $intitule): static
    {
        $this->intitule = $intitule;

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
            $iUTFormation->addFormation($this);
        }

        return $this;
    }

    public function removeIUTFormation(IUTFormation $iUTFormation): static
    {
        if ($this->iUTFormations->removeElement($iUTFormation)) {
            $iUTFormation->removeFormation($this);
        }

        return $this;
    }
}
