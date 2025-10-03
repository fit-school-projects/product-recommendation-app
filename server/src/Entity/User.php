<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(nullable: true)]
    private ?float $averageVote = null;

    #[ORM\OneToMany(mappedBy: 'votingUser', targetEntity: Vote::class, orphanRemoval: true)]
    private Collection $votes;

    #[ORM\OneToMany(mappedBy: 'relevantUser', targetEntity: Relevance::class, orphanRemoval: true)]
    private Collection $relevances;

    #[ORM\OneToMany(mappedBy: 'userId1', targetEntity: Coeficient::class, orphanRemoval: true)]
    private Collection $coeficients;

    #[ORM\Column]
    private ?bool $isAdmin = null;

    public function __construct()
    {
        $this->votes = new ArrayCollection();
        $this->relevances = new ArrayCollection();
        $this->coeficients = new ArrayCollection();
    }

    public function updateAverageVote(): ?float
    {
        $numOfVotes = $this->votes->count();
        if($numOfVotes === 0) {
            $this->setAverageVote(null);
            return null;
        }
        $sumOfVotes = 0;
        /** @var Vote $vote */
        foreach($this->votes as $vote) {
            $sumOfVotes += $vote->getNumOfStars();
        }
        $result = $sumOfVotes / $numOfVotes;
        $this->setAverageVote($result);
        return $result;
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

    public function getAverageVote(): ?float
    {
        return $this->averageVote;
    }

    public function setAverageVote(?float $averageVote): self
    {
        $this->averageVote = $averageVote;

        return $this;
    }

    /**
     * @return Collection<int, Vote>
     */
    public function getVotes(): Collection
    {
        return $this->votes;
    }

    public function getVoteToSpecificProduct(int $id): ?Vote
    {
        /** @var Vote $vote */
        foreach ($this->votes as $vote) {
            if($vote->getProduct()->getId() === $id) {
                return $vote;
            }
        }
        return null;
    }

    public function addVote(Vote $vote): self
    {
        if (!$this->votes->contains($vote)) {
            $this->votes->add($vote);
            $vote->setVotingUser($this);
        }

        return $this;
    }

    public function removeVote(Vote $vote): self
    {
        if ($this->votes->removeElement($vote)) {
            // set the owning side to null (unless already changed)
            if ($vote->getVotingUser() === $this) {
                $vote->setVotingUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Relevance>
     */
    public function getRelevances(): Collection
    {
        return $this->relevances;
    }

    public function addRelevance(Relevance $relevance): self
    {
        if (!$this->relevances->contains($relevance)) {
            $this->relevances->add($relevance);
            $relevance->setRelevantUser($this);
        }

        return $this;
    }

    public function removeRelevance(Relevance $relevance): self
    {
        if ($this->relevances->removeElement($relevance)) {
            // set the owning side to null (unless already changed)
            if ($relevance->getRelevantUser() === $this) {
                $relevance->setRelevantUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Coeficient>
     */
    public function getCoeficients(): Collection
    {
        return $this->coeficients;
    }

    public function getCoeficientWithUser(int $id): ?Coeficient
    {
        /** @var Coeficient $coeficient */
        foreach ($this->coeficients as $coeficient) {
            if($coeficient->getUserId2()->getId() === $id) {
                return $coeficient;
            }
        }
        return null;
    }

    public function addCoeficient(Coeficient $coeficient): self
    {
        if (!$this->coeficients->contains($coeficient)) {
            $this->coeficients->add($coeficient);
            $coeficient->setUserId1($this);
        }

        return $this;
    }

    public function removeCoeficient(Coeficient $coeficient): self
    {
        if ($this->coeficients->removeElement($coeficient)) {
            // set the owning side to null (unless already changed)
            if ($coeficient->getUserId1() === $this) {
                $coeficient->setUserId1(null);
            }
        }

        return $this;
    }

    public function isIsAdmin(): ?bool
    {
        return $this->isAdmin;
    }

    public function setIsAdmin(bool $isAdmin): self
    {
        $this->isAdmin = $isAdmin;

        return $this;
    }
}
