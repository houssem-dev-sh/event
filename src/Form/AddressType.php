<?php

namespace App\Form;

use App\Entity\Address;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AddressType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
       $builder
    ->add('street', null, [
        'label' => 'Street Address',
        'attr' => [
            'placeholder' => '123 Main St',
            'class' => 'appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm 
                        focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm'
        ],
        'label_attr' => [
            'class' => 'block text-sm font-medium text-gray-700'
        ],
    ])
    ->add('city', null, [
        'label' => 'City',
        'attr' => [
            'placeholder' => 'New York',
            'class' => 'appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm 
                        focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm'
        ],
        'label_attr' => [
            'class' => 'block text-sm font-medium text-gray-700'
        ],
    ])
    ->add('state', null, [
        'label' => 'State / Province',
        'attr' => [
            'placeholder' => 'California',
            'class' => 'appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm 
                        focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm'
        ],
        'label_attr' => [
            'class' => 'block text-sm font-medium text-gray-700'
        ],
    ])
    ->add('zipcode', null, [
        'label' => 'ZIP / Postal Code',
        'attr' => [
            'placeholder' => '90210',
            'class' => 'appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm 
                        focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm'
        ],
        'label_attr' => [
            'class' => 'block text-sm font-medium text-gray-700'
        ],
    ])
    ->add('country', null, [
        'label' => 'Country',
        'attr' => [
            'placeholder' => 'United States',
            'class' => 'appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm 
                        focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm'
        ],
        'label_attr' => [
            'class' => 'block text-sm font-medium text-gray-700'
        ],
    ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Address::class,
        ]);
    }
}
