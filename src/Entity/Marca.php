<?php

namespace App\Entity;

use App\Repository\MarcaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MarcaRepository::class)]
class Marca
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nombre = null;

    /**
     * @var Collection<int, Calzado>
     */
    #[ORM\OneToMany(targetEntity: Calzado::class, mappedBy: 'marca')]
    private Collection $calzados;

    /**
     * @var Collection<int, Pantalon>
     */
    #[ORM\OneToMany(targetEntity: Pantalon::class, mappedBy: 'marca')]
    private Collection $marca;

    /**
     * @var Collection<int, Camiseta>
     */
    #[ORM\OneToMany(targetEntity: Camiseta::class, mappedBy: 'marca')]
    private Collection $camisetas;

    public function __construct()
    {
        $this->calzados = new ArrayCollection();
        $this->marca = new ArrayCollection();
        $this->camisetas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * @return Collection<int, Calzado>
     */
    public function getCalzados(): Collection
    {
        return $this->calzados;
    }

    public function addCalzado(Calzado $calzado): static
    {
        if (!$this->calzados->contains($calzado)) {
            $this->calzados->add($calzado);
            $calzado->setMarca($this);
        }

        return $this;
    }

    public function removeCalzado(Calzado $calzado): static
    {
        if ($this->calzados->removeElement($calzado)) {
            // set the owning side to null (unless already changed)
            if ($calzado->getMarca() === $this) {
                $calzado->setMarca(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Pantalon>
     */
    public function getMarca(): Collection
    {
        return $this->marca;
    }

    public function addMarca(Pantalon $marca): static
    {
        if (!$this->marca->contains($marca)) {
            $this->marca->add($marca);
            $marca->setMarca($this);
        }

        return $this;
    }

    public function removeMarca(Pantalon $marca): static
    {
        if ($this->marca->removeElement($marca)) {
            // set the owning side to null (unless already changed)
            if ($marca->getMarca() === $this) {
                $marca->setMarca(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Camiseta>
     */
    public function getCamisetas(): Collection
    {
        return $this->camisetas;
    }

    public function addCamiseta(Camiseta $camiseta): static
    {
        if (!$this->camisetas->contains($camiseta)) {
            $this->camisetas->add($camiseta);
            $camiseta->setMarca($this);
        }

        return $this;
    }

    public function removeCamiseta(Camiseta $camiseta): static
    {
        if ($this->camisetas->removeElement($camiseta)) {
            // set the owning side to null (unless already changed)
            if ($camiseta->getMarca() === $this) {
                $camiseta->setMarca(null);
            }
        }

        return $this;
    }
}
