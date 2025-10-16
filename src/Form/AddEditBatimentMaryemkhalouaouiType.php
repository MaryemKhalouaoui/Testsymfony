<?php

namespace App\Form;

use App\Entity\BatimentMaryemkhalouaoui;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AddEditBatimentMaryemkhalouaouiType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('nbEtage')
            ->add('dateConstruction', DateType::class, [
                'widget' => 'single_text'
            ])
            ->add('disponible')
            ->add('submit', SubmitType::class, ['label' => 'Enregistrer']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => BatimentMaryemkhalouaoui::class,
        ]);
    }
}
