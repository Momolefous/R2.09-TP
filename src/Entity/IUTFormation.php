<?php

namespace App\Entity;

use App\Repository\IUTFormationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: IUTFormationRepository::class)]
class IUTFormation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, iut>
     */
    #[ORM\ManyToMany(targetEntity: iut::class, inversedBy: 'iUTFormations')]
    private Collection $iut;

    /**
     * @var Collection<int, Formation>
     */
    #[ORM\ManyToMany(targetEntity: Formation::class, inversedBy: 'iUTFormations')]
    private Collection $formation;

    public function __construct()
    {
        $this->iut = new ArrayCollection();
        $this->formation = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, iut>
     */
    public function getIut(): Collection
    {
        return $this->iut;
    }

    public function addIut(iut $iut): static
    {
        if (!$this->iut->contains($iut)) {
            $this->iut->add($iut);
        }

        return $this;
    }

    public function removeIut(iut $iut): static
    {
        $this->iut->removeElement($iut);

        return $this;
    }

    /**
     * @return Collection<int, Formation>
     */
    public function getFormation(): Collection
    {
        return $this->formation;
    }

    public function addFormation(Formation $formation): static
    {
        if (!$this->formation->contains($formation)) {
            $this->formation->add($formation);
        }

        return $this;
    }

    public function removeFormation(Formation $formation): static
    {
        $this->formation->removeElement($formation);

        return $this;
    }
}
