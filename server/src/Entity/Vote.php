<?php

namespace App\Entity;

use App\Repository\VoteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VoteRepository::class)]
class Vote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $numOfStars = null;

    #[ORM\ManyToOne(inversedBy: 'votes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Product $product = null;

    #[ORM\ManyToOne(inversedBy: 'votes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $votingUser = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumOfStars(): ?float
    {
        return $this->numOfStars;
    }

    public function setNumOfStars(float $numOfStars): self
    {
        $this->numOfStars = $numOfStars;

        return $this;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function setProduct(?Product $product): self
    {
        $this->product = $product;

        return $this;
    }

    public function getVotingUser(): ?User
    {
        return $this->votingUser;
    }

    public function setVotingUser(?User $votingUser): self
    {
        $this->votingUser = $votingUser;

        return $this;
    }
}
