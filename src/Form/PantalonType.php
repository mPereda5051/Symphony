<?php

namespace App\Form;

use App\Entity\Marca;
use App\Entity\Pantalon;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PantalonType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('talla')
            ->add('precio')
            ->add('color')
            ->add('marca', EntityType::class, [
                'class' => Marca::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Pantalon::class,
        ]);
    }
}
