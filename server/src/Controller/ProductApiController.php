<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\User;
use App\Entity\Vote;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Attributes as OA;

#[Route('/api', name: 'api_')]
class ProductApiController extends AbstractController
{
    /**
     * Get all products in the database
     */
    #[Route('/products', name: 'products', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Returns a list of all products in the database')]
    public function getAllProducts(EntityManagerInterface $manager): Response
    {
        /** @var Product[] $products */
        $products = $manager->getRepository(Product::class)->findAll();

        $data = [];

        foreach($products as $product) {
            $data[] = [
                'id' => $product->getId(),
                'name' => $product->getName(),
                'description' => $product->getDescription(),
            ];
        }

        return new JsonResponse($data, 200);
    }

    /**
     * Get product object by ID
     */
    #[Route('/product/{id}', name: 'product', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Returns a product object with given ID')]
    #[OA\Response(response: 404, description: 'Product with given ID not found')]
    #[OA\Response(response: 400, description: 'Bad ID format provided. Only numeric values are allowed')]
    public function getSpecificProduct(EntityManagerInterface $manager, $id): Response
    {
        if (!is_numeric($id)) {
            return new Response('Invalid ID', Response::HTTP_BAD_REQUEST);
        }

        /** @var Product $product */
        $product = $manager->getRepository(Product::class)->find($id);

        if (!$product) {
            return new Response(null, Response::HTTP_NOT_FOUND);
        }

        $data = [
            'id' => $product->getId(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
        ];

        return new JsonResponse($data, 200);
    }

    /**
     * Add vote to user and product
     */
    #[Route('/add_vote', name: 'add_vote', methods: ['POST'])]
    #[OA\Parameter(
        name: 'user_id', description: 'ID of the user', in: 'query', schema: new OA\Schema(type: 'int')
    )]
    #[OA\Parameter(
        name: 'product_id', description: 'ID of the product', in: 'query', schema: new OA\Schema(type: 'int')
    )]
    #[OA\Parameter(
        name: 'stars', description: 'Number of stars given', in: 'query', schema: new OA\Schema(type: 'int')
    )]
    #[OA\Response(response: 200, description: 'Add vote between User and Product, get info about the vote')]
    #[OA\Response(response: 404, description: 'User, Product or Relevance are not found')]
    #[OA\Response(response: 400, description: 'Logical error. Look at response message')]
    public function addVotedProduct(Request $request, EntityManagerInterface $manager): Response
    {
        $payload = json_decode($request->getContent(), true);
        if(!isset($payload['user_id']) || !isset($payload['product_id']) || !isset($payload['stars'])) {
            return new Response('Missing or invalid fields', Response::HTTP_BAD_REQUEST);
        }

        $userId = $payload['user_id'];
        $productId = $payload['product_id'];
        $stars = $payload['stars'];

        if(!is_numeric($userId) || !is_numeric($productId) || !is_numeric($stars)) {
            return new Response('Some of the fields have bad format', Response::HTTP_BAD_REQUEST);
        }

        /** @var User $user */
        $user = $manager->getRepository(User::class)->find($userId);
        /** @var Product $product */
        $product = $manager->getRepository(Product::class)->find($productId);
        if (!$user) {
            return new Response('User not found', Response::HTTP_NOT_FOUND);
        }
        if (!$product) {
            return new Response('Product not found', Response::HTTP_NOT_FOUND);
        }
        if($stars < 0 || $stars > 5) {
            return new Response('Stars are only between 0-5', Response::HTTP_BAD_REQUEST);
        }

        // remove from Relevances
        $relevances = $user->getRelevances();
        $relevance = $relevances->filter(function($rel) use ($product) {
            return $rel->getProduct()->getId() === $product->getId();
        })->first();

        if($relevance === null || $relevance === false) {
            return new Response('Relevance not found', Response::HTTP_NOT_FOUND);
        }

        $manager->remove($relevance);

        // add new Vote
        $vote = new Vote();
        $vote->setNumOfStars($stars);

        $vote->setVotingUser($user);
        $user->addVote($vote);

        $vote->setProduct($product);
        $product->addVote($vote);

        // calculate average vote
        $user->updateAverageVote();

        $manager->persist($vote);
        $manager->flush();

        $data = [
            'user_id' => $user->getId(),
            'product_id' => $product->getId(),
            'stars' => $vote->getNumOfStars()
        ];

        return new JsonResponse($data, 200);
    }

    /**
     * Change vote between user and product
     */
    #[Route('/change_vote', name: 'change_vote', methods: ['POST'])]
    #[OA\Response(response: 200, description: 'Change vote between User and Product, get info about the vote')]
    #[OA\Response(response: 404, description: 'User, Product or Vote are not found')]
    #[OA\Response(response: 400, description: 'Logical error. Look at response message')]
    #[OA\Parameter(
        name: 'user_id', description: 'ID of the user', in: 'query', schema: new OA\Schema(type: 'int')
    )]
    #[OA\Parameter(
        name: 'product_id', description: 'ID of the product', in: 'query', schema: new OA\Schema(type: 'int')
    )]
    #[OA\Parameter(
        name: 'stars', description: 'Number of stars given', in: 'query', schema: new OA\Schema(type: 'int')
    )]
    public function changeVote(Request $request, EntityManagerInterface $manager): Response
    {
        $payload = json_decode($request->getContent(), true);

        if(!isset($payload['user_id']) || !isset($payload['product_id']) || !isset($payload['stars'])) {
            return new Response('Missing or invalid fields', Response::HTTP_BAD_REQUEST);
        }

        $userId = $payload['user_id'];
        $productId = $payload['product_id'];
        $stars = $payload['stars'];

        if(!is_numeric($userId) || !is_numeric($productId) || !is_numeric($stars)) {
            return new Response('Some of the fields have bad format', Response::HTTP_BAD_REQUEST);
        }

        /** @var User $user */
        $user = $manager->getRepository(User::class)->find($userId);
        /** @var Product $product */
        $product = $manager->getRepository(Product::class)->find($productId);
        if (!$user) {
            return new Response('User not found', Response::HTTP_NOT_FOUND);
        }
        if (!$product) {
            return new Response('Product not found', Response::HTTP_NOT_FOUND);
        }
        if($stars < 0 || $stars > 5) {
            return new Response('Stars are only between 0-5', Response::HTTP_BAD_REQUEST);
        }

        $votes = $user->getVotes();
        $vote = $votes->filter(function($vo) use ($product) {
            return $vo->getProduct()->getId() === $product->getId();
        })->first();

        if($vote === false) {
            return new Response('Voted product not found', Response::HTTP_NOT_FOUND);
        }

        $vote->setNumOfStars($stars);

        // calculate average vote
        $user->updateAverageVote();

        $manager->persist($vote);
        $manager->flush();

        $data = [
            'user_id' => $user->getId(),
            'product_id' => $product->getId(),
            'stars' => $vote->getNumOfStars()
        ];

        return new JsonResponse($data, 200);
    }
}
