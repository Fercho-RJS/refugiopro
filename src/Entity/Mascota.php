<?php

namespace App\Entity;

use App\Repository\MascotaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=MascotaRepository::class)
 */
class Mascota
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=127)
     */
    private $codigo;

    /**
     * @ORM\Column(type="datetime_immutable")
     */
    private $fechaAdopcion;

    /**
     * @ORM\Column(type="string", length=127)
     */
    private $nombre;

    /**
     * @ORM\Column(type="datetime")
     */
    private $updatedAt;

    /**
     * @ORM\Column(type="string")
     */
    private $observacion;

    /**
     * @ORM\ManyToOne(targetEntity=Usuario::class, inversedBy="mascotas")
     * @ORM\JoinColumn(nullable=false)
     */
    private $propietario;

    /**
     * @ORM\OneToMany(targetEntity=Tratamiento::class, mappedBy="mascota")
     */
    private $tratamientos;

    public function __construct()
    {
        $this->tratamientos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodigo(): ?string
    {
        return $this->codigo;
    }

    public function setCodigo(string $codigo): self
    {
        $this->codigo = $codigo;

        return $this;
    }

    public function getFechaAdopcion(): ?\DateTimeImmutable
    {
        return $this->fechaAdopcion;
    }

    public function setFechaAdopcion(\DateTimeImmutable $fechaAdopcion): self
    {
        $this->fechaAdopcion = $fechaAdopcion;

        return $this;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombreMascota): self
    {
        $this->nombre = $nombreMascota;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getPropietario(): ?Usuario
    {
        return $this->propietario;
    }

    public function setPropietario(?Usuario $propietario): self
    {
        $this->propietario = $propietario;

        return $this;
    }

    public function getObservacion(): ?Usuario
    {
        return $this->observacion;
    }

    public function setObservacion(?Usuario $observacion): self
    {
        $this->observacion = $observacion;

        return $this;
    }

    /**
     * @return Collection<int, Tratamiento>
     */
    public function getTratamientos(): Collection
    {
        return $this->tratamientos;
    }

    public function addTratamiento(Tratamiento $tratamiento): self
    {
        if (!$this->tratamientos->contains($tratamiento)) {
            $this->tratamientos[] = $tratamiento;
            $tratamiento->setMascota($this);
        }

        return $this;
    }

    public function removeTratamiento(Tratamiento $tratamiento): self
    {
        if ($this->tratamientos->removeElement($tratamiento)) {
            // set the owning side to null (unless already changed)
            if ($tratamiento->getMascota() === $this) {
                $tratamiento->setMascota(null);
            }
        }

        return $this;
    }
}
