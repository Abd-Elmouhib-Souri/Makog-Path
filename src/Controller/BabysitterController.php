<?php

namespace App\Controller;

use App\Entity\Baby_sitters;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

class BabysitterController extends AbstractController
{
    #[Route('/service/babysitter', name: 'service_babysitter')]
    public function index(): Response
    {
        // Services data matching the template structure
        $services = [
            [
                'id' => 'after-school',
                'name' => 'After-School',
                'icon' => 'image 66.png',
                'description' => 'Professional supervision and activities after school hours',
                'index' => 1
            ],
            [
                'id' => 'special-needs',
                'name' => 'Special Needs',
                'icon' => 'image 67.png',
                'description' => 'Specialized support for children with specific needs',
                'index' => 2
            ],
            [
                'id' => 'overnight',
                'name' => 'Overnight',
                'icon' => 'image 71.png',
                'description' => 'Complete overnight care for parents\' peace of mind',
                'index' => 3
            ],
            [
                'id' => 'emergency',
                'name' => 'Emergency',
                'icon' => 'image 68.png',
                'description' => 'Immediate assistance available 24/7 for urgent situations',
                'index' => 4
            ],
            [
                'id' => 'holiday-weekend',
                'name' => 'HolidayWeekend',
                'icon' => 'image 69.png',
                'description' => 'Reliable childcare during weekends and school holidays',
                'index' => 5
            ],
            [
                'id' => 'educational',
                'name' => 'Educational',
                'icon' => 'image 70.png',
                'description' => 'Educational activities and learning support for skill development',
                'index' => 6
            ],
        ];

        return $this->render('babysitter/index.html.twig', [
            'services' => $services,
            'serviceName' => 'Babysitter', // Add default service name for the main page
        ]);
    }

    #[Route('/service/babysitter/select/{serviceId}', name: 'select_babysitter_service')]
    public function selectService(string $serviceId, SessionInterface $session): Response
    {
        // Store selected service in session
        $session->set('selected_service', $serviceId);
        
        // Format the service name from ID for display
        $serviceName = ucfirst(str_replace('-', ' ', $serviceId));
        $session->set('selected_service_name', $serviceName);
        
        // Find the icon for the selected service
        $icons = [
            'after-school' => 'image 66.png',
            'special-needs' => 'image 67.png',
            'overnight' => 'image 71.png',
            'emergency' => 'image 68.png',
            'holiday-weekend' => 'image 69.png',
            'educational' => 'image 70.png',
        ];
        
        $session->set('selected_service_icon', $icons[$serviceId] ?? 'default.png');
        
        // Add flash message for user feedback
        $this->addFlash('success', 'Service selected: ' . $serviceName);

        // Redirect to professionals page for the selected service
        return $this->redirectToRoute('babysitter_professionals', ['serviceId' => $serviceId]);
    }

    #[Route('/service/babysitter/professionals/{serviceId}', name: 'babysitter_professionals')]
    public function showProfessionals(string $serviceId, SessionInterface $session, EntityManagerInterface $entityManager): Response
    {
        // Get service name from session or generate it from the ID
        $serviceName = $session->get('selected_service_name', ucfirst(str_replace('-', ' ', $serviceId)));
        
        // Récupérer tous les baby-sitters depuis la base de données
        $babysitters = $entityManager->getRepository(Baby_sitters::class)->findAll();
        $professionals = [];

        // Préparer les données pour tous les baby-sitters
        foreach ($babysitters as $babysitter) {
            $professionals[] = [
                'id' => $babysitter->getId(),
                'name' => $babysitter->getNom(),
                'rating' => 4.5, // Valeur par défaut
                'experience' => '3 years', // Valeur par défaut
                'specialties' => [$serviceName], // Spécialité basée sur le service sélectionné
                'image' => 'default_babysitter.jpg', // Image par défaut
                'available' => true, // Valeur par défaut
                'reviews' => 20, // Valeur par défaut
                'bio' => 'Experienced babysitter with a passion for child care.', // Description par défaut
                'price' => 20, // Prix par défaut
                'formation_secourisme' => $babysitter->isFormationSecourisme() ? 'Yes' : 'No' // Ajout de l'information sur la formation
            ];
        }

        return $this->render('babysitter/professionals.html.twig', [
            'professionals' => $professionals,
            'serviceId' => $serviceId,
            'serviceName' => $serviceName
        ]);
    }
    
    #[Route('/service/babysitter/book/{professionalId}/{serviceId}', name: 'book_babysitter')]
    public function bookBabysitter(int $professionalId, string $serviceId): Response
    {
        // Here you would implement the booking logic
        // This is just a placeholder
        $this->addFlash('success', 'Booking request submitted successfully!');
        
        return $this->redirectToRoute('service_babysitter');
    }
    
    #[Route('/services', name: 'app_services')]
    public function services(): Response
    {
        // This route is for the "Back" button to return to main services page
        return $this->redirectToRoute('app_home');
    }
    
    #[Route('/professionals', name: 'app_professionals')]
    public function professionals(SessionInterface $session): Response
    {
        // Redirect to all professionals regardless of service
        // If a service was previously selected, use that as a filter
        $serviceId = $session->get('selected_service', 'all');
        return $this->redirectToRoute('babysitter_professionals', ['serviceId' => $serviceId]);
    }
}