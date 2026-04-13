<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\ReservationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

class ReservationController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly SessionInterface $session
    ) {}

    #[Route('/reservation', name: 'app_reservation_index', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        // Save professional name from query (if coming from professionals page)
        $professionalName = $request->query->get('professionalName', '');
        if ($professionalName) {
            $this->session->set('selected_professional_name', $professionalName);
        }

        $reservation = new Reservation();

        // Service from session (your existing logic)
        $selectedService = $this->session->get('selected_service', '');
        if ($selectedService) {
            $reservation->setServiceName($selectedService);
        }

        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        // Extra validation: selectedDate (coming from <input type="date">, not a Symfony field)
        $selectedDate = $request->request->get('selectedDate');
        if ($form->isSubmitted()) {
            if (!$selectedDate) {
                $form->addError(new FormError('Veuillez sélectionner une date de réservation.'));
            } else {
                try {
                    $reservation->setSelectedDate(new \DateTime($selectedDate));
                } catch (\Exception) {
                    $form->addError(new FormError('Date de réservation invalide.'));
                }
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $reservationId = uniqid('RES_');

            $this->session->set('reservation_data', [
                'reservationId' => $reservationId,
                'name' => $reservation->getName(),
                'familyName' => $reservation->getFamilyName(),
                'cin' => $reservation->getCin(),
                'phone' => $reservation->getCountryCode() . $reservation->getPhone(),
                'email' => $reservation->getEmail(),
                'selectedDate' => $selectedDate,
                'serviceName' => $reservation->getServiceName(),
                'professionalName' => $this->session->get('selected_professional_name', ''),
                'timeSlot' => $request->request->get('timeSlot', ''),
            ]);

            $this->entityManager->persist($reservation);
            $this->entityManager->flush();

            return $this->redirectToRoute('app_reservation_confirmation', ['reservationId' => $reservationId]);
        }

        return $this->render('reservation/index.html.twig', [
            'form' => $form->createView(),
            'selectedService' => $selectedService,
        ]);
    }

    #[Route('/reservation/confirmation/{reservationId}', name: 'app_reservation_confirmation', methods: ['GET'])]
    public function confirmation(string $reservationId): Response
    {
        $reservationData = $this->session->get('reservation_data', []);

        if (!$reservationData || ($reservationData['reservationId'] ?? '') !== $reservationId) {
            $this->addFlash('error', 'Invalid reservation ID.');
            return $this->redirectToRoute('app_home');
        }

        // Optionally remove after showing
        $this->session->remove('reservation_data');

        return $this->render('reservation/confirmation.html.twig', [
            'reservationId' => $reservationId,
            'name' => $reservationData['name'] ?? '',
            'familyName' => $reservationData['familyName'] ?? '',
            'cin' => $reservationData['cin'] ?? '',
            'phone' => $reservationData['phone'] ?? '',
            'email' => $reservationData['email'] ?? '',
            'selectedDate' => $reservationData['selectedDate'] ?? '',
            'serviceName' => $reservationData['serviceName'] ?? '',
            'professionalName' => $reservationData['professionalName'] ?? '',
            'timeSlot' => $reservationData['timeSlot'] ?? '',
        ]);
    }
}