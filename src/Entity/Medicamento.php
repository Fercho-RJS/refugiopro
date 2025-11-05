<?php

namespace App\Entity;

use App\Repository\MedicamentoRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=MedicamentoRepository::class)
 */
class Medicamento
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
    private $titulo;

    /**
     * @ORM\Column(type="string", length=127, nullable=true)
     */
    private $tituloComercial;

    /**
     * @ORM\Column(type="string", length=127)
     */
    private $fabricante;

    /**
     * @ORM\Column(type="string", length=127)
     */
    private $tipo;

    /**
     * @ORM\Column(type="string", length=127)
     */
    private $concentracion;

    /**
     * @ORM\Column(type="string", length=127)
     */
    private $presentacion;

    /**
     * @ORM\Column(type="string", length=127)
     */
    private $lote;

    /**
     * @ORM\Column(type="datetime")
     */
    private $vencimiento;

    /**
     * @ORM\Column(type="datetime")
     */
    private $ingreso;

    /**
     * @ORM\Column(type="integer")
     */
    private $stock;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $costo;

    /**
     * @ORM\Column(type="string", length=127)
     */
    private $proveedor;

    /**
     * @ORM\Column(type="string", length=127, nullable=true)
     */
    private $observaciones;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitulo(): ?string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): self
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getTituloComercial(): ?string
    {
        return $this->tituloComercial;
    }

    public function setTituloComercial(?string $tituloComercial): self
    {
        $this->tituloComercial = $tituloComercial;

        return $this;
    }

    public function getFabricante(): ?string
    {
        return $this->fabricante;
    }

    public function setFabricante(string $fabricante): self
    {
        $this->fabricante = $fabricante;

        return $this;
    }

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): self
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function getConcentracion(): ?string
    {
        return $this->concentracion;
    }

    public function setConcentracion(string $concentracion): self
    {
        $this->concentracion = $concentracion;

        return $this;
    }

    public function getPresentacion(): ?string
    {
        return $this->presentacion;
    }

    public function setPresentacion(string $presentacion): self
    {
        $this->presentacion = $presentacion;

        return $this;
    }

    public function getLote(): ?string
    {
        return $this->lote;
    }

    public function setLote(string $lote): self
    {
        $this->lote = $lote;

        return $this;
    }

    public function getVencimiento(): ?\DateTimeInterface
    {
        return $this->vencimiento;
    }

    public function setVencimiento(\DateTimeInterface $vencimiento): self
    {
        $this->vencimiento = $vencimiento;

        return $this;
    }

    public function getIngreso(): ?\DateTimeInterface
    {
        return $this->ingreso;
    }

    public function setIngreso(\DateTimeInterface $ingreso): self
    {
        $this->ingreso = $ingreso;

        return $this;
    }

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(int $stock): self
    {
        $this->stock = $stock;

        return $this;
    }

    public function getCosto(): ?float
    {
        return $this->costo;
    }

    public function setCosto(?float $costo): self
    {
        $this->costo = $costo;

        return $this;
    }

    public function getProveedor(): ?string
    {
        return $this->proveedor;
    }

    public function setProveedor(string $proveedor): self
    {
        $this->proveedor = $proveedor;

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
