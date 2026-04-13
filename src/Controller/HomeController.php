<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'user' => $this->getUser(),
        ]);
    }

    #[Route('/appointment', name: 'app_appointment')]
    public function appointment(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        return $this->render('appointment/index.html.twig');
    }
}