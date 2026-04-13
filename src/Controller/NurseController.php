<?php

namespace App\Controller;

use App\Entity\Infirmier;
use App\Entity\Professional;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

class NurseController extends AbstractController
{
    #[Route('/nurse', name: 'app_nurse')]
    public function index(): Response
    {
        $services = $this->getAllServicesWithDetails();

        return $this->render('nurse/index.html.twig', [
            'services' => $services,
            'serviceName' => 'Nurse',
            'header_routes' => [
                'home' => 'app_home',
                'back' => 'app_services',
                'professionals' => 'app_choose_professional1'
            ]
        ]);
    }

    #[Route('/nurse/{service_id}', name: 'nurse_service', requirements: ['service_id' => 'medication|vital-signs|chronic-disease|hygiene|medical-tests|iv-therapy'])]
    public function service(string $service_id, SessionInterface $session): Response
    {
        $service = $this->getServiceDetails($service_id);

        if (!$service) {
            throw $this->createNotFoundException('Service not found');
        }

        $session->set('selected_service', $service_id);
        $session->set('selected_service_name', $service['label']);
        $session->set('selected_service_icon', $service['icon']);

        $this->addFlash('success', 'Service selected: ' . $service['label']);

        return $this->redirectToRoute('app_choose_professional1', ['serviceId' => $service_id]);
    }

    #[Route('/nurse/choose', name: 'app_choose_professional1')]
    public function chooseProfessional(Request $request, SessionInterface $session, EntityManagerInterface $entityManager): Response
    {
        $serviceId = $request->query->get('serviceId') ?? $session->get('selected_service');
        $serviceName = $request->query->get('serviceName') ?? $session->get('selected_service_name');

        if (!$serviceId && !$serviceName) {
            $this->addFlash('error', 'Please select a service first');
            return $this->redirectToRoute('app_nurse');
        }

        if ($serviceId) {
            $service = $this->getServiceDetails($serviceId);
            if ($service) {
                $serviceName = $service['label'];
                $session->set('selected_service_name', $serviceName);
                $session->set('selected_service', $serviceId);
                $session->set('selected_service_icon', $service['icon']);
            }
        } else if ($serviceName) {
            $serviceId = $this->getServiceIdByName($serviceName);
        }

        // Récupérer tous les infirmiers sans condition
        $infirmiers = $entityManager->getRepository(Infirmier::class)->findAll();
        $professionalData = [];

        // Préparer les données pour tous les infirmiers
        foreach ($infirmiers as $infirmier) {
            $professionalData[] = [
                'id' => $infirmier->getId(),
                'name' => $infirmier->getNom(),
                'role' => 'Registered Nurse',
                'specialization' => 'N/A', // Spécialité non définie si pas liée à Professional
                'rating' => 4.5,
                'image' => 'default.jpg', // Image par défaut, à ajuster si nécessaire
                'description' => 'Experienced nurse',
                'specialties' => [], // Pas de spécialités sans lien avec Professional
                'price' => '30', // Valeur par défaut
                'experience' => $infirmier->getExperience(),
            ];
        }

        return $this->render('nurse/choose2.html.twig', [
            'selectedService' => $serviceName,
            'serviceId' => $serviceId,
            'professionals' => $professionalData,
            'header_routes' => [
                'home' => 'app_home',
                'back' => 'app_nurse',
                'professionals' => 'app_choose_professional1'
            ]
        ]);
    }

    #[Route('/nurse/professional/{id}', name: 'app_professional_details')]
    public function professionalDetails(int $id, Request $request, SessionInterface $session, EntityManagerInterface $entityManager): Response
    {
        $serviceId = $request->query->get('serviceId') ?? $session->get('selected_service');
        $serviceName = $request->query->get('serviceName') ?? $session->get('selected_service_name');

        $infirmier = $entityManager->getRepository(Infirmier::class)->find($id);
        if (!$infirmier) {
            throw $this->createNotFoundException('Professional not found');
        }

        return $this->render('nurse/professional_details.html.twig', [
            'professional' => [
                'id' => $infirmier->getId(),
                'name' => $infirmier->getNom(),
                'role' => 'Registered Nurse',
                'specialization' => 'N/A',
                'rating' => 4.5,
                'image' => 'default.jpg',
                'description' => 'Experienced nurse',
                'specialties' => [],
                'price' => '30',
                'experience' => $infirmier->getExperience(),
            ],
            'serviceName' => $serviceName,
            'serviceId' => $serviceId,
            'header_routes' => [
                'home' => 'app_home',
                'back' => 'app_choose_professional1?serviceId=' . ($serviceId ?? ''),
                'professionals' => 'app_choose_professional1'
            ]
        ]);
    }

