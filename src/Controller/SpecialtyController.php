<?php
// src/Controller/SpecialtyController.php

namespace App\Controller;

use App\Repository\PsychologuesRepository;
use App\Repository\KineRepository;
use App\Repository\InfirmierRepository;
use App\Repository\Baby_sittersRepository;
use App\Repository\Dames_accompagnementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/specialty')]
class SpecialtyController extends AbstractController
{
    #[Route('/psychologues', name: 'specialty_psychologues')]
    public function psychologues(PsychologuesRepository $repo): Response
    {
        $profiles = $repo->findAllOrderedByIdDesc();

        return $this->render('specialty/list.html.twig', [
            'profiles'  => $profiles,
            'specialty' => 'psychologues',
            'title'     => 'Psychologues',
            'icon'      => 'fa-brain'
        ]);
    }

    #[Route('/kine', name: 'specialty_kine')]
    public function kine(KineRepository $repo): Response
    {
        $profiles = $repo->findAllOrderedByIdDesc();
        return $this->render('specialty/list.html.twig', [
            'profiles'  => $profiles,
            'specialty' => 'kine',
            'title'     => 'Kinésithérapeutes',
            'icon'      => 'fa-dumbbell'
        ]);
    }

    #[Route('/infirmier', name: 'specialty_infirmier')]
    public function infirmier(InfirmierRepository $repo): Response
    {
        $profiles = $repo->findAllOrderedByIdDesc();
        return $this->render('specialty/list.html.twig', [
            'profiles'  => $profiles,
            'specialty' => 'infirmier',
            'title'     => 'Infirmiers & Infirmières',
            'icon'      => 'fa-stethoscope'
        ]);
    }

    #[Route('/baby-sitter', name: 'specialty_babysitter')]
    public function babySitter(Baby_sittersRepository $repo): Response
    {
        $profiles = $repo->findAllOrderedByIdDesc();
        return $this->render('specialty/list.html.twig', [
            'profiles'  => $profiles,
            'specialty' => 'baby_sitter',
            'title'     => 'Baby-sitters',
            'icon'      => 'fa-baby'
        ]);
    }

    #[Route('/dames-accompagnement', name: 'specialty_dames')]
    public function damesAccompagnement(Dames_accompagnementRepository $repo): Response
    {
        $profiles = $repo->findAllOrderedByIdDesc();
        return $this->render('specialty/list.html.twig', [
            'profiles'  => $profiles,
            'specialty' => 'dames_accompagnement',
            'title'     => 'Dames d\'accompagnement',
            'icon'      => 'fa-female'
        ]);
    }
}