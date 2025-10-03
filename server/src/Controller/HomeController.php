<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Attributes as OA;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    /**
     * Welcome to API
     */
    #[Route('/api', name: 'app_api', methods: ['GET'])]
    #[OA\Response(response: 200, description: 'Welcome message')]
    public function apiWelcome(): Response
    {
        $data = [
            'welcomeMessage' => 'Welcome to VWM API server, feel free to use it, swagger documentation is going to be soon(-ish) :)) enjoyyy.'
        ];
        return $this->json($data);
    }

}
