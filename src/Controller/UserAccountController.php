<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UserRepository;
use App\Repository\SpectacleRepository;
use App\Entity\User;

final class UserAccountController extends AbstractController
{
    #[Route('/user_account-{id}', name: 'app_user_account',requirements: ['id'=>'\d+'])]
    public function index(Request $request,int $id,UserRepository $repository,SpectacleRepository $S_repository): Response
    {

        $spectacles = $S_repository->findBy([],['id'=>'ASC'],3);
        $spectacles_bas = $S_repository->findBy(['id'=>[5,6,7,8]],['id'=>'ASC'],4);

        $user = $repository->find($id);

        if (!$user) {
            $this->addFlash('error', 'Utilisateur introuvable');
            return $this->redirectToRoute('app_login');
        }
        return $this->render('user_account/index.html.twig', [
            'controller_name' => 'UserAccountController',
            'user'=>$user,
            'spectacles' => $spectacles,
            'spectacles_bas' => $spectacles_bas
        ]);
        $this->addFlash('error', 'Utilisateur introuvable');
    }
}