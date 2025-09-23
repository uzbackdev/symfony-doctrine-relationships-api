<?php

namespace App\Entity\OneToOneUnidirectional;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: 'App\Repository\ProductRepository')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    /** One Product has One Shipment */
    #[ORM\OneToOne(targetEntity: Shipment::class)]
    #[ORM\JoinColumn(name: 'shipment_id', referencedColumnName: 'id')]
    private ?Shipment $shipment = null;

    // Getter va Setterlar
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getShipment(): ?Shipment
    {
        return $this->shipment;
    }

    public function setShipment(?Shipment $shipment): self
    {
        $this->shipment = $shipment;
        return $this;
    }
}
