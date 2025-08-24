<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Validator\Constraints\Range;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('message', TextareaType::class, [
                'label' => 'Review',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Leave a review right here ... ',
                ]
            ])
            ->add('rating', ChoiceType::class, [
                'label' => 'Rating',
                'required' => true,
                'choices' => [
                    '⭐️' => 1,
                    '⭐️⭐️' => 2,
                    '⭐️⭐️⭐️' => 3,
                    '⭐️⭐️⭐️⭐️' => 4,
                    '⭐️⭐️⭐️⭐️⭐️' => 5,
                ],
                'placeholder' => 'Choose a rating',
                'expanded' => true,
                'multiple' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}
