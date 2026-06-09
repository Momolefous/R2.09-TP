<?php

namespace App\Entity;

use App\Repository\UniversiteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UniversiteRepository::class)]
class Universite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $Logo = null;

    /**
     * @var Collection<int, IUT>
     */
    #[ORM\OneToMany(targetEntity: IUT::class, mappedBy: 'Universite')]
    private Collection $iUTs;

    public function __construct()
    {
        $this->iUTs = new ArrayCollection();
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

    public function getLogo(): ?string
    {
        return $this->Logo;
    }

    public function setLogo(string $Logo): static
    {
        $this->Logo = $Logo;

        return $this;
    }

    /**
     * @return Collection<int, IUT>
     */
    public function getIUTs(): Collection
    {
        return $this->iUTs;
    }

    public function addIUT(IUT $iUT): static
    {
        if (!$this->iUTs->contains($iUT)) {
            $this->iUTs->add($iUT);
            $iUT->setUniversite($this);
        }

        return $this;
    }

    public function removeIUT(IUT $iUT): static
    {
        if ($this->iUTs->removeElement($iUT)) {
            // set the owning side to null (unless already changed)
            if ($iUT->getUniversite() === $this) {
                $iUT->setUniversite(null);
            }
        }

        return $this;
    }
}