    private function getAllServicesWithDetails(): array
    {
        $baseServices = [
            ['icon' => 'image 56.png', 'label' => 'Medication Administration', 'route' => 'nurse_service', 'service_id' => 'medication'],
            ['icon' => 'image 58.png', 'label' => 'Vital Signs Monitoring', 'route' => 'nurse_service', 'service_id' => 'vital-signs'],
            ['icon' => 'image 60.png', 'label' => 'Chronic Disease Management', 'route' => 'nurse_service', 'service_id' => 'chronic-disease'],
            ['icon' => 'image 61.png', 'label' => 'Personal Hygiene and Comfort', 'route' => 'nurse_service', 'service_id' => 'hygiene'],
            ['icon' => 'image 64.png', 'label' => 'Medical Tests and Sampling', 'route' => 'nurse_service', 'service_id' => 'medical-tests'],
            ['icon' => 'image 65.png', 'label' => 'Home Intravenous Therapy', 'route' => 'nurse_service', 'service_id' => 'iv-therapy'],
        ];

        $serviceDetails = [
            'medication' => ['description' => 'Professional support with medication schedules...'],
            'vital-signs' => ['description' => 'Regular tracking of blood pressure...'],
            'chronic-disease' => ['description' => 'Comprehensive care for conditions...'],
            'hygiene' => ['description' => 'Dignified assistance with bathing...'],
            'medical-tests' => ['description' => 'Convenient in-home collection...'],
            'iv-therapy' => ['description' => 'Professional administration of IV...'],
        ];

        return array_map(function ($service) use ($serviceDetails) {
            $service['description'] = $serviceDetails[$service['service_id']]['description'] ?? 'No description available';
            return $service;
        }, $baseServices);
    }

    private function getServiceDetails(string $serviceId): ?array
    {
        $services = [
            'medication' => ['icon' => 'image 56.png', 'label' => 'Medication Administration', 'description' => 'Professional support with medication schedules...', 'details' => ['Ensuring proper dosage...', 'Monitoring for interactions...', 'Providing education...', 'Setting up systems...', 'Coordinating with pharmacies...']],
            'vital-signs' => ['icon' => 'image 58.png', 'label' => 'Vital Signs Monitoring', 'description' => 'Regular tracking of blood pressure...', 'details' => ['Regular monitoring...', 'Oxygen saturation...', 'Weight tracking...', 'Reporting changes...', 'Early intervention...']],
            'chronic-disease' => ['icon' => 'image 60.png', 'label' => 'Chronic Disease Management', 'description' => 'Comprehensive care for conditions...', 'details' => ['Diabetes care...', 'Heart failure management...', 'COPD support...', 'Kidney disease monitoring...', 'Coordination with specialists...']],
            'hygiene' => ['icon' => 'image 61.png', 'label' => 'Personal Hygiene and Comfort', 'description' => 'Dignified assistance with bathing...', 'details' => ['Assistance with bathing...', 'Hair care...', 'Oral hygiene...', 'Skin care...', 'Comfort measures...']],
            'medical-tests' => ['icon' => 'image 64.png', 'label' => 'Medical Tests and Sampling', 'description' => 'Convenient in-home collection...', 'details' => ['Blood sample collection...', 'Urine and stool...', 'Blood glucose testing...', 'Wound culture...', 'Coordination with labs...']],
            'iv-therapy' => ['icon' => 'image 65.png', 'label' => 'Home Intravenous Therapy', 'description' => 'Professional administration of IV...', 'details' => ['Administration of IV antibiotics...', 'Hydration therapy...', 'Peripheral IV insertion...', 'Central line care...', 'Patient education...']],
        ];

        return $services[$serviceId] ?? null;
    }

    private function getServiceIdByName(string $serviceName): ?string
    {
        $services = $this->getAllServicesWithDetails();
        foreach ($services as $service) {
            if ($service['label'] === $serviceName) {
                return $service['service_id'];
            }
        }
        return null;
    }
}