<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Routing\Annotation\Route;

class ImcController extends AbstractController
{
    #[Route('/imc', name: 'app_imc')] // Changed from 'imc_index' to 'app_imc'
    public function index(Request $request): Response
    {
        // Default values for IMC and feedback
        $imc = null;
        $feedback = null;

        // Create the form for IMC calculation
        $form = $this->createFormBuilder()
            ->add('poids', NumberType::class, [
                'label' => 'Poids (en kg)',
                'required' => true,
                'attr' => ['placeholder' => '75'],
            ])
            ->add('taille', NumberType::class, [
                'label' => 'Taille (en m)',
                'required' => true,
                'attr' => ['placeholder' => '1.84'],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Calculer',
            ])
            ->getForm();

        // Handle form submission
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Get form data
            $data = $form->getData();
            $poids = $data['poids'];
            $taille = $data['taille'];

            // Calculate IMC (BMI = weight / height^2)
            if ($taille > 0) { // Prevent division by zero
                $imc = $poids / ($taille * $taille);
                $imc = round($imc, 1); // Round to 1 decimal place

                // Provide feedback based on IMC value
                if ($imc < 18.5) {
                    $feedback = "Vous êtes en sous-poids. Consultez un professionnel pour des conseils.";
                } elseif ($imc >= 18.5 && $imc < 25) {
                    $feedback = "Votre poids est normal. Continuez à maintenir un mode de vie sain !";
                } elseif ($imc >= 25 && $imc < 30) {
                    $feedback = "Vous êtes en surpoids. Envisagez des ajustements dans votre alimentation ou activité physique.";
                } else {
                    $feedback = "Vous êtes en obésité. Il est recommandé de consulter un médecin.";
                }
            } else {
                $feedback = "Erreur : la taille doit être supérieure à 0.";
            }
        }

        // Render the template with the form, IMC, and feedback
        return $this->render('imc/index.html.twig', [
            'form' => $form->createView(),
            'imc' => $imc,
            'feedback' => $feedback,
   ]);
}
}