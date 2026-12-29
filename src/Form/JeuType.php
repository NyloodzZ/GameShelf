<?php

namespace App\Form;

use App\Entity\Editeur;
use App\Entity\Jeu;
use App\Entity\Studio;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class JeuType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre')
            ->add('plateforme')
            ->add('ean', null, ['label' => 'Code EAN'])
            // TextType imposé : UrlType ajouterait « http:// » devant la saisie avant la validation
            ->add('jaquette', TextType::class, ['label' => 'Adresse de la jaquette'])
            ->add('dateSortie', DateType::class, [
                'label' => 'Date de sortie',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('resume', null, ['label' => 'Résumé'])
            ->add('dureeVie', null, ['label' => 'Durée de vie (heures)'])
            ->add('editeur', EntityType::class, [
                'class' => Editeur::class,
                'choice_label' => 'nom',
                'label' => 'Éditeur',
                // Évite que le premier éditeur soit choisi sans qu'on s'en aperçoive
                'placeholder' => 'Choisir un éditeur',
            ])
            ->add('studios', EntityType::class, [
                'class' => Studio::class,
                'choice_label' => 'nom',
                'multiple' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Jeu::class,
        ]);
    }
}
