<?php

namespace App\Entity;

use App\Repository\CamisetaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CamisetaRepository::class)]
class Camiseta
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $talla = null;

    #[ORM\Column]
    private ?float $precio = null;

    #[ORM\ManyToOne(inversedBy: 'camisetas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Marca $marca = null;

    #[ORM\Column(length: 50)]
    private ?string $color = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTalla(): ?int
    {
        return $this->talla;
    }

    public function setTalla(int $talla): static
    {
        $this->talla = $talla;

        return $this;
    }

    public function getPrecio(): ?float
    {
        return $this->precio;
    }

    public function setPrecio(float $precio): static
    {
        $this->precio = $precio;

        return $this;
    }

    public function getMarca(): ?Marca
    {
        return $this->marca;
    }

    public function setMarca(?Marca $marca): static
    {
        $this->marca = $marca;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(string $color): static
    {
        $this->color = $color;

        return $this;
    }
}
