<?php

namespace App\DataFixtures;

use App\Entity\Coeficient;
use App\Entity\Product;
use App\Entity\Relevance;
use App\Entity\Settings;
use App\Entity\User;
use App\Entity\Vote;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    private const USERS = 10;
    private const PRODUCTS = 100;
    private const VOTES = 70;

    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager) {
        $this->entityManager = $entityManager;
    }

    private function addVoteToUser($vote, $user, $product, $stars): void
    {
        $vote->setProduct($product);
        $vote->setVotingUser($user);
        $vote->setNumOfStars($stars);

        $user->addVote($vote);
        $product->addVote($vote);

        $this->entityManager->persist($vote);
    }

    private function allProductsVoted(User $user0, User $user1): void
    {
        $allProducts = $this->entityManager->getRepository(Product::class)->findAll();
        foreach ($allProducts as $key => $product) {
            $vote0 = new Vote();
            $vote1 = new Vote();
            $this->addVoteToUser($vote0, $user0, $product, 0.1);
            $this->addVoteToUser($vote1, $user1, $product, 5);
        }
        $user0->updateAverageVote();
        $user1->updateAverageVote();
        $this->entityManager->flush();
    }

    public function load(ObjectManager $manager)
    {
        // users
        for ($i = 0; $i < self::USERS; $i++) {
            $user = new User();
            $user->setName('User'. $i);
            $user->setIsAdmin(false);
            if($i == 0 || $i == 1) {
                $user->setIsAdmin(true);
            }
            $manager->persist($user);
        }

        // products
        for ($i = 0; $i < self::PRODUCTS; $i++) {
            $product = new Product();
            $product->setName('Product' . $i);
            $product->setDescription('Description of product no. ' . $i);
            $manager->persist($product);
        }

        $manager->flush();

        // ------------------------------------------------------------------------
        $allUsers = $this->entityManager->getRepository(User::class)->findAll();
        $allProducts = $this->entityManager->getRepository(Product::class)->findAll();

        // User0 will be without products
        for($i = 1; $i < self::USERS / 2; ++$i) {
           for($k = 0; $k < self::PRODUCTS / 2; ++$k) {
               $vote = new Vote();
               $numOfStars = 4 + mt_rand(1, 10) * 0.1;
               $this->addVoteToUser($vote, $allUsers[$i], $allProducts[$k], $numOfStars);
           }
           $allUsers[$i]->updateAverageVote();
        }

        for($i = self::USERS / 2; $i < self::USERS; ++$i) {
            for($k = self::PRODUCTS / 2; $k < self::PRODUCTS; ++$k) {
                $vote = new Vote();
                $numOfStars = 4 + mt_rand(1, 10) * 0.1;
                $this->addVoteToUser($vote, $allUsers[$i], $allProducts[$k], $numOfStars);
            }
            $allUsers[$i]->updateAverageVote();
        }

        // votes
        for ($i = 0; $i < self::VOTES; $i++) {
            $vote = new Vote();

            $randomUser = mt_rand(0, self::USERS - 1);
            if($randomUser === 0) {
                $i--;
                continue;
            }

            $randomProduct = mt_rand(0, self::PRODUCTS - 1);

            /** @var User $user */
            $user = $this->entityManager->getRepository(User::class)->findOneBy(['name' => 'User' . $randomUser]);
            /** @var Product $product */
            $product = $this->entityManager->getRepository(Product::class)->findOneBy(['name' => 'Product' . $randomProduct]);

            $shallContinue = true;
            $userVotes = $user->getVotes();
            $productId = $product->getId();
            foreach ($userVotes as $userVote) {
                if($userVote->getProduct()->getId() === $productId) {
                    $shallContinue = false;
                    break;
                }
            }
            if(!$shallContinue) {
                $i--;
                continue;
            }

            $vote->setProduct($product);
            $vote->setVotingUser($user);
            $numOfStars = mt_rand(0, 4) + mt_rand(1, 10) * 0.1;
            $vote->setNumOfStars($numOfStars);

            $user->addVote($vote);
            $product->addVote($vote);

            $user->updateAverageVote();
            $manager->persist($vote);
        }

        // relevances
        /** @var User[] $users */
        $users = $this->entityManager->getRepository(User::class)->findAll();
        /** @var Product[] $products */
        $products = $this->entityManager->getRepository(Product::class)->findAll();

        for($i = 0; $i < self::USERS; $i++) {
            $userVotes = $users[$i]->getVotes();
            $votedProductIds = [];
            foreach ($userVotes as $userVote) {
                $votedProductIds[] = $userVote->getProduct()->getId();
            }

            for($k = 0; $k < self::PRODUCTS; $k++) {
                if(in_array($products[$k]->getId(), $votedProductIds)) {
                    continue;
                }

                $relevance = new Relevance();
                $relevance->setProduct($products[$k]);
                $relevance->setRelevantUser($users[$i]);
                $relevance->setExtrapolatedRatingSpearman(0);
                $relevance->setExtrapolatedRatingCosin(0);
                $manager->persist($relevance);
            }
        }

        // coeficients
        for($i = 0; $i < sizeof($users); ++$i) {
            for($k = 0; $k < sizeof($users); ++$k) {
                if($i === $k)
                    continue;
                $coef = new Coeficient(); // samotne coeficienty budou null
                $coef->setUserId2($users[$k]);
                $users[$i]->addCoeficient($coef);
                $manager->persist($coef);
            }
        }

        // settings
        $settings = new Settings(0.3, 0.3, 0.1, 5);
        $manager->persist($settings);

        $manager->flush();
    }
}