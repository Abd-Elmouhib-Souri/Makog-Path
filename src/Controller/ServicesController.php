<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;

class ServicesController extends AbstractController
{
    #[Route('/services', name: 'app_services')]
    public function index(): Response
    {
        $services = [
            'btnPhysiotherapist' => [
                'name' => 'Physiotherapist',
                'icon' => 'Physiotherapist.png',
                'position' => ['x' => 320, 'y' => 180],
                'route' => 'service_physio'
            ],
            'btnPsychologist' => [
                'name' => 'Psychologist',
                'icon' => 'Psychologist.png',
                'position' => ['x' => 500, 'y' => 180],
                'route' => 'service_psycho'
            ],
            'btnBabysitter' => [
                'name' => 'Babysitter',
                'icon' => 'Babysitter.png',
                'position' => ['x' => 140, 'y' => 320],
                'route' => 'service_babysitter'
            ],
            'infirmierButton' => [
                'name' => 'Nurse',
                'icon' => 'Nurse.png',
                'position' => ['x' => 320, 'y' => 320],
                'route' => 'service_nurse'
            ],
            'btnAidant' => [
                'name' => 'Aidant',
                'icon' => 'Companion caregiver .png',
                'position' => ['x' => 500, 'y' => 320],
                'route' => 'service_aidant'
            ]
        ];

        return $this->render('services/index.html.twig', [
            'services' => $services,
            'back_route' => 'app_home',
            'login_route' => 'app_login',
            'signup_route' => 'app_register'
        ]);
    }

    #[Route('/service/physiotherapist', name: 'service_physio')]
    public function handlePhysiotherapistButtonClick(SessionInterface $session): Response
    {
        $session->set('selected_service', 'Physiotherapist');
        return $this->redirectToRoute('app_reservation_index');
    }

    #[Route('/service/psychologist', name: 'service_psycho')]
    public function handlePsychologistButtonClick(SessionInterface $session): Response
    {
        $session->set('selected_service', 'Psychologist');
        return $this->redirectToRoute('app_reservation_index');
    }

    #[Route('/service/nurse', name: 'service_nurse')]
    public function handleInfirmierClick(SessionInterface $session): Response
    {
        $session->set('selected_service', 'Nurse');
        return $this->redirectToRoute('app_reservation_index');
    }

    #[Route('/service/aidant', name: 'service_aidant')]
    public function handleAidantButtonClick(SessionInterface $session): Response
    {
        $session->set('selected_service', 'Companion Caregiver');
        return $this->redirectToRoute('app_reservation_index');
    }
}