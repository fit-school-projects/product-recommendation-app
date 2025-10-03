<?php

namespace App\Entity;

class ProductComparison
{
    public int $productId;
    public User $user1;
    public User $user2;
    public int $user1Stars;
    public int $user2Stars;
    public ?int $rankX = null;
    public ?int $rankY = null;
    public int $diff;

    /**
     * @param int $productId
     * @param User $user1
     * @param User $user2
     * @param int $user1Stars
     * @param int $user2Stars
     */
    public function __construct(int $productId, User $user1, User $user2, int $user1Stars, int $user2Stars)
    {
        $this->productId = $productId;
        $this->user1 = $user1;
        $this->user2 = $user2;
        $this->user1Stars = $user1Stars;
        $this->user2Stars = $user2Stars;
    }

}