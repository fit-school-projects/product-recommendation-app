<?php

namespace App\Controller;

use App\Entity\Coeficient;
use App\Entity\Relevance;
use App\Entity\User;
use App\Entity\Vote;
use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\Controller\AbstractFOSRestController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Attributes as OA;

#[Route('/api', name: 'api_')]
class UserApiController extends AbstractFOSRestController
{
    /**
     * Get all users in the database
     */
    #[Route('/users', name: 'users', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Returns a list of all users in the database')]
    public function getAllUsers(EntityManagerInterface $manager): Response
    {
        $users = $manager->getRepository(User::class)->findAll();

        $data = [];

        foreach($users as $user) {
            $data[] = [
                'id' => $user->getId(),
                'name' => $user->getName(),
                'isAdmin' => $user->isIsAdmin(),
                'averageVote' => $user->getAverageVote(),
            ];
        }

        return new JsonResponse($data, 200);
    }

    /**
     * Get user object by ID
     */
    #[Route('/user/{id}', name: 'user', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Returns a user object with given ID')]
    #[OA\Response(response: 404, description: 'User with given ID not found')]
    #[OA\Response(response: 400, description: 'Bad ID format provided. Only numeric values are allowed')]
    public function getSpecificUser(EntityManagerInterface $manager, $id): Response
    {
        if (!is_numeric($id)) {
            return new Response('Invalid ID', Response::HTTP_BAD_REQUEST);
        }

        /** @var User $user */
        $user = $manager->getRepository(User::class)->find($id);

        if (!$user) {
            return new Response('User not found', Response::HTTP_NOT_FOUND);
        }

        $data = [
            'id' => $user->getId(),
            'name' => $user->getName(),
            'isAdmin' => $user->isIsAdmin(),
            'averageVote' => $user->getAverageVote(),
        ];

        return new JsonResponse($data, 200);
    }

    /**
     * Get similar users to given user. Will get all users NOT sorted by any coefficient
     */
    #[Route('/user/{id}/similar_users', name: 'similar_users', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'List of all similar users along with their coeficients')]
    #[OA\Response(response: 400, description: 'Bad ID format provided. Only numeric values are allowed')]
    #[OA\Response(response: 404, description: 'User is not found')]
    public function getSimilarUsers(EntityManagerInterface $manager, $id): Response
    {
        if (!is_numeric($id)) {
            return new Response('Invalid ID', Response::HTTP_BAD_REQUEST);
        }

        /** @var User $user */
        $user = $manager->getRepository(User::class)->find($id);

        if (!$user) {
            return new Response('User not found', Response::HTTP_NOT_FOUND);
        }

        $data = [];
        $coefs = $user->getCoeficients();
        /** @var Coeficient $coef */
        foreach ($coefs as $coef) {
            $data[] = [
                'coeficient_spearman' => $coef->getCoeficientSpearman(),
                'coeficient_cosin' => $coef->getCoeficientCosin(),
                'second_user_id' => $coef->getUserId2()->getId(),
                'second_user_name' => $coef->getUserId2()->getName(),
                'second_user_average_vote' => $coef->getUserId2()->getAverageVote(),
            ];
        }

        return new JsonResponse($data, Response::HTTP_OK);
    }

    /**
     * Set admin rights to given user
     */
    #[Route("/set_admin", name: 'set_admin', methods: ['POST'])]
    #[OA\Response(response: 200, description: 'Successfully changed admin status')]
    #[OA\Response(response: 404, description: 'User with given ID not found')]
    #[OA\Response(response: 400, description: 'Bad ID format provided. Check format')]
    #[OA\Parameter(
        name: 'user_id', description: 'ID of the user', in: 'query', schema: new OA\Schema(type: 'int')
    )]
    #[OA\Parameter(
        name: 'is_admin', description: 'True: will be admin, False: will not be admin', in: 'query', schema: new OA\Schema(type: 'bool')
    )]
    public function setAdmin(Request $request, EntityManagerInterface $manager): Response
    {
        $payload = json_decode($request->getContent(), true);

        if(!isset($payload['user_id']) || !isset($payload['is_admin'])) {
            return new Response(null, Response::HTTP_BAD_REQUEST);
        }

        $userId = $payload['user_id'];
        $isAdmin = $payload['is_admin'];

        if(!is_numeric($userId) || !is_bool($isAdmin)) {
            return new Response(null, Response::HTTP_BAD_REQUEST);
        }

        /** @var User $user */
        $user = $manager->getRepository(User::class)->find($userId);
        if (!$user) {
            return new Response(null, Response::HTTP_NOT_FOUND);
        }

        $user->setIsAdmin($isAdmin);

        $manager->getRepository(User::class)->save($user, true);

        return new Response('Changed', Response::HTTP_OK);
    }

    /**
     * Get products stared by given user
     */
    #[Route("/user/{id}/voted_products", name: 'voted_products', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Get all products which are stared by given user')]
    #[OA\Response(response: 404, description: 'User with given ID not found')]
    #[OA\Response(response: 400, description: 'Bad ID format provided. Check format')]
    public function getVotedProducts(EntityManagerInterface $manager, $id): Response {
        if (!is_numeric($id)) {
            return new Response('Invalid ID', Response::HTTP_BAD_REQUEST);
        }

        /** @var User $user */
        $user = $manager->getRepository(User::class)->find($id);
        if (!$user) {
            return new Response(null, Response::HTTP_NOT_FOUND);
        }

        $data = [];
        $votes = $user->getVotes();
        /** @var Vote $vote */
        foreach ($votes as $vote) {
            $product = $vote->getProduct();
            $data[] = [
                'id' => $product->getId(),
                'name' => $product->getName(),
                'description' => $product->getDescription(),
                'stars' => $vote->getNumOfStars(),
            ];
        }

        return new JsonResponse($data, 200);
    }

    /**
     * Get products relevant to given user
     */
    #[Route("/user/{id}/relevant_products", name: 'relevant_products', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Get all products which are relevant to given user')]
    #[OA\Response(response: 404, description: 'User with given ID not found')]
    #[OA\Response(response: 400, description: 'Bad ID format provided. Check format')]
    public function getRelevantProducts(EntityManagerInterface $manager, $id): Response {
        if (!is_numeric($id)) {
            return new Response('Invalid ID', Response::HTTP_BAD_REQUEST);
        }

        /** @var User $user */
        $user = $manager->getRepository(User::class)->find($id);
        if (!$user) {
            return new Response(null, Response::HTTP_NOT_FOUND);
        }

        $data = [];
        $relevances = $user->getRelevances()->toArray();

        /** @var Relevance $relevance */
        foreach ($relevances as $relevance) {
            $product = $relevance->getProduct();
            $data[] = [
                'id' => $product->getId(),
                'name' => $product->getName(),
                'description' => $product->getDescription(),
                'extrapolated_rating_spearman' => $relevance->getExtrapolatedRatingSpearman(),
                'extrapolated_rating_cosin' => $relevance->getExtrapolatedRatingCosin(),
            ];
        }

        return new JsonResponse($data, 200);
    }
}
