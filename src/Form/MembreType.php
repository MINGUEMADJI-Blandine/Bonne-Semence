<?php

namespace App\Form;

use App\Entity\Membre;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MembreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomComplet', TextType::class, [
                'label' => 'Nom Complet',
                'attr' => ['class' => 'form-control']
            ])
            ->add('telephone', IntegerType::class, [
                'label' => 'Téléphone',
                'attr' => ['class' => 'form-control']
            ])
            ->add('dateNaissance', DateType::class, [
                'label' => 'Date de Naissance',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control']
            ])
            ->add('lieuNaissance', TextType::class, [
                'label' => 'Lieu de Naissance',
                'attr' => ['class' => 'form-control']
            ])
            ->add('nomPere', TextType::class, [
                'label' => 'Nom du Père',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ])
            ->add('nomMere', TextType::class, [
                'label' => 'Nom de la Mère',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ])
            ->add('dateAdhesion', DateType::class, [
                'label' => 'Date d\'Adhésion',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control']
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Membre actif' => 'Membre actif',
                    'Membre en formation' => 'Membre en formation',
                    'Visiteur' => 'Visiteur',
                    'Inactif' => 'Inactif',
                ],
                'attr' => ['class' => 'form-control']
            ])
            ->add('fonction', TextType::class, [
                'label' => 'Fonction',
                'attr' => ['class' => 'form-control']
            ])
            ->add('dateConversion', DateType::class, [
                'label' => 'Date de Conversion',
                'widget' => 'single_text',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ])
            ->add('lieuConversion', TextType::class, [
                'label' => 'Lieu de Conversion',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ])
            ->add('dateBapteme', DateType::class, [
                'label' => 'Date de Baptême',
                'widget' => 'single_text',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ])
            ->add('lieuBapteme', TextType::class, [
                'label' => 'Lieu de Baptême',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Membre::class,
        ]);
    }
}