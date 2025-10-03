<?php

namespace App\Service;

use App\Entity\Coeficient;
use App\Entity\ProductComparison;
use App\Entity\Settings;
use App\Entity\User;
use App\Entity\Vote;
use App\Repository\SettingsRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;

class CollaborativeFilteringService
{
    /** @var User[] users */
    private array $users;

    /** @var ProductComparison[] productComparisons */
    private array $productComparisons;
    private Settings $settings;

    public function __construct(
        private UserRepository $userRepository,
        private EntityManagerInterface $em,
        SettingsRepository $settingsRepository,
    )
    {
        $this->users = $this->userRepository->findAll();
        $this->productComparisons = [];

        $settingsArr = $settingsRepository->findAll();
        $this->settings = $settingsArr[0];
    }

    private function clearUserSimilaritiesSpearman(): void
    {
        $this->users = $this->userRepository->findAll();
        $usersLength = sizeof($this->users);
        for($i = 0; $i < $usersLength; ++$i) {
            $user = $this->users[$i];
            foreach ($user->getCoeficients() as $coeficient) {
                $coeficient->setCoeficientSpearman(null);
            }
        }
    }

    private function clearUserSimilaritiesCosin(): void
    {
        $this->users = $this->userRepository->findAll();
        $usersLength = sizeof($this->users);
        for($i = 0; $i < $usersLength; ++$i) {
            $user = $this->users[$i];
            foreach ($user->getCoeficients() as $coeficient) {
                $coeficient->setCoeficientCosin(null);
            }
        }
    }

    private function updateUserSimilaritySpearman(User $firstUser, User $secondUser): void
    {
        /** @var Vote[] $firstUserVotes */
        $firstUserVotes = $firstUser->getVotes();
        /** @var Vote[] $secondUserVotes */
        $secondUserVotes = $secondUser->getVotes();

        for($i = 0; $i < sizeof($firstUserVotes); ++$i) {
            for($k = 0; $k < sizeof($secondUserVotes); ++$k) {
                if($firstUserVotes[$i]->getProduct()->getId() === $secondUserVotes[$k]->getProduct()->getId()) {
                    $this->productComparisons[] = new ProductComparison($firstUserVotes[$i]->getProduct()->getId(), $firstUser, $secondUser, $firstUserVotes[$i]->getNumOfStars(), $secondUserVotes[$k]->getNumOfStars());
                }
            }
        }

        if(sizeof($this->productComparisons) < $this->settings->getCommonProductsAmount()) {
            return; // there are no common products or too few to compare
        }

        $this->sortAndAssignRanks();

        $sum = 0;
        $numOfComparisons = sizeof($this->productComparisons);
        foreach ($this->productComparisons as $productComparison) {
            $productComparison->diff = $productComparison->rankX - $productComparison->rankY;
            $sum += ($productComparison->diff * $productComparison->diff);
        }

        $upper = 6 * $sum;
        $lower = $numOfComparisons * (($numOfComparisons * $numOfComparisons) - 1);
        $rho = 1 - ($upper / $lower);

        $coeficientUser1 = $firstUser->getCoeficientWithUser($secondUser->getId());
        $coeficientUser2 = $secondUser->getCoeficientWithUser($firstUser->getId());

        $coeficientUser1->setCoeficientSpearman($rho);
        $coeficientUser2->setCoeficientSpearman($rho);

        $this->em->persist($coeficientUser1);
        $this->em->persist($coeficientUser2);
        $this->em->flush();
    }

    private function rescaleSpearman($coef): float
    {
        return ($coef + 1) / 2;
    }

    private function rescaleCosin($coef): float
    {
        return ($coef * 2) - 1;
    }

    private function sortAndAssignRanks(): void
    {
        usort($this->productComparisons, function ($a, $b) {
            if($a->user1Stars > $b->user1Stars) {
                return true;
            }
            // sort by productId, so when the number of stars is the same, the same order is always preserved
            if($a->user1Stars === $b->user1Stars) {
                return $a->productId > $b->productId;
            }
            return false;
        });
        foreach ($this->productComparisons as $key => $productComparison) {
            $productComparison->rankX = $key + 1;
        }
        usort($this->productComparisons, function ($a, $b) {
            if($a->user2Stars > $b->user2Stars) {
                return true;
            }
            // sort by productId, so when the number of stars is the same, the same order is always preserved
            if($a->user2Stars === $b->user2Stars) {
                return $a->productId > $b->productId;
            }
            return false;
        });
        foreach ($this->productComparisons as $key => $productComparison) {
            $productComparison->rankY = $key + 1;
        }
    }

    public function updateUserSimilaritiesSpearman(): void
    {
        $this->clearUserSimilaritiesSpearman();
        // update set of users
        $this->users = $this->userRepository->findAll();
        // pro kazde 2 uzivatele chci vypocitat similarity
        $usersLength = sizeof($this->users);
        for($i = 0; $i < $usersLength; ++$i) {
            $firstUser = $this->users[$i];
            for($k = $i + 1; $k < $usersLength; ++$k) {
                if($i === $k)
                    continue;
                $secondUser = $this->users[$k];
                $this->productComparisons = [];
                $this->updateUserSimilaritySpearman($firstUser, $secondUser);
            }
        }
    }

