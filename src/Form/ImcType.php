<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ImcType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('taille', NumberType::class, [
                'label' => 'Taille (en cm)',
                'attr' => ['min' => 0,'max' => 2.5, 'step' => 'any']
            ])
            ->add('poids', NumberType::class, [
                'label' => 'Poids (en kg)',
                'attr' => ['min' => 0,'max'=>200, 'step' => 'any']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([]);
}
}