<?php

namespace App\Entity;

use App\Repository\CoeficientRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CoeficientRepository::class)]
class Coeficient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?float $coeficientSpearman = null;

    #[ORM\Column(nullable: true)]
    private ?float $coeficientCosin = null;

    #[ORM\ManyToOne(inversedBy: 'coeficients')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $userId1 = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $userId2 = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return float|null
     */
    public function getCoeficientSpearman(): ?float
    {
        return $this->coeficientSpearman;
    }

    /**
     * @param float|null $coeficientSpearman
     */
    public function setCoeficientSpearman(?float $coeficientSpearman): void
    {
        $this->coeficientSpearman = $coeficientSpearman;
    }

    /**
     * @return float|null
     */
    public function getCoeficientCosin(): ?float
    {
        return $this->coeficientCosin;
    }

    /**
     * @param float|null $coeficientCosin
     */
    public function setCoeficientCosin(?float $coeficientCosin): void
    {
        $this->coeficientCosin = $coeficientCosin;
    }

    public function getUserId1(): ?User
    {
        return $this->userId1;
    }

    public function setUserId1(?User $userId1): self
    {
        $this->userId1 = $userId1;

        return $this;
    }

    public function getUserId2(): ?User
    {
        return $this->userId2;
    }

    public function setUserId2(?User $userId2): self
    {
        $this->userId2 = $userId2;

        return $this;
    }
}
