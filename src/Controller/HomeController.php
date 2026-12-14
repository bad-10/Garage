<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\CarRepository;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'homepage')]
    public function index(CarRepository $repo): Response
    {
        $cars = $repo->findBy([], ['id' => 'DESC'], 3);

        return $this->render('home.html.twig', [
            'cars' => $cars,
        ]);
    }
}