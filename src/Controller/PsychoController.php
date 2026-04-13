<?php

namespace App\Controller;

use App\Entity\Psychologues;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

class PsychoController extends AbstractController
{
    #[Route('/psycho', name: 'app_psycho')]
    public function index(): Response
    {
        $services = $this->getServices();

        return $this->render('psycho/index.html.twig', [
            'services' => $services,
            'header_routes' => [
                'home' => 'app_home',
                'back' => 'app_psycho',
                'professionals' => 'app_psycho_professionals'
            ]
        ]);
    }

    #[Route('/service/psychologist', name: 'app_service_psychologist')]
    public function psychologyServices(): Response
    {
        return $this->render('psycho/index.html.twig', [
            'services' => $this->getServices()
        ]);
    }

    #[Route('/psycho/service/{serviceId}', name: 'psycho_service')]
    public function serviceDetails(string $serviceId): Response
    {
        $services = $this->getServices();
        $selectedService = null;

        foreach ($services as $service) {
            if ($service['id'] === $serviceId) {
                $selectedService = $service;
                break;
            }
        }

        if (!$selectedService) {
            throw $this->createNotFoundException('Service not found');
        }

        return $this->render('psycho/service_details.html.twig', [
            'service' => $selectedService
        ]);
    }

    #[Route('/psycho/select/{serviceId}', name: 'select_psycho_service')]
    public function selectService(string $serviceId, SessionInterface $session): Response
    {
        $services = $this->getServices();
        $selectedService = null;

        foreach ($services as $service) {
            if ($service['id'] === $serviceId) {
                $selectedService = $service;
                break;
            }
        }

        if (!$selectedService) {
            $this->addFlash('error', 'Service not found');
            return $this->redirectToRoute('app_psycho');
        }

        // Stocker les données dans la session
        $session->set('selected_service', $serviceId);
        $session->set('selected_service_name', $selectedService['label']);
        $session->set('selected_service_icon', $selectedService['icon'] ?? 'default.png');

        $this->addFlash('success', 'Service selected: ' . $selectedService['label']);

        return $this->redirectToRoute('app_psycho_professionals', ['serviceId' => $serviceId]);
    }

    #[Route('/service/psycho/professionals/{serviceId}', name: 'app_psycho_professionals')]
    public function chooseProfessional(
        string $serviceId,
        Request $request,
        SessionInterface $session,
        EntityManagerInterface $entityManager
    ): Response {
        $services = $this->getServices();
        $selectedService = null;

        foreach ($services as $service) {
            if ($service['id'] === $serviceId) {
                $selectedService = $service;
                break;
            }
        }

        if (!$selectedService) {
            throw $this->createNotFoundException('Service not found');
        }

        // Récupérer les psychologues depuis la base de données
        $psychologues = $entityManager->getRepository(Psychologues::class)->findAll();
        $professionals = [];

        foreach ($psychologues as $psychologue) {
            $professionals[] = [
                'id' => $psychologue->getId(),
                'name' => $psychologue->getNom(),
                'speciality' => 'Psychologist',
                'specialties' => [$selectedService['label']],
                'experience'     => $psychologue->getExperience() ?: 'Non renseignée',
                'rating' => 4.5,
                'photoFilename' => $psychologue->getPhotoFilename(), // VRAIE PHOTO
                'inPersonPrice' => $psychologue->getInPersonPrice(), // VRAI PRIX
                'onlinePrice' => $psychologue->getOnlinePrice(),
                'service_id' => $serviceId,
                'address' => $psychologue->getAddress(),
                'telephone' => $psychologue->getTelephone() ?: 'Non renseigné',
                'email' => $psychologue->getEmail() ?: 'Non renseigné',
            ];
        }

        $savedProfessionals = $this->getSavedProfessionals($session);
        $profileData = $request->getSession()->get('profile');

        return $this->render('psycho/choose3.html.twig', [
            'selectedService' => $session->get('selected_service_name', $selectedService['label']),
            'selectedServiceId' => $serviceId,
            'professionals' => $professionals,
            'savedProfessionals' => $savedProfessionals,
            'profile' => $profileData,
            'services' => $services,
        ]);
    }

    #[Route('/select-professional/{serviceId}/{professionalId}', name: 'select_professional')]
    public function selectProfessional(string $serviceId, int $professionalId): Response
    {
        $professionals = $this->getProfessionals($serviceId);
        $selectedProfessional = null;

        foreach ($professionals as $professional) {
            if ($professional['id'] == $professionalId) {
                $selectedProfessional = $professional;
                break;
            }
        }

        if (!$selectedProfessional) {
            throw $this->createNotFoundException('Professional not found');
        }

        return $this->redirectToRoute('app_confirmation', [
            'serviceId' => $serviceId,
            'professionalId' => $professionalId
        ]);
    }

