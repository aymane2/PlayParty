<?php

namespace App\Form;

use App\Entity\Reservation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReservationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de réservation',
                'html5' => true,
            ])
            ->add('startTime', TimeType::class, [
                'widget' => 'single_text',
                'label' => 'Heure de début',
                'html5' => true,
            ])
            ->add('endTime', TimeType::class, [
                'widget' => 'single_text',
                'label' => 'Heure de fin',
                'html5' => true,
            ])
            ->add('capacite', IntegerType::class, [
                'label' => 'Nombre de personnes',
                'attr' => [
                    'min' => 1, // Minimum de personnes
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
        ]);
    }
}
