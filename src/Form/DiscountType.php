<?php

namespace App\Form;

use App\Enum\DiscountCategory;
use App\Entity\Discount;
use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class DiscountType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'choices' => DiscountCategory::cases(),
                'choice_label' => fn(DiscountCategory $type) => ucfirst(strtolower($type->name)),
                'choice_value' => fn(?DiscountCategory $type) => $type?->value,
                'placeholder' => 'Select a type',
                'required' => true,
            ])
            ->add('value')
            ->add('description')
            ->add('products', EntityType::class, [
                'class' => Product::class,
                'choice_label' => 'name',
                'multiple' => true,
                'expanded' => true,
                'by_reference' => false,
                'query_builder' => function (ProductRepository $pr) use ($options) {
                    if ($options['onlyAvailableProducts']) {
                        return $pr->createQueryBuilder('p')
                            ->where('p.discount IS NULL');
                    }
                    return $pr->createQueryBuilder('p');
                },
                'label' => 'Select Products Available for Discount',
            ])
            ->add('startsAt', null, [
                'widget' => 'single_text',
            ])
            ->add('expiresAt', null, [
                'widget' => 'single_text',
            ])
            ->add('isActive')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Discount::class,
            'onlyAvailableProducts' => false,
        ]);
    }
}
