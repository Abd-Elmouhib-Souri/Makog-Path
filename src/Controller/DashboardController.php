<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Payment;
use App\Entity\Professional;
use DateTime;
use Psr\Log\LoggerInterface;

class DashboardController extends AbstractController
{
    private LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $now = new DateTime();
        $currentMonthStart = new DateTime('first day of this month');
        $lastMonthStart = new DateTime('first day of last month');
        $lastMonthEnd = new DateTime('last day of last month');

        // Total Appointments
        $totalAppointments = $this->getTotalCount(
            $entityManager->getRepository(Payment::class),
            null,
            null
        );

        $lastMonthAppointments = $this->getTotalCount(
            $entityManager->getRepository(Payment::class),
            $lastMonthStart,
            $lastMonthEnd
        );

        $appointmentsChange = $this->calculatePercentageChange(
            $lastMonthAppointments,
            $totalAppointments - $lastMonthAppointments
        );

        // Active Professionals
        $activeProfessionals = $this->getTotalCount(
            $entityManager->getRepository(Professional::class),
            null,
            null
        );

        $lastMonthProfessionals = $this->getTotalCount(
            $entityManager->getRepository(Professional::class),
            null,
            $lastMonthEnd
        );

        $professionalsChange = $this->calculatePercentageChange(
            $lastMonthProfessionals,
            $activeProfessionals - $lastMonthProfessionals
        );

        // Pending Payments
        $pendingPayments = $this->getTotalCount(
            $entityManager->getRepository(Payment::class),
            null,
            null,
            ['paymentStatus' => 'pending']
        );

        $lastMonthPending = $this->getTotalCount(
            $entityManager->getRepository(Payment::class),
            $lastMonthStart,
            $lastMonthEnd,
            ['paymentStatus' => 'pending']
        );

        $pendingChange = $this->calculatePercentageChange(
            $lastMonthPending,
            $pendingPayments - $lastMonthPending
        );

        // Total Revenue
        $totalRevenue = $this->getSumAmount(
            $entityManager->getRepository(Payment::class),
            null,
            null,
            ['paymentStatus' => 'completed']
        );

        $lastMonthRevenue = $this->getSumAmount(
            $entityManager->getRepository(Payment::class),
            $lastMonthStart,
            $lastMonthEnd,
            ['paymentStatus' => 'completed']
        );

        $revenueChange = $this->calculatePercentageChange(
            $lastMonthRevenue,
            $totalRevenue - $lastMonthRevenue
        );

        // Recent appointments
        $recentAppointments = $entityManager->getRepository(Payment::class)
            ->createQueryBuilder('p')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();

        return $this->render('dashboard/index.html.twig', [
            'totalAppointments' => $totalAppointments,
            'appointmentsChange' => $appointmentsChange,
            'activeProfessionals' => $activeProfessionals,
            'professionalsChange' => $professionalsChange,
            'pendingPayments' => $pendingPayments,
            'pendingChange' => $pendingChange,
            'totalRevenue' => $totalRevenue,
            'revenueChange' => $revenueChange,
            'recentAppointments' => $recentAppointments,
            'specialtyData' => $this->getAppointmentsBySpecialty($entityManager),
            'incomeTrendData' => $this->getMonthlyIncomeTrend($entityManager),
        ]);
    }

    private function getTotalCount($repository, ?DateTime $startDate = null, ?DateTime $endDate = null, array $criteria = []): int
    {
        $qb = $repository->createQueryBuilder('e')
            ->select('COUNT(e.id)');

        if ($startDate) {
            $qb->andWhere('e.createdAt >= :startDate')
                ->setParameter('startDate', $startDate);
        }

        if ($endDate) {
            $qb->andWhere('e.createdAt <= :endDate')
                ->setParameter('endDate', $endDate);
        }

        foreach ($criteria as $field => $value) {
            $qb->andWhere("e.$field = :$field")
                ->setParameter($field, $value);
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    private function getSumAmount($repository, ?DateTime $startDate = null, ?DateTime $endDate = null, array $criteria = []): float
    {
        $qb = $repository->createQueryBuilder('e')
            ->select('SUM(e.totalAmount)');

        if ($startDate) {
            $qb->andWhere('e.createdAt >= :startDate')
                ->setParameter('startDate', $startDate);
        }

        if ($endDate) {
            $qb->andWhere('e.createdAt <= :endDate')
                ->setParameter('endDate', $endDate);
        }

        foreach ($criteria as $field => $value) {
            $qb->andWhere("e.$field = :$field")
                ->setParameter($field, $value);
        }

        $result = $qb->getQuery()->getSingleScalarResult();
        return $result ? (float)$result : 0.0;
    }

    private function calculatePercentageChange($previousValue, $difference): array
    {
        if ($previousValue == 0) {
            return [
                'percentage' => 0,
                'direction' => 'neutral',
                'difference' => $difference
            ];
        }

        $percentage = ($difference / $previousValue) * 100;

        return [
            'percentage' => abs(round($percentage, 1)),
            'direction' => $difference >= 0 ? 'up' : 'down',
            'difference' => $difference
        ];
    }

    private function getAppointmentsBySpecialty(EntityManagerInterface $em): array
    {
        $query = $em->createQuery('
            SELECT p.specialties as specialty, COUNT(pay.id) as count
            FROM App\Entity\Payment pay
            JOIN pay.professional p
            GROUP BY p.specialties
        ');

        $result = $query->getResult();

        $data = [];
        foreach ($result as $row) {
            $specialties = $row['specialty'];
            
            if (is_string($specialties)) {
                try {
                    $specialties = json_decode($specialties, true, 512, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    $specialties = [$specialties];
                }
            }
            
            if (!is_array($specialties)) {
                $specialties = [$specialties];
            }

            foreach ($specialties as $specialty) {
                if (!isset($data[$specialty])) {
                    $data[$specialty] = 0;
                }
                $data[$specialty] += $row['count'];
            }
        }

        return $data;
    }

    private function getMonthlyIncomeTrend(EntityManagerInterface $em): array
    {
        $conn = $em->getConnection();
        $sql = "SELECT 
                    YEAR(p.created_at) as year, 
                    MONTH(p.created_at) as month, 
                    SUM(p.total_amount) as total 
                FROM payment p 
                WHERE p.payment_status = :status 
                GROUP BY YEAR(p.created_at), MONTH(p.created_at)
                ORDER BY year ASC, month ASC";
        
        try {
            // Méthode moderne (DBAL 2.11+)
            if (method_exists($conn, 'executeQuery')) {
                $result = $conn->executeQuery($sql, ['status' => 'completed'])->fetchAllAssociative();
            } 
            // Méthode ancienne
            else {
                $stmt = $conn->prepare($sql);
                $stmt->execute(['status' => 'completed']);
                $result = $stmt->fetchAll();
            }

            $data = [];
            foreach ($result as $row) {
                $month = str_pad($row['month'], 2, '0', STR_PAD_LEFT);
                $date = \DateTime::createFromFormat('!m', $month)->format('M') . ' ' . $row['year'];
                $data[$date] = (float) $row['total'];
            }

            return $data;

        } catch (\Exception $e) {
            $this->logger->error('Erreur dans getMonthlyIncomeTrend: ' . $e->getMessage());
            return [];
        }
    }
}