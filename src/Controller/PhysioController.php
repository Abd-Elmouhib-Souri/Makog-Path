<?php

namespace App\Controller;

use App\Entity\Kine;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;

class PhysioController extends AbstractController
{
    #[Route('/physio', name: 'app_physio')]
    public function index(): Response
    {
        return $this->render('physio/index.html.twig');
    }

    #[Route('/physio/professionals', name: 'app_choose_kine')]
    public function chooseProfessional(Request $request, SessionInterface $session, EntityManagerInterface $em): Response
    {
        $serviceName = $session->get('selected_service_name', 'Kinésithérapie');

        $kines = $em->getRepository(Kine::class)->findBy(['isActive' => true]);

        $professionals = [];
        foreach ($kines as $k) {
            $professionals[] = [
                'id'             => $k->getId(),
                'nom'            => $k->getNom(),
                'title'          => $k->getTitle(),
                'photoFilename'  => $k->getPhotoFilename(),
                'inPersonPrice'  => $k->getInPersonPrice(),
                'address'        => $k->getAddress(),
                'telephone'      => $k->getTelephone(),
                'experience'     => $k->getExperience(),
                'specialty'      => $k->getSpecialty(),
            ];
        }

        return $this->render('physio/choose1.html.twig', [  // ICI LE BON CHEMIN
            'selectedService'   => $serviceName,
            'selectedServiceId' => 'kine',
            'professionals'     => $professionals,
        ]);
    }
}