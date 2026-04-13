<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Doctrine\ORM\EntityManagerInterface;

class BookingController extends AbstractController
{
    private $entityManager;
    private $session;

    public function __construct(EntityManagerInterface $entityManager, SessionInterface $session)
    {
        $this->entityManager = $entityManager;
        $this->session = $session;
    }

    public function index(Request $request): Response
    {
        $form = $this->createForm(ReservationType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $reservationId = uniqid('RES_');
            $this->session->set('reservation_data', [
                'reservationId' => $reservationId,
                'name' => $data['name'],
                'familyName' => $data['familyName'],
                'cin' => $data['cin'],
                'phone' => $data['fullPhone'],
                'email' => $data['email'],
                'selectedDate' => $request->request->get('selectedDate'),
            ]);

            return $this->redirectToRoute('app_calendar_view', ['reservationId' => $reservationId]);
        }

        return $this->render('reservation/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    public function view(Request $request): Response
    {
        // Retrieve data from session (set during reservation)
        $reservationData = $this->session->get('reservation_data', []);

        $reservationId = $reservationData['reservationId'] ?? $request->query->get('reservationId');
        $name = $reservationData['name'] ?? $request->query->get('name', '');
        $familyName = $reservationData['familyName'] ?? $request->query->get('family_name', '');
        $cin = $reservationData['cin'] ?? $request->query->get('cin', '');
        $phone = $reservationData['phone'] ?? $request->query->get('phone', '');
        $email = $reservationData['email'] ?? $request->query->get('email', '');
        $selectedDate = $reservationData['selectedDate'] ?? $request->query->get('selectedDate', '');

        // Clear session data after retrieval
        $this->session->remove('reservation_data');

        return $this->render('booking/new.html.twig', [
            'reservationId' => $reservationId,
            'name' => $name,
            'familyName' => $familyName,
            'cin' => $cin,
            'phone' => $phone,
            'email' => $email,
            'selectedDate' => $selectedDate,
        ]);
    }
}