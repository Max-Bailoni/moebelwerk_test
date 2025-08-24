<?php

namespace App\Form;

use App\Enum\ProductColor;
use App\Entity\Category;
use App\Entity\Discount;
use App\Entity\Material;
use App\Entity\Product;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('color', ChoiceType::class, [
                'choices' => ProductColor::cases(),
                'choice_label' => fn(ProductColor $color) => ucfirst(strtolower($color->name)),
                'choice_value' => fn(?ProductColor $color) => $color?->value,
                'placeholder' => 'Select a color',
                'required' => true,
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'placeholder' => 'Choose a category',
                'required' => true,
            ])
            ->add('material', EntityType::class, [
                'class' => Material::class,
                'choice_label' => 'name',
                'placeholder' => 'Choose a material',
                'required' => true,
            ])
            ->add('imageFile', VichImageType::class, [
                'label' => 'Product Image',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'Delete current image?',
                'download_uri' => false,
                'image_uri' => false,
            ])
            ->add('description')
            ->add('price')
            ->add('stock')
            ->add('width')
            ->add('depth')
            ->add('height')
            ->add('available', ChoiceType::class, [
                'choices' => [
                    'Available' => true,
                    'Not Available' => false,
                ],
                'placeholder' => 'Choose availability',
                'required' => true,
            ])

            ->add('discount', EntityType::class, [
                'class' => Discount::class,
                'choice_label' => 'description',
                'placeholder' => 'No discount',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
        ]);
    }
}
