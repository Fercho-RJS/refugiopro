<?php

namespace App\Entity;

use App\Repository\TratamientoRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=TratamientoRepository::class)
 */
class Tratamiento
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\ManyToOne(targetEntity=Mascota::class, inversedBy="tratamientos")
     * @ORM\JoinColumn(nullable=false)
     */
    private $mascota;

    /**
     * @ORM\ManyToOne(targetEntity=Medicamento::class)
     * @ORM\JoinColumn(nullable=false)
     */
    private $medicamento;

    /**
     * @ORM\Column(type="datetime_immutable")
     */
    private $fechaAplicacion;

    /**
     * @ORM\Column(type="string", length=127)
     */
    private $diagnostico;

    /**
     * @ORM\Column(type="string", length=127, nullable=true)
     */
    private $observaciones;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMascota(): ?Mascota
    {
        return $this->mascota;
    }

    public function setMascota(?Mascota $mascota): self
    {
        $this->mascota = $mascota;

        return $this;
    }

    public function getMedicamento(): ?Medicamento
    {
        return $this->medicamento;
    }

    public function setMedicamento(?Medicamento $medicamento): self
    {
        $this->medicamento = $medicamento;

        return $this;
    }

    public function getFechaAplicacion(): ?\DateTimeImmutable
    {
        return $this->fechaAplicacion;
    }

    public function setFechaAplicacion(\DateTimeImmutable $fechaAplicacion): self
    {
        $this->fechaAplicacion = $fechaAplicacion;

        return $this;
    }

    public function getDiagnostico(): ?string
    {
        return $this->diagnostico;
    }

    public function setDiagnostico(?string $diagnostico): self
    {
        $this->diagnostico = $diagnostico;

        return $this;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    public function setObservaciones(?string $observaciones): self
    {
        $this->observaciones = $observaciones;

        return $this;
    }
}
