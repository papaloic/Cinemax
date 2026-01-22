<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\SpectacleRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\User;
use App\Entity\Spectacle;
use App\Entity\Reservations;
use App\Form\ReservationType;

final class ReservationController extends AbstractController
{
    #[Route('/reservation-{uid}-{sid}', name: 'app_reservation', requirements: ['uid'=>'\d+','sid'=>'\d+'])]
    public function index(Request $request,int $uid,int $sid,SpectacleRepository $S_repository,UserRepository $U_repository,EntityManagerInterface $em): Response
    {
        
        $user = $U_repository->find($uid);
        $spectacle = $S_repository->find($sid);
        if (!$user || !$spectacle) {
            throw $this->createNotFoundException('Utilisateur ou spectacle introuvable');
        }

        $reservation = new Reservations();
        $reservation->setUser($user);
        $reservation->setSpectacle($spectacle);
        $form = $this->createForm(ReservationType::class, $reservation);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            $nbPlacesDemandees = $reservation->getNbPlaces();
            $placesRestantes = $spectacle->getNbRestant();

            if ($nbPlacesDemandees > $placesRestantes) {
                $this->addFlash(
                    'error','Le nombre de places ne doit pas dépasser 10'
                );
            }else if ($nbPlacesDemandees > $placesRestantes) {
                $this->addFlash(
                    'error','Il ne reste que ' . $placesRestantes . ' place(s) pour ce spectacle'
                );
            }else {
                $prixTotal = $nbPlacesDemandees * $spectacle->getPrix();
                $reservation->setPrixTotal($prixTotal);

                $spectacle->setNbRestant($placesRestantes - $nbPlacesDemandees);

                $em->persist($reservation);
                $em->flush();

                $this->addFlash('success', 'votre réservation à bien été enregistrée');
                return $this->redirectToRoute('app_recap_payement', [
                    'id' => $reservation->getId()
                ]);
            }
        }
        return $this->render('reservation/index.html.twig', [
            'controller_name' => 'ReservationController',
            'form'=>$form,
            'user'=>$user,
            'spectacle'=>$spectacle
        ]);
    }
}
