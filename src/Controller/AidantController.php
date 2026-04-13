<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class AidantController extends AbstractController
{
    /**
     * Page principale : Liste des services Aidant
     */
    #[Route('/service/aidant/professionals/{serviceId}', name: 'service_aidant_professionals_compat')]
public function aidantProfessionalsCompat(string $serviceId): Response
{
    return $this->redirectToRoute('aidant_service', [
        'service_id' => $serviceId
    ]);
}
    #[Route('/aidant', name: 'app_aidant')]
    public function index(): Response
    {
        $services = $this->getAllServices();

        return $this->render('aidant/index.html.twig', [
            'services' => $services,
            'serviceName' => 'Aidant',
            'header_routes' => [
                'home' => 'app_home',
                'back' => 'app_services',
            ]
        ]);
    }

    /**
     * Sélection d'un service → redirection vers la liste des professionnels
     */
    #[Route('/aidant/services/{service_id}', name: 'aidant_service', requirements: ['service_id' => 'daily-living|transportation|recreational-activities|medical-support|social-assistance|elderly-care'])]
    public function selectService(string $service_id, SessionInterface $session): Response
    {
        $service = $this->getServiceDetails($service_id);

        if (!$service) {
            throw $this->createNotFoundException('Service non trouvé');
        }

        // Sauvegarde en session
        $session->set('selected_service', $service_id);
        $session->set('selected_service_name', $service['label']);
        $session->set('selected_service_icon', $service['icon']);

        $this->addFlash('success', 'Service sélectionné : ' . $service['label']);

        return $this->redirectToRoute('app_choose_professional_aidant', [
            'serviceId' => $service_id
        ]);
    }

    /**
     * Liste des professionnels filtrés par service
     */
    #[Route('/aidant/professionals', name: 'app_choose_professional_aidant')]
    public function chooseProfessional(Request $request, SessionInterface $session): Response
    {
        $serviceId = $request->query->get('serviceId') ?? $session->get('selected_service');
        $serviceName = $request->query->get('serviceName') ?? $session->get('selected_service_name');

        if (!$serviceId) {
            $this->addFlash('error', 'Veuillez d\'abord sélectionner un service');
            return $this->redirectToRoute('app_aidant');
        }

        // Récupérer les détails du service
        $service = $this->getServiceDetails($serviceId);
        if ($service) {
            $serviceName = $service['label'];
            $session->set('selected_service_name', $serviceName);
            $session->set('selected_service', $serviceId);
            $session->set('selected_service_icon', $service['icon']);
        }

        // Liste complète des professionnels
        $professionals = $this->getAllProfessionals();

        // Filtrer par service
        $filtered = array_filter($professionals, fn($p) => in_array($serviceId, $p['services']));

        return $this->render('aidant/choose.html.twig', [
            'professionals' => $filtered,
            'selectedService' => $serviceName,
            'selectedServiceId' => $serviceId,
            'header_routes' => [
                'home' => 'app_home',
                'back' => 'app_aidant',
            ]
        ]);
    }

    /**
     * Détails d'un professionnel
     */
    #[Route('/aidant/professional/{id}', name: 'aidant_professional_details')]
    public function professionalDetails(int $id, Request $request, SessionInterface $session): Response
    {
        $serviceId = $request->query->get('serviceId') ?? $session->get('selected_service');
        $serviceName = $request->query->get('serviceName') ?? $session->get('selected_service_name');

        $professional = $this->findProfessionalById($id);
        if (!$professional) {
            throw $this->createNotFoundException('Professionnel non trouvé');
        }

        return $this->render('aidant/professional_details.html.twig', [
            'professional' => $professional,
            'serviceName' => $serviceName,
            'serviceId' => $serviceId,
            'header_routes' => [
                'home' => 'app_home',
                'back' => 'app_choose_professional_aidant?serviceId=' . $serviceId,
            ]
        ]);
    }

    /**
     * Confirmation de réservation (simulation)
     */
    #[Route('/aidant/confirmation', name: 'aidant_confirmation')]
    public function confirmation(SessionInterface $session): Response
    {
        $serviceId = $session->get('selected_service');
        $professionalId = $session->get('selected_professional');

        if (!$serviceId || !$professionalId) {
            $this->addFlash('error', 'Aucune réservation en cours');
            return $this->redirectToRoute('app_aidant');
        }

        $service = $this->getServiceDetails($serviceId);
        $professional = $this->findProfessionalById($professionalId);

        return $this->render('aidant/confirmation.html.twig', [
            'service' => $service,
            'professional' => $professional,
            'header_routes' => [
                'home' => 'app_home',
                'back' => 'app_aidant',
            ]
        ]);
    }

    // ===================================================================
    // DONNÉES PRIVÉES (comme dans NurseController)
    // ===================================================================

    private function getAllServices(): array
    {
        return [
            'daily-living' => [
                'icon' => 'image (1).png',
                'label' => 'Aide à la vie quotidienne',
                'route' => 'aidant_service',
                'service_id' => 'daily-living'
            ],
            'transportation' => [
                'icon' => 'image 33.png',
                'label' => 'Accompagnement transport',
                'route' => 'aidant_service',
                'service_id' => 'transportation'
            ],
            'recreational-activities' => [
                'icon' => 'image (3).png',
                'label' => 'Activités récréatives',
                'route' => 'aidant_service',
                'service_id' => 'recreational-activities'
            ],
            'medical-support' => [
                'icon' => 'image 34.png',
                'label' => 'Soutien médical',
                'route' => 'aidant_service',
                'service_id' => 'medical-support'
            ],
            'social-assistance' => [
                'icon' => 'images.png',
                'label' => 'Aide sociale',
                'route' => 'aidant_service',
                'service_id' => 'social-assistance'
            ],
            'elderly-care' => [
                'icon' => 'download.jpg',
                'label' => 'Accompagnement personnes âgées',
                'route' => 'aidant_service',
                'service_id' => 'elderly-care'
            ],
        ];
    }

    private function getServiceDetails(string $serviceId): ?array
    {
        $services = [
            'daily-living' => ['icon' => 'image (1).png', 'label' => 'Aide à la vie quotidienne'],
            'transportation' => ['icon' => 'image 33.png', 'label' => 'Accompagnement transport'],
            'recreational-activities' => ['icon' => 'image (3).png', 'label' => 'Activités récréatives'],
            'medical-support' => ['icon' => 'image 34.png', 'label' => 'Soutien médical'],
            'social-assistance' => ['icon' => 'images.png', 'label' => 'Aide sociale'],
            'elderly-care' => ['icon' => 'download.jpg', 'label' => 'Accompagnement personnes âgées'],
        ];

        return $services[$serviceId] ?? null;
    }

    private function getAllProfessionals(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Dr. Sarah Johnson',
                'speciality' => 'Spécialiste en gériatrie',
                'rating' => 4.9,
                'experience' => '12 ans',
                'photo' => 'sarah.jpg',
                'services' => ['daily-living', 'medical-support', 'elderly-care']
            ],
            [
                'id' => 2,
                'name' => 'Michael Rodriguez',
                'speciality' => 'Assistant en rééducation',
                'rating' => 4.7,
                'experience' => '8 ans',
                'photo' => 'michael.jpg',
                'services' => ['recreational-activities', 'transportation', 'daily-living']
            ],
            [
                'id' => 3,
                'name' => 'Emily Chen',
                'speciality' => 'Infirmière diplômée',
                'rating' => 4.8,
                'experience' => '10 ans',
                'photo' => 'emily.jpg',
                'services' => ['medical-support', 'elderly-care', 'daily-living']
            ],
            [
                'id' => 4,
                'name' => 'James Wilson',
                'speciality' => 'Coordinateur social',
                'rating' => 4.6,
                'experience' => '7 ans',
                'photo' => 'james.jpg',
                'services' => ['social-assistance', 'recreational-activities']
            ],
            [
                'id' => 5,
                'name' => 'Maria Garcia',
                'speciality' => 'Aide-soignante certifiée',
                'rating' => 4.9,
                'experience' => '9 ans',
                'photo' => 'maria.jpg',
                'services' => ['elderly-care', 'daily-living', 'medical-support']
            ],
            [
                'id' => 6,
                'name' => 'Robert Taylor',
                'speciality' => 'Chauffeur médical',
                'rating' => 4.5,
                'experience' => '6 ans',
                'photo' => 'robert.jpg',
                'services' => ['transportation', 'recreational-activities']
            ],
        ];
    }

    private function findProfessionalById(int $id): ?array
    {
        return array_values(array_filter($this->getAllProfessionals(), fn($p) => $p['id'] === $id))[0] ?? null;
    }
}