<?php

namespace App\Form;

use App\Entity\EquipeDirigeante;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EquipeDirigeanteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomComplet', TextType::class, [
                'label' => 'Nom Complet',
                'attr' => ['class' => 'form-control']
            ])
            ->add('role', ChoiceType::class, [
                'label' => 'Rôle/Fonction',
                'choices' => [
                    'Pasteur Principal' => 'Pasteur Principal',
                    'Pasteur Adjoint' => 'Pasteur Adjoint',
                    'Ancien' => 'Ancien',
                    'Diacre' => 'Diacre',
                    'Diaconesse' => 'Diaconesse',
                    'Secrétaire' => 'Secrétaire',
                    'Trésorier' => 'Trésorier',
                    'Responsable Jeunesse' => 'Responsable Jeunesse',
                    'Responsable Chorale' => 'Responsable Chorale',
                    'Responsable Évangélisation' => 'Responsable Évangélisation',
                    'Autre' => 'Autre',
                ],
                'attr' => ['class' => 'form-control']
            ])
            ->add('telephone', IntegerType::class, [
                'label' => 'Téléphone',
                'attr' => ['class' => 'form-control']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 4
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EquipeDirigeante::class,
        ]);
    }
}