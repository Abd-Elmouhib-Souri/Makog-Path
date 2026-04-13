<?php

namespace App\Form;

use App\Entity\Professional;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom complet avec titre (Dr., Prof., etc.)',
                'attr' => ['placeholder' => 'Ex: Dr. Sarah Dupont']
            ])
            ->add('photoFilename', FileType::class, [
                'label' => 'Photo de profil',
                'required' => false,
                'mapped' => false
            ])
            ->add('specialties', CollectionType::class, [
                'entry_type' => TextType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'prototype' => true,
                'label' => 'Spécialités',
                'entry_options' => [
                    'label' => false,
                    'attr' => ['placeholder' => 'Ajouter une spécialité']
                ]
            ])
            ->add('education', CollectionType::class, [
                'entry_type' => TextareaType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'prototype' => true,
                'label' => 'Formation académique',
                'entry_options' => [
                    'label' => false,
                    'attr' => ['placeholder' => "Ex: Licence en Psychologie, Université de Tunis, 2000"]
                ]
            ])
            ->add('experience', CollectionType::class, [
                'entry_type' => TextareaType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'prototype' => true,
                'label' => 'Expérience professionnelle',
                'entry_options' => [
                    'label' => false,
                    'attr' => ['placeholder' => 'Ex: Psychologue clinicien en pratique privée, 2018-présent']
                ]
            ])
            ->add('address', TextType::class, [
                'label' => 'Adresse du cabinet',
                'attr' => ['placeholder' => 'Ex: 123 Rue Principale, Bâtiment A, 3ème étage, Bureau 6, Tunis']
            ])
            ->add('inPersonPrice', MoneyType::class, [
                'label' => 'Tarif consultation en présentiel',
                'currency' => 'TND',
                'attr' => ['placeholder' => 'Ex: 70']
            ])
            ->add('phone', TextType::class, [
                'label' => 'Numéro de téléphone',
                'attr' => ['placeholder' => '+216 XX XXX XXX']
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse email',
                'attr' => ['placeholder' => 'Ex: nom@exemple.com']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Professional::class,
            'attr' => ['novalidate' => 'novalidate']
        ]);
    }
}