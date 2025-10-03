<?php

namespace App\Entity;

use App\Repository\SettingsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SettingsRepository::class)]
class Settings
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $tresholdSpearman = null;

    #[ORM\Column]
    private ?float $tresholdCosin = null;

    #[ORM\Column]
    private ?float $kappa = null;

    #[ORM\Column]
    private ?int $commonProductsAmount = null;

    public function __construct(float $spearman, float $cosin, float $kappa, int $commonProductsAmount)
    {
        $this->tresholdSpearman = $spearman;
        $this->tresholdCosin = $cosin;
        $this->kappa = $kappa;
        $this->commonProductsAmount = $commonProductsAmount;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTresholdSpearman(): ?float
    {
        return $this->tresholdSpearman;
    }

    public function setTresholdSpearman(float $tresholdSpearman): self
    {
        $this->tresholdSpearman = $tresholdSpearman;

        return $this;
    }

    public function getTresholdCosin(): ?float
    {
        return $this->tresholdCosin;
    }

    public function setTresholdCosin(float $tresholdCosin): self
    {
        $this->tresholdCosin = $tresholdCosin;

        return $this;
    }

    public function getKappa(): ?float
    {
        return $this->kappa;
    }

    public function setKappa(float $kappa): self
    {
        $this->kappa = $kappa;

        return $this;
    }

    public function getCommonProductsAmount(): ?int
    {
        return $this->commonProductsAmount;
    }

    public function setCommonProductsAmount(int $commonProductsAmount): self
    {
        $this->commonProductsAmount = $commonProductsAmount;

        return $this;
    }
}