    public function updateExtrapolatedRatings(int $method): void
    {
        $this->users = $this->userRepository->findAll();
        $usersLength = sizeof($this->users);

        // clear ratings before calculating again
        if($method === 1) {
            foreach($this->users as $user) {
                foreach ($user->getRelevances() as $relevance) {
                    $relevance->setExtrapolatedRatingSpearman(0);
                }
            }
        }
        else {
            foreach($this->users as $user) {
                foreach ($user->getRelevances() as $relevance) {
                    $relevance->setExtrapolatedRatingCosin(0);
                }
            }
        }

        for($i = 0; $i < $usersLength; ++$i) {
            $curUser = $this->users[$i];
            /** @var Coeficient[] $curUserTopSimilarUserCoeficients */
            $curUserTopSimilarUserCoeficients = array_filter($curUser->getCoeficients()->toArray(), function ($coef) use ($method) {
                if($method === 1) {
                    return $coef->getCoeficientSpearman() > $this->settings->getTresholdSpearman();
                } else {
                    return $coef->getCoeficientCosin() > $this->settings->getTresholdCosin();
                }
            });

            // User does not have any good similar users -> won't recommend anything
            if(sizeof($curUserTopSimilarUserCoeficients) === 0) {
                continue;
            }

            $relevances = $curUser->getRelevances();
            foreach($relevances as $relevance) {
                $sum = 0;
                foreach($curUserTopSimilarUserCoeficients as $curUserTopSimilarUserCoeficient) {
                    $simUser = $curUserTopSimilarUserCoeficient->getUserId2();
                    $simUserAverageVote = $simUser->getAverageVote();
                    $simUserCurVote = $simUser->getVoteToSpecificProduct($relevance->getProduct()->getId());
                    if($simUserCurVote === null) {
                        // if simUser did not vote for this product, skip him, it is not relevant
                        continue;
                    }
                    if($method === 1) {
                        $sum += $curUserTopSimilarUserCoeficient->getCoeficientSpearman() * ($simUserCurVote->getNumOfStars() - $simUserAverageVote);
                    } else {
                        $sum += $curUserTopSimilarUserCoeficient->getCoeficientCosin() * ($simUserCurVote->getNumOfStars() - $simUserAverageVote);
                    }
                }

                // --- Switch to (1 - Kappa)
                //$er = $curUser->getAverageVote() + ($this->settings->getKappa() * $sum);
                $er = (1 - $this->settings->getKappa()) * $curUser->getAverageVote() + ($this->settings->getKappa() * $sum);
                // -------------------------

                if($method === 1) {
                    $relevance->setExtrapolatedRatingSpearman($er);
                } else {
                    $relevance->setExtrapolatedRatingCosin($er);
                }
            }

            $this->em->flush();
        }
    }

    public function updateUserSimilaritiesCosin(): void
    {
        $this->clearUserSimilaritiesCosin();
        // update set of users
        $this->users = $this->userRepository->findAll();
        // calculate similarity for each pair of users
        $usersLength = sizeof($this->users);
        for($i = 0; $i < $usersLength; ++$i) {
            $firstUser = $this->users[$i];
            for($k = $i + 1; $k < $usersLength; ++$k) {
                if($i === $k)
                    continue;
                $secondUser = $this->users[$k];
                $this->updateUserSimilarityCosin($firstUser, $secondUser);
            }
        }
    }

    private function updateUserSimilarityCosin(User $firstUser, User $secondUser): void
    {
        $vector1 = $firstUser->getVotes()->toArray();
        $vector2 = $secondUser->getVotes()->toArray();

        if(sizeof($vector1) === 0 || sizeof($vector2) === 0) {
            // at least one of them didn't vote, so it doesn't make sense to calculate anything
            return;
        }

        // these are inverted lists, because there are only the actual votes
        usort($vector1, function ($a, $b) {
            return $a->getProduct()->getId() > $b->getProduct()->getId();
        });
        usort($vector2, function ($a, $b) {
            return $a->getProduct()->getId() > $b->getProduct()->getId();
        });

        $upper = 0;
        $pos1 = 0;
        $pos2 = 0;

        $commonProductsCounter = 0;

        $shallContinue = true;

        while($shallContinue) {
            if($vector1[$pos1]->getProduct()->getId() < $vector2[$pos2]->getProduct()->getId()) {
                // loop till id1 < id2
                while($vector1[$pos1]->getProduct()->getId() < $vector2[$pos2]->getProduct()->getId()) {
                    if($pos1 + 1 < sizeof($vector1)) {
                        $pos1++;
                    } else {
                        $shallContinue = false;
                        break;
                    }
                }
            } else {
                // loop till id2 < id1
                while($vector2[$pos2]->getProduct()->getId() < $vector1[$pos1]->getProduct()->getId()) {
                    if($pos2 + 1 < sizeof($vector2)) {
                        $pos2++;
                    } else {
                        $shallContinue = false;
                        break;
                    }
                }
            }

            if($vector1[$pos1]->getProduct()->getId() === $vector2[$pos2]->getProduct()->getId()) {
                // calc
                $upper += ($vector1[$pos1]->getNumOfStars() * $vector2[$pos2]->getNumOfStars());
                $commonProductsCounter++;
                if($pos1 + 1 < sizeof($vector1)) {
                    $pos1++;
                } else {
                    break;
                }
                if($pos2 + 1 < sizeof($vector2)) {
                    $pos2++;
                } else {
                    break;
                }
            }
        }

        if($commonProductsCounter < $this->settings->getCommonProductsAmount()) {
            return;
        }

        $lower1 = $this->eukleidesDistance($vector1);
        $lower2 = $this->eukleidesDistance($vector2);

        $result = $upper / ($lower1 * $lower2);

        $firstUser->getCoeficientWithUser($secondUser->getId())->setCoeficientCosin($result);
        $secondUser->getCoeficientWithUser($firstUser->getId())->setCoeficientCosin($result);

        $this->em->flush();
    }

    private function eukleidesDistance(array $vector): float
    {
        $sum = 0;
        /** @var Vote $item */
        foreach ($vector as $item) {
            $sum += ($item->getNumOfStars() * $item->getNumOfStars());
        }

        return sqrt($sum);
    }
}