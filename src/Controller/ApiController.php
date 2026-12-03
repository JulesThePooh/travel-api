<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ApiController extends AbstractController
{
    #[Route('/api/test_user', name: 'app_api_test_user')]
    public function index(): Response
    {
        $user = $this->getUser();

        if($user === null){
            return $this->json(['pas connecté']);
        } else {
            return $this->json(['connecté !!']);
        }
    }
}
