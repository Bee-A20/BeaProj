<?php

namespace App\Form;

use App\Entity\Customer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CustomerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('email')
           ->add('phone', null, [
    'attr' => [
        'value' => '09',            // pre-filled starting value
        'pattern' => '[0-9]*',      // only allow digits
        'inputmode' => 'numeric',   // mobile keyboard shows numbers
        'maxlength' => 11,          // limit to 11 digits (Philippine mobile)
        'oninput' => "this.value = this.value.replace(/[^0-9]/g, '')", // removes non-digits
    ],
    'label' => 'Phone Number',
])

            ->add('address')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Customer::class,
        ]);
    }
}
