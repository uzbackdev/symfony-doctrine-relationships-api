<?php

namespace App\Entity\ManyToOneOneToMany;

use App\Entity\ManyToOneOneToMany;
use App\Repository\ManyToOneOneToMany\UserRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $name;


    #[ORM\ManyToOne(targetEntity: ManyToOneOneToMany\Address::class, inversedBy: 'users')]
    #[ORM\JoinColumn(name: "address_id", referencedColumnName: "id", nullable: true)]
    private ?ManyToOneOneToMany\Address $address = null;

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

    public function getAddress(): ?ManyToOneOneToMany\Address
    {
        return $this->address;
    }

    public function setAddress(?ManyToOneOneToMany\Address $address): self
    {
        $this->address = $address;
        return $this;
    }
}
