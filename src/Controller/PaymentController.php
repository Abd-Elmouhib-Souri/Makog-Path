<?php




namespace App\Controller;

use App\Entity\Payment;
use App\Entity\Professional;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ProfessionalRepository;
use Stripe\Stripe;
use Stripe\PaymentMethod;
use Stripe\PaymentIntent;
use Stripe\Exception\ApiErrorException;
use Symfony\Component\HttpFoundation\JsonResponse;

final class PaymentController extends AbstractController
{
  #[Route('/payment', name: 'app_payment')]
public function index(Request $request, ProfessionalRepository $professionalRepository): Response
{
    $start = $request->query->get('start');
    $end = $request->query->get('end');
    $professionalId = $request->query->get('professionalId');

    $startDateTime = $endDateTime = null;
    $durationMinutes = null;
    $dateOnly = $timeOnly = null;

    $tariff = null;
    $tvaAmount = null;
    $total = null;

    try {
        $startDateTime = new \DateTime($start);
        $endDateTime = new \DateTime($end);

        // Separate date and time for display
        $dateOnly = $startDateTime->format('Y-m-d');
        $timeOnly = $startDateTime->format('H:i');

        // Duration in minutes
        $interval = $startDateTime->diff($endDateTime);
        $durationMinutes = ($interval->days * 24 * 60) + ($interval->h * 60) + $interval->i;
    } catch (\Exception $e) {
        // Optionally log or flash an error
    }

    $professional = $professionalRepository->find($professionalId);

    if ($professional && $durationMinutes !== null) {
        $pricePer30Min = floatval($professional->getOnlinePrice());
        $segments = ceil($durationMinutes / 30);
        $tariff = $segments * $pricePer30Min;

        $tvaRate = 0.19; // 19%
        $tvaAmount = $tariff * $tvaRate;
        $total = $tariff + $tvaAmount;
    }

    $data = [
        'date' => $dateOnly,
        'time' => $timeOnly,
        'duration' => $durationMinutes,
        'tariff' => $tariff,
        'tva' => $tvaAmount,
        'total' => $total,
        'name' => $request->query->get('name'),
        'family_name' => $request->query->get('family_name'),
        'phone' => $request->query->get('phone'),
        'email' => $request->query->get('email'),
        'cin' => $request->query->get('cin'),
        'professional' => $professional
    ];

    return $this->render('payment/index.html.twig', [
        'data' => $data,
    ]);
}

#[Route('/api/validate-card', name: 'api_validate_card', methods: ['POST'])]
public function validateCard(Request $request): JsonResponse
{
    Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

    $card = $request->request->all();

    try {
        // Create a payment method to validate card info
        $paymentMethod = PaymentMethod::create([
            'type' => 'card',
            'card' => [
                'number'    => $card['number'],
                'exp_month' => $card['exp_month'],
                'exp_year'  => $card['exp_year'],
                'cvc'       => $card['cvc'],
            ],
        ]);

        return $this->json(['valid' => true, 'payment_method_id' => $paymentMethod->id]);
    } catch (ApiErrorException $e) {
        return $this->json(['valid' => false, 'error' => $e->getMessage()], 400);
    }
}

 #[Route('/api/create-payment', name: 'api_create_payment', methods: ['POST'])]
    public function createPayment(Request $request, EntityManagerInterface $entityManager, ProfessionalRepository $professionalRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        try {
            // Create new Payment entity
            $payment = new Payment();
            
            // Set professional
            $professional = $professionalRepository->find($data['professionalId']);
            if (!$professional) {
                throw new \Exception('Professional not found');
            }
            $payment->setProfessional($professional);

            // Set customer details
            $payment->setCustomerName($data['name']);
            $payment->setCustomerFamilyName($data['family_name']);
            $payment->setCustomerPhone($data['phone']);
            $payment->setCustomerEmail($data['email']);
            $payment->setCustomerCin($data['cin']);

            // Set appointment details
            $appointmentDate = new \DateTime($data['date']);
            $appointmentTime = new \DateTime($data['time']);
            $payment->setAppointmentDate($appointmentDate);
            $payment->setAppointmentTime($appointmentTime);
            $payment->setDurationMinutes($data['duration']);

            // Set payment amounts
            $payment->setBaseTariff($data['tariff']);
            $payment->setTvaAmount($data['tva']);
            $payment->setTotalAmount($data['total']);

            // Set Stripe payment method ID if available
            if (isset($data['payment_method_id'])) {
                $payment->setPaymentMethodId($data['payment_method_id']);
            }

            // Save to database
            $entityManager->persist($payment);
            $entityManager->flush();

            return $this->json([
                'success' => true,
                'payment_id' => $payment->getId(),
                'message' => 'Payment record created successfully'
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

#[Route('/api/confirm-payment', name: 'api_confirm_payment', methods: ['POST'])]
public function confirmPayment(Request $request, EntityManagerInterface $entityManager): JsonResponse
{
    $data = json_decode($request->getContent(), true);
    $paymentId = $data['payment_id'] ?? null;
    $paymentMethodId = $data['payment_method_id'] ?? null;

    if (!$paymentId || !$paymentMethodId) {
        return $this->json(['success' => false, 'error' => 'Missing required parameters'], 400);
    }

    try {
        Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

        $payment = $entityManager->getRepository(Payment::class)->find($paymentId);
        if (!$payment) {
            throw new \Exception('Payment not found');
        }

        // Create PaymentIntent with the payment method
        $paymentIntent = PaymentIntent::create([
            'amount' => (int)($payment->getTotalAmount() * 100), // amount in cents
            'currency' => 'eur', // or your currency
            'payment_method' => $paymentMethodId,
            'confirm' => true,
            'return_url' => $this->generateUrl('app_payment_success', [], 0),
            'metadata' => [
                'payment_id' => $payment->getId(),
                'professional_id' => $payment->getProfessional()->getId()
            ]
        ]);

        // Update payment record with payment intent details
        $payment->setStripePaymentId($paymentIntent->id);
        $payment->setPaymentStatus($paymentIntent->status === 'succeeded' ? 'completed' : 'failed');
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'payment_intent' => $paymentIntent->id,
            'status' => $paymentIntent->status,
            'client_secret' => $paymentIntent->client_secret
        ]);

    } catch (ApiErrorException $e) {
        // Even if payment fails, we still save the payment record as failed
        if (isset($payment)) {
            $payment->setPaymentStatus('failed');
            $entityManager->flush();
        }
        
        return $this->json([
            'success' => false,
            'error' => $e->getMessage(),
            'payment_status' => 'failed',
            'payment_id' => $payment ? $payment->getId() : null
        ], 400);
    } catch (\Exception $e) {
        // Handle other exceptions similarly
        if (isset($payment)) {
            $payment->setPaymentStatus('failed');
            $entityManager->flush();
        }
        
        return $this->json([
            'success' => false,
            'error' => $e->getMessage(),
            'payment_status' => 'failed',
            'payment_id' => $payment ? $payment->getId() : null
        ], 400);
    }
}


}