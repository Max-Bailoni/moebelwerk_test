<?php

namespace App\Form;

use App\Entity\Flag;
use App\Entity\FlagType as FlagTypeEntity;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FlagUserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('flagType', EntityType::class, [
                'class' => FlagTypeEntity::class,
                'choice_label' => 'name', // adjust if your FlagType entity uses a different field
                'label' => 'Ban Type',
            ])
            ->add('reason', TextareaType::class, [
                'label' => 'Reason',
            ])
            ->add('expiresAt', DateTimeType::class, [
                'label' => 'Expires At',
                'widget' => 'single_text',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Flag::class,
        ]);
    }
}
