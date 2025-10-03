<?php

namespace App\Controller;

use App\Repository\SettingsRepository;
use App\Service\CollaborativeFilteringService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Attributes as OA;

#[Route('/api', name: 'api_')]
class FilteringController extends AbstractController
{
    /**
     * Updates user similarities and extrapolated ratings for all users and products (method: 1 for Spearman, 2 for Cosin)
     */
    #[Route('/update_extrapolated_ratings/{method}', name: 'update_extrapolated_ratings', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Returns "Done", the calculation was successful')]
    #[OA\Response(response: 400, description: 'Wrong number method. Only 1 for Spearman and 2 for Cosin is allowed')]
    public function updateSimilaritiesExtrapolatedRatings($method, CollaborativeFilteringService $cf): Response
    {
        if(!is_numeric($method)) {
            return new Response('Method is not a number', Response::HTTP_BAD_REQUEST);
        }

        if((int)$method === 1) {
            $cf->updateUserSimilaritiesSpearman();
            $cf->updateExtrapolatedRatings(1);
        }
        else if((int)$method === 2) {
            $cf->updateUserSimilaritiesCosin();
            $cf->updateExtrapolatedRatings(2);
        }
        else {
            return new Response('Wrong number of the method', Response::HTTP_BAD_REQUEST);
        }

        $data = ['Done'];
        return new JsonResponse($data, Response::HTTP_OK);
    }

    /**
     * Updates only the coefficients between Users using Spearman method
     */
    #[Route('/update_similarities_spearman', name: 'update_similarities_spearman', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Updates Spearman coefficients')]
    public function updateSimilaritiesSpearman(CollaborativeFilteringService $cf): Response
    {
        $cf->updateUserSimilaritiesSpearman();
        $data = ['Updated Spearman'];
        return new JsonResponse($data, Response::HTTP_OK);
    }

    /**
     * Updates only the coefficients between Users using Cosin method
     */
    #[Route('/update_similarities_cosin', name: 'update_similarities_cosin', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Updates Cosin coefficients')]
    public function updateSimilaritiesCosin(CollaborativeFilteringService $cf): Response
    {
        $cf->updateUserSimilaritiesCosin();
        $data = ['Updated Cosin'];
        return new JsonResponse($data, Response::HTTP_OK);
    }

    /**
     * Updates the algorithm settings
     */
    #[Route("/set_settings", name: 'set_settings', methods: ['POST'])]
    #[OA\Response(response: 200, description: 'Returns all fields that had been changed with their new values.')]
    #[OA\Response(response: 400, description: 'Wrong format of data, only numeric values are allowed.')]
    #[OA\Parameter(
        name: 'spearman_treshold', description: 'Spearman treshold', in: 'query', schema: new OA\Schema(type: 'double')
    )]
    #[OA\Parameter(
        name: 'cosin_treshold', description: 'Cosin treshold', in: 'query', schema: new OA\Schema(type: 'double')
    )]
    #[OA\Parameter(
        name: 'kappa', description: 'Kappa', in: 'query', schema: new OA\Schema(type: 'double')
    )]
    public function setSettings(Request $request, SettingsRepository $settingsRepository, EntityManagerInterface $em): Response
    {
        $payload = json_decode($request->getContent(), true);
        $data = [];

        $settingsArr = $settingsRepository->findAll();
        if(sizeof($settingsArr) === 0) {
            return new Response('Settings not configured', Response::HTTP_BAD_REQUEST);
        }

        $settings = $settingsArr[0];

        if(isset($payload['spearman_treshold'])) {
            if(!is_numeric($payload['spearman_treshold'])) {
                return new Response("Spearman is not numeric", Response::HTTP_BAD_REQUEST);
            }
            $settings->setTresholdSpearman($payload['spearman_treshold']);
            $data['spearman_treshold'] = $payload['spearman_treshold'];
        }
        if(isset($payload['cosin_treshold'])) {
            if(!is_numeric($payload['cosin_treshold'])) {
                return new Response("Cosin is not numeric", Response::HTTP_BAD_REQUEST);
            }
            $settings->setTresholdCosin($payload['cosin_treshold']);
            $data['cosin_treshold'] = $payload['cosin_treshold'];
        }
        if(isset($payload['kappa'])) {
            if(!is_numeric($payload['kappa'])) {
                return new Response("Kappa is not numeric", Response::HTTP_BAD_REQUEST);
            }
            $settings->setKappa($payload['kappa']);
            $data['kappa'] = $payload['kappa'];
        }
        if(isset($payload['common_products_amount'])) {
            if(!is_numeric($payload['common_products_amount'])) {
                return new Response("Common products amount is not numeric", Response::HTTP_BAD_REQUEST);
            }
            $settings->setCommonProductsAmount($payload['common_products_amount']);
            $data['common_products_amount'] = $payload['common_products_amount'];
        }

        // flush changes in settings
        $em->flush();

        return new JsonResponse($data, Response::HTTP_OK);
    }

    /**
     * Gets the algorithm settings
     */
    #[Route("/get_settings", name: 'get_settings', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Returns current settings')]
    public function getSettings(SettingsRepository $settingsRepository): Response
    {
        $settingsArr = $settingsRepository->findAll();
        if(sizeof($settingsArr) === 0) {
            return new Response('Settings not configured', Response::HTTP_BAD_REQUEST);
        }

        $settings = $settingsArr[0];

        $data = [
            'spearman_treshold' => $settings->getTresholdSpearman(),
            'cosin_treshold' => $settings->getTresholdCosin(),
            'kappa' => $settings->getKappa(),
            'common_products_amount' => $settings->getCommonProductsAmount(),
        ];
        return new JsonResponse($data, Response::HTTP_OK);
    }
}
