<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ReservationsRepository;
use App\Repository\SpectacleRepository;

final class StatistiquesController extends AbstractController
{
    #[Route('/admin_loic_stats_mdp_root', name: 'app_admin_stats')]
    public function index(ReservationsRepository $reservationsRepository,SpectacleRepository $spectacleRepository): Response
    {
        $totalReservations = $reservationsRepository->countAllReservations();
        $totalRevenue = $reservationsRepository->getTotalRevenue();

        $spectacleStats = $spectacleRepository->getSpectacleStats();

        return $this->render('statistiques/index.html.twig', [
            'totalReservations' => $totalReservations,
            'totalRevenue' => $totalRevenue,
            'spectacleStats' => $spectacleStats,
            'user'=>null
        ]);
    }
}