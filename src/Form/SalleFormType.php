<?php

namespace App\Form;

use App\Entity\Salle;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SalleFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la salle',
                'attr' => ['maxlength' => 255],
            ])
            ->add('photos', FileType::class, [
                'label' => 'Photos',
                'multiple' => true, // Permet de sélectionner plusieurs fichiers
                'mapped' => false,  // Ne pas lier ce champ directement à l'entité car c'est géré manuellement
                'required' => false, // Rendre ce champ facultatif
                'attr' => [
                    'accept' => 'image/*', // Accepter uniquement les fichiers image
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
            ])
            ->add('capacite', IntegerType::class, [
                'label' => 'Capacité',
            ])
            ->add('caracteristiques', TextareaType::class, [
                'label' => 'Caractéristiques',
            ])
            ->add('prix', NumberType::class, [
                'label' => 'Prix (€)',
                'scale' => 2, // Pour gérer deux décimales
                'attr' => [
                    'min' => 0, // Empêcher des valeurs négatives
                    'step' => 0.01, // Autoriser les centimes
                ],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Active' => 'active',
                    'Inactive' => 'inactive',
                ],
                'expanded' => true, // Afficher les choix comme boutons radio
                'multiple' => false, // Un seul choix possible
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Enregistrer',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Salle::class,
        ]);
    }
}
