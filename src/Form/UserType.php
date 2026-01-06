<?php

namespace App\Form;

use App\Entity\Role;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
       $inputClass = 'appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
               focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm';
$labelClass = 'block text-sm font-medium text-gray-700';

$builder
    ->add('email', null, [
        'label' => 'Email',
        'attr' => [
            'placeholder' => 'Enter email address',
            'class' => $inputClass,
            'autocomplete' => 'email',
        ],
        'label_attr' => ['class' => $labelClass],
    ])
    ->add('password', null, [
        'label' => 'Password',
        'attr' => [
            'placeholder' => 'Enter password',
            'class' => $inputClass,
            'autocomplete' => 'new-password',
        ],
        'label_attr' => ['class' => $labelClass],
    ])
    ->add('role', EntityType::class, [
        'class' => Role::class,
        'choice_label' => 'name', // show role name, not ID
        'label' => 'Role',
        'placeholder' => 'Select a role',
        'attr' => ['class' => $inputClass],
        'label_attr' => ['class' => $labelClass],
    ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
