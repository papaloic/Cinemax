<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;

final class InscriptionController extends AbstractController
{
    #[Route('/inscription', name: 'app_inscription')]
    public function inscrire(Request $request,EntityManagerInterface $em,UserRepository $repository): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            $user_db = $repository->findby(['email'=>$user->getEmail()]);
            if($user_db){
                $this->addFlash('error',"Un utilisateur avec cette adresse email existe déjà");
            }else{
                $em->persist($user);
                $em->flush();
                return $this->redirectToRoute('app_connexion');
            }
        }
        return $this->render('inscription/index.html.twig', [
            'controller_name' => 'InscriptionController',
            'form'=> $form
        ]);
    }
}