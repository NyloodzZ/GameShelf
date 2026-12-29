<?php

namespace App\Form;

use App\Entity\Exemplaire;
use App\Entity\Jeu;
use App\Enum\EtatExemplaire;
use App\Enum\StatutExemplaire;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExemplaireType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('jeu', EntityType::class, [
                'class' => Jeu::class,
                'choice_label' => 'titre',
                'placeholder' => 'Choisir un jeu',
            ])
            ->add('etat', EnumType::class, [
                'class' => EtatExemplaire::class,
                'choice_label' => fn (EtatExemplaire $etat) => $etat->getLabel(),
                'label' => 'État',
            ])
            ->add('statut', EnumType::class, [
                'class' => StatutExemplaire::class,
                'choice_label' => fn (StatutExemplaire $statut) => $statut->getLabel(),
            ])
            ->add('prix', MoneyType::class)
            ->add('dateEntree', DateType::class, [
                'label' => 'Date d’entrée en stock',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('remarque')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Exemplaire::class,
        ]);
    }
}
