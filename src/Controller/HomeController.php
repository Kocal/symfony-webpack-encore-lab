<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Map\Map;
use Symfony\UX\Map\Marker;
use Symfony\UX\Map\Point;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        $map = new Map(
            center: new Point(48.8566, 2.3522),
            zoom: 12,
            markers: [
                new Marker(new Point(48.8566, 2.3522), 'Paris'),
                new Marker(new Point(19.4326, -99.1332), 'Mexico City'),
            ],
            fitBoundsToMarkers: true
        );

        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            'map' => $map
        ]);
    }
}
