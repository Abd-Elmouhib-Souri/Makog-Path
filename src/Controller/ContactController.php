<?php 
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request): Response
    {
        // Create the contact form
        $form = $this->createFormBuilder()
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'required' => true,
                'attr' => ['placeholder' => 'Votre nom'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'required' => true,
                'attr' => ['placeholder' => 'votre@email.com'],
            ])
            ->add('sujet', TextType::class, [
                'label' => 'Sujet',
                'required' => true,
                'attr' => ['placeholder' => 'Sujet de votre message'],
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Message',
                'required' => true,
                'attr' => ['placeholder' => 'Votre message'],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Envoyer',
                'attr' => ['class' => 'btn-primary'], // Match the template styling
            ])
            ->getForm();

        // Handle form submission
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Process the form data (e.g., send an email)
            $data = $form->getData();
            // Add your logic here (e.g., send an email using Symfony Mailer)

            // Add a flash message
            $this->addFlash('success', 'Votre message a été envoyé avec succès !');

            // Redirect to the same page to clear the form
            return $this->redirectToRoute('app_contact');
        }

        // Render the template with the form
        return $this->render('contact/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
