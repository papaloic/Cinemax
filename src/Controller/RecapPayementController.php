<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Reservations;
use App\Repository\ReservationsRepository;

final class RecapPayementController extends AbstractController
{
    #[Route('/recap_payement-{id}', name: 'app_recap_payement', requirements: ['id' => '\d+'])]
    public function recap(int $id, ReservationsRepository $reservationsRepository): Response
    {
        $reservation = $reservationsRepository->find($id);

        if (!$reservation) {
            throw $this->createNotFoundException('Réservation introuvable');
        }

        $spectacle = $reservation->getSpectacle();
        $user = $reservation->getUser();

        $recap = [
            'spectacle_libelle' => $spectacle->getLibelle(),
            'spectacle_date' => $spectacle->getDate(),
            'nb_places' => $reservation->getNbPlaces(),
            'prix_unitaire' => $spectacle->getPrix(),
            'user_nom' => $user->getName(),
            'total' => $reservation->getPrixTotal(),
        ];

        return $this->render('recap_payement/index.html.twig', [
            'reservation' => $reservation,
            'recap' => $recap,
        ]);
    }
}