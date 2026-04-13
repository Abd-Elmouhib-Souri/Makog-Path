<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Twig\Environment;

class EmailService
{
    private $mailer;
    private $twig;

    public function __construct(MailerInterface $mailer, Environment $twig)
    {
        $this->mailer = $mailer;
        $this->twig = $twig;
    }

    public function sendReservationConfirmationEmail($reservation): void
    {
        $email = (new Email())
            ->from('makogpath@gmail.com')
            ->to($reservation->getEmail())
            ->subject('Confirmation de votre réservation')
            ->html($this->twig->render('emails/reservation_confirmation.html.twig', [
                'reservation' => $reservation,
            ]));

        $this->mailer->send($email);
    }

    public function sendEmail(string $to, string $subject, string $body): void
    {
        $email = (new Email())
            ->from('makogpath@gmail.com')
            ->to($to)
            ->subject($subject)
            ->html($body);

        $this->mailer->send($email);
    }
}