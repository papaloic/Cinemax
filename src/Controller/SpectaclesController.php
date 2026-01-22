<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SpectaclesController extends AbstractController
{
    #[Route('/spectacles', name: 'spectacles')]
    public function index(): Response
    {
        return $this->render('spectacles/index.html.twig', [
            'controller_name' => 'SpectaclesController',
            'user'=>null
        ]);
    }
}
