<?php

namespace App\Form;

use App\Entity\Reservation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ReservationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(message: 'First name is required.'),
                    new Assert\Length(min: 2, max: 60),
                ],
            ])
            ->add('familyName', TextType::class, [
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(message: 'Last name is required.'),
                    new Assert\Length(min: 2, max: 60),
                ],
            ])
            ->add('cin', TextType::class, [
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(message: 'ID number is required.'),
                    new Assert\Length(min: 4, max: 30),
                ],
            ])
            ->add('countryCode', ChoiceType::class, [
                'choices' => [
                    '+216 (TN)' => '+216',
                    '+212 (MA)' => '+212',
                    '+33 (FR)'  => '+33',
                    '+1 (US)'   => '+1',
                    '+44 (UK)'  => '+44',
                ],
                'required' => true,
            ])
            ->add('phone', TextType::class, [
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(message: 'Phone is required.'),
                    new Assert\Length(min: 6, max: 20),
                ],
            ])
            ->add('email', EmailType::class, [
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(message: 'Email is required.'),
                    new Assert\Email(message: 'Invalid email.'),
                ],
            ])
            ->add('serviceName', TextType::class, [
                'required' => false,
            ])

            // ✅ IMPORTANT: note n'existe pas dans l'Entity -> on le met "mapped=false"
            ->add('note', TextareaType::class, [
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Assert\Length(max: 500, maxMessage: 'Max 500 characters.'),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
        ]);
    }
}