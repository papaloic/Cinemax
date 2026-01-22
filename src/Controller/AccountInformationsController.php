<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UserRepository;

final class AccountInformationsController extends AbstractController
{
    #[Route('/account_informations-{id}', name: 'app_account_informations',requirements: ['id'=>'\d+'])]
    public function index(Request $request,int $id,UserRepository $repository): Response
    {
        $user = $repository->find($id);
        return $this->render('account_informations/index.html.twig', [
            'controller_name' => 'AccountInformationsController',
            'user'=>$user
        ]);
    }
}