    #[Route('/save-professional/{professionalId}', name: 'save_professional', methods: ['POST'])]
    public function saveProfessional(int $professionalId, Request $request, SessionInterface $session): JsonResponse
    {
        $allProfessionals = $this->getAllProfessionals();
        $professionalToSave = null;

        foreach ($allProfessionals as $professional) {
            if ($professional['id'] == $professionalId) {
                $professionalToSave = $professional;
                break;
            }
        }

        if (!$professionalToSave) {
            return new JsonResponse(['status' => 'error', 'message' => 'Professional not found'], 404);
        }

        $savedProfessionals = $session->get('savedProfessionals', []);

        $alreadySaved = false;
        foreach ($savedProfessionals as $saved) {
            if ($saved['id'] == $professionalId) {
                $alreadySaved = true;
                break;
            }
        }

        if (!$alreadySaved) {
            $savedProfessionals[] = $professionalToSave;
            $session->set('savedProfessionals', $savedProfessionals);
            return new JsonResponse(['status' => 'success', 'message' => 'Professional saved successfully']);
        }

        return new JsonResponse(['status' => 'info', 'message' => 'Professional already saved']);
    }

    #[Route('/remove-saved-professional/{professionalId}', name: 'remove_saved_professional', methods: ['POST'])]
    public function removeSavedProfessional(int $professionalId, SessionInterface $session): JsonResponse
    {
        $savedProfessionals = $session->get('savedProfessionals', []);
        
        $updatedSavedProfessionals = array_filter($savedProfessionals, function($prof) use ($professionalId) {
            return $prof['id'] != $professionalId;
        });
        
        $session->set('savedProfessionals', $updatedSavedProfessionals);
        
        return new JsonResponse(['status' => 'success', 'message' => 'Professional removed from saved list']);
    }

    #[Route('/saved-professionals', name: 'app_saved_professionals')]
    public function savedProfessionals(SessionInterface $session): Response
    {
        $savedProfessionals = $session->get('savedProfessionals', []);
        
        return $this->render('psycho/saved_professionals.html.twig', [
            'savedProfessionals' => $savedProfessionals,
            'header_routes' => [
                'home' => 'app_home',
                'back' => 'app_psycho',
            ]
        ]);
    }

    // =================================================================
    // PRIVATE METHODS
    // =================================================================

    private function getServices(): array
    {
        return [
            [
                'id' => 'consultation',
                'icon' => 'image 38.png',
                'label' => 'Psychological Consultation and Support',
                'route' => 'psycho_service',
                'description' => 'Professional guidance and support for managing emotional challenges, personal growth, and mental health concerns.'
            ],
            [
                'id' => 'work-stress',
                'icon' => 'image 39.png',
                'label' => 'Work Psychology and Stress Management',
                'route' => 'psycho_service',
                'description' => 'Specialized support for workplace stress, burnout prevention, and career development.'
            ],
            [
                'id' => 'psychotherapy',
                'icon' => 'image 35.png',
                'label' => 'Psychotherapy',
                'route' => 'psycho_service',
                'description' => 'Evidence-based therapeutic approaches to address depression, anxiety, trauma, and other psychological conditions.'
            ],
            [
                'id' => 'school',
                'icon' => 'image 36.png',
                'label' => 'School Psychology and Education',
                'route' => 'psycho_service',
                'description' => 'Specialized support for students, parents and educators addressing learning challenges and educational development.'
            ],
            [
                'id' => 'emergency',
                'icon' => 'image 53.png',
                'label' => 'Emergency Psychology',
                'route' => 'psycho_service',
                'description' => 'Immediate psychological first aid and crisis intervention for trauma, loss, and acute psychological distress.'
            ],
            [
                'id' => 'assessments',
                'icon' => 'image 52.png',
                'label' => 'Neuropsychological Assessments',
                'route' => 'psycho_service',
                'description' => 'Comprehensive evaluation of cognitive functions, memory, attention, and other brain-related abilities.'
            ],
            [
                'id' => 'counseling',
                'icon' => 'image 54.png',
                'label' => 'Couple and Family Counseling',
                'route' => 'psycho_service',
                'description' => 'Therapeutic support for improving communication, resolving conflicts, and strengthening relationships.'
            ],
            [
                'id' => 'child',
                'icon' => '189851059-children-psychology-icon.jpg',
                'label' => 'Child Psychology',
                'route' => 'psycho_service',
                'description' => 'Specialized care for children\'s emotional and behavioral development, addressing anxiety and developmental concerns.'
            ],
            [
                'id' => 'addiction',
                'icon' => 'image 55.png',
                'label' => 'Addiction Counseling',
                'route' => 'psycho_service',
                'description' => 'Supportive treatment for substance use disorders and behavioral addictions.'
            ]
        ];
    }

    private function getServiceName(string $serviceId): string
    {
        $services = $this->getServices();
        foreach ($services as $service) {
            if ($service['id'] === $serviceId) {
                return $service['label'];
            }
        }
        return 'Unknown Service';
    }

    private function getAllProfessionals(): array
    {
        // À implémenter si besoin pour sauvegarde
        return [];
    }

    private function getProfessionals(string $serviceId): array
    {
        // À implémenter si besoin pour sélection directe
        return [];
    }

    private function getSavedProfessionals(SessionInterface $session): array
    {
        return $session->get('savedProfessionals', []);
    }
}