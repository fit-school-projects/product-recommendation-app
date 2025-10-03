<?php

namespace App\Entity;

use App\Repository\RelevanceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RelevanceRepository::class)]
class Relevance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?float $extrapolatedRatingSpearman = null;

    #[ORM\ManyToOne(inversedBy: 'relevances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Product $product = null;

    #[ORM\ManyToOne(inversedBy: 'relevances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $relevantUser = null;

    #[ORM\Column(nullable: true)]
    private ?float $extrapolatedRatingCosin = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getExtrapolatedRatingSpearman(): ?float
    {
        return $this->extrapolatedRatingSpearman;
    }

    public function setExtrapolatedRatingSpearman(float $extrapolatedRatingSpearman): self
    {
        $this->extrapolatedRatingSpearman = $extrapolatedRatingSpearman;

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

    public function getRelevantUser(): ?User
    {
        return $this->relevantUser;
    }

    public function setRelevantUser(?User $relevantUser): self
    {
        $this->relevantUser = $relevantUser;

        return $this;
    }

    public function getExtrapolatedRatingCosin(): ?float
    {
        return $this->extrapolatedRatingCosin;
    }

    public function setExtrapolatedRatingCosin(?float $extrapolatedRatingCosin): self
    {
        $this->extrapolatedRatingCosin = $extrapolatedRatingCosin;

        return $this;
    }
}
