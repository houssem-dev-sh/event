<?php

namespace App\Form;

use App\Entity\Role;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RoleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $inputClass = 'appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
               focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm';
$labelClass = 'block text-sm font-medium text-gray-700';

$builder
    ->add('name', null, [
        'label' => 'Name',
        'attr' => [
            'placeholder' => 'Enter name',
            'class' => $inputClass,
        ],
        'label_attr' => ['class' => $labelClass],
    ])
    ->add('description', null, [
        'label' => 'Description',
        'attr' => [
            'placeholder' => 'Enter description',
            'class' => $inputClass,
            'rows' => 4, // textarea size
        ],
        'label_attr' => ['class' => $labelClass],
    ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Role::class,
        ]);
    }
}
