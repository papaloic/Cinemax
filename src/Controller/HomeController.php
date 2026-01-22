<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\SpectacleRepository;

final class HomeController extends AbstractController
{
    #[Route(['/','/home'], name: 'home')]
    public function index(Request $request,SpectacleRepository $repository): Response
    {
        // return new response("Bonjour " . $request->query->get('name'));
        $spectacles = $repository->findBy([],['id'=>'ASC'],3);
        $spectacles_bas = $repository->findBy(['id'=>[5,6,7,8]],['id'=>'ASC'],4);
        return $this->render('base.html.twig', [
            'spectacles' => $spectacles,
            'spectacles_bas' => $spectacles_bas,
            'user' => null
        ]);
    }
}
