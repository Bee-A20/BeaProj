<?php

namespace App\Form;

use App\Entity\OrderProduct;
use App\Entity\Product;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OrderProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('product', EntityType::class, [
               'class' => Product::class,
               'choice_label' => function ($product) {
        return $product->getName() . ' — ₱' . $product->getPrice();
                 },
              'label' => 'Product',
              'placeholder' => 'Select a product', 
              'attr' => [
              'class' => 'form-select'
               ],
            ])

            ->add('quantity', IntegerType::class, [
                'label' => 'Quantity',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => OrderProduct::class,
        ]);
    }
}
