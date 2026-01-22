<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\UserConnectType;
use App\Entity\User;
use App\Repository\UserRepository;

final class ConnexionController extends AbstractController
{
    #[Route('/connexion', name: 'app_connexion')]
    public function index(Request $request,UserRepository $repository): Response
    {

        $user = new User();
        $form = $this->createForm(UserConnectType::class, $user);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $user_db = $repository->findOneBy([
                'email' => $user->getEmail()
            ]);

            if (!$user_db) {
                $this->addFlash('error', 'Utilisateur introuvable');
            } else {
                if ($user->getPassword() === $user_db->getPassword()) {
                    return $this->redirectToRoute('app_user_account',['id'=>$user_db->getId()]);
                }
                $this->addFlash('error', 'Mot de passe incorrect');
            }
        }
        return $this->render('connexion/index.html.twig', [
            'controller_name' => 'ConnexionController',
            'form'=> $form
        ]);
    }
}
