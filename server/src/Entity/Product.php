<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\OneToMany(mappedBy: 'product', targetEntity: Vote::class, orphanRemoval: true)]
    private Collection $votes;

    #[ORM\OneToMany(mappedBy: 'product', targetEntity: Relevance::class, orphanRemoval: true)]
    private Collection $relevances;

    public function __construct()
    {
        $this->votes = new ArrayCollection();
        $this->relevances = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, Vote>
     */
    public function getVotes(): Collection
    {
        return $this->votes;
    }

    public function addVote(Vote $vote): self
    {
        if (!$this->votes->contains($vote)) {
            $this->votes->add($vote);
            $vote->setProduct($this);
        }

        return $this;
    }

    public function removeVote(Vote $vote): self
    {
        if ($this->votes->removeElement($vote)) {
            // set the owning side to null (unless already changed)
            if ($vote->getProduct() === $this) {
                $vote->setProduct(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Relevance>
     */
    public function getRelevance(): Collection
    {
        return $this->relevances;
    }

    public function addRelevance(Relevance $relevance): self
    {
        if (!$this->relevances->contains($relevance)) {
            $this->relevances->add($relevance);
            $relevance->setProduct($this);
        }

        return $this;
    }

    public function removeRelevance(Relevance $relevance): self
    {
        if ($this->relevances->removeElement($relevance)) {
            // set the owning side to null (unless already changed)
            if ($relevance->getProduct() === $this) {
                $relevance->setProduct(null);
            }
        }

        return $this;
    }
}
