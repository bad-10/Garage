<?php

namespace App\Entity;

use App\Repository\CarRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Cocur\Slugify\Slugify;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CarRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['brand', 'model', 'year', 'km'], message: "Cette voiture existe déjà dans le showroom", errorPath: '')]
class Car
{
    public const FUELS = ['Essence', 'Diesel', 'Hybride', 'Électrique', 'GPL'];
    public const TRANSMISSIONS = ['Manuelle', 'Automatique'];
       #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Veuillez remplir la marque")]
    #[Assert\Length(max: 255, maxMessage: "La marque ne doit pas faire plus de 255 caractères")]
    private ?string $brand = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Veuillez remplir le modèle")]
    #[Assert\Length(max: 255, maxMessage: "Le modèle ne doit pas faire plus de 255 caractères")]
    private ?string $model = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Veuillez donner l'url de l'image de couverture")]
    #[Assert\Url(message: "Veuillez donner une url valide")]
    private ?string $coverImage = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez remplir le kilométrage")]
    #[Assert\PositiveOrZero(message: "Le kilométrage ne peut pas être négatif")]
    private ?int $km = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez remplir le prix")]
    #[Assert\Positive(message: "Le prix doit être supérieur à 0")]
    private ?float $price = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez remplir le nombre de propriétaires")]
    #[Assert\PositiveOrZero(message: "Le nombre de propriétaires ne peut pas être négatif")]
    private ?int $owners = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez remplir la cylindrée (en cm³)")]
    #[Assert\Positive(message: "La cylindrée doit être supérieure à 0")]
    private ?int $engineSize = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez remplir la puissance (en ch)")]
    #[Assert\Positive(message: "La puissance doit être supérieure à 0")]
    private ?int $power = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: "Veuillez choisir un carburant")]
    #[Assert\Choice(choices: self::FUELS, message: "Carburant invalide")]
    private ?string $fuel = null;

    #[ORM\Column(name: 'registration_year')]
    #[Assert\NotBlank(message: "Veuillez remplir l'année de mise en circulation")]
    #[Assert\Range(min: 1950, max: 2026, notInRangeMessage: "L'année doit être comprise entre {{ min }} et {{ max }}")]
    private ?int $year = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: "Veuillez choisir une transmission")]
    #[Assert\Choice(choices: self::TRANSMISSIONS, message: "Transmission invalide")]
    private ?string $transmission = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "Veuillez remplir la description")]
    #[Assert\Length(min: 20, minMessage: "La description doit faire au moins 20 caractères")]
    private ?string $description = null;

    #[ORM\Column(name: 'car_options', type: Types::TEXT, nullable: true)]
    private ?string $options = null;
    /**
     * @var Collection<int, Image>
     */
    #[ORM\OneToMany(targetEntity: Image::class, mappedBy: 'car', orphanRemoval: true)]
    #[Assert\Valid()]
    private Collection $images;

    public function __construct()
    {
        $this->images = new ArrayCollection();
    }
    
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function initializeSlug(): void
    {
        if (empty($this->slug)) {
            $slugify = new Slugify();
            $this->slug = $slugify->slugify($this->brand.' '.$this->model.' '.$this->year.' '.$this->km);
        }
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(string $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(string $model): static
    {
        $this->model = $model;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    public function getCoverImage(): ?string
    {
        return $this->coverImage;
    }

    public function setCoverImage(string $coverImage): static
    {
        $this->coverImage = $coverImage;

        return $this;
    }

    public function getKm(): ?int
    {
        return $this->km;
    }

    public function setKm(int $km): static
    {
        $this->km = $km;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getOwners(): ?int
    {
        return $this->owners;
    }

    public function setOwners(int $owners): static
    {
        $this->owners = $owners;

        return $this;
    }

    public function getEngineSize(): ?int
    {
        return $this->engineSize;
    }

    public function setEngineSize(int $engineSize): static
    {
        $this->engineSize = $engineSize;

        return $this;
    }

    public function getPower(): ?int
    {
        return $this->power;
    }

    public function setPower(int $power): static
    {
        $this->power = $power;

        return $this;
    }

    public function getFuel(): ?string
    {
        return $this->fuel;
    }

    public function setFuel(string $fuel): static
    {
        $this->fuel = $fuel;

        return $this;
    }

    public function getYear(): ?int
    {
        return $this->year;
    }

    public function setYear(int $year): static
    {
        $this->year = $year;

        return $this;
    }

    public function getTransmission(): ?string
    {
        return $this->transmission;
    }

    public function setTransmission(string $transmission): static
    {
        $this->transmission = $transmission;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getOptions(): ?string
    {
        return $this->options;
    }

    public function setOptions(?string $options): static
    {
        $this->options = $options;

        return $this;
    }

    /**
     * @return Collection<int, Image>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(Image $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setCar($this);
        }

        return $this;
    }

    public function removeImage(Image $image): static
    {
        if ($this->images->removeElement($image)) {
            if ($image->getCar() === $this) {
                $image->setCar(null);
            }
        }

        return $this;
    }
}
