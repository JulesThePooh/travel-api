<?php

namespace App\Controller;

use App\Repository\TripRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AjaxController extends AbstractController
{
    #[Route('/ajax/random_destination', name: 'app_ajax')]
    public function index(): Response
    {
        $destinations = ["Lisbonne", "Tokyo", "Oslo", "Paris"];
        $randomDest = array_rand($destinations);
        return $this->json(['data' => $destinations[$randomDest]]);
    }

    #[Route('/ajax/search_trip', name: 'app_ajax_search')]
    public function search(Request $request, TripRepository $tripRepository): Response
    {
        $datas = $request->toArray();
        $search = $datas['search'];

        $trips = $tripRepository->findBySearch($search);

        return $this->json(['trips' => $trips]);
    }
}
