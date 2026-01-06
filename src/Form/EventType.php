<?php

namespace App\Form;

use App\Entity\Event;
use App\Entity\Category;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\Url;

use Symfony\Component\Form\Extension\Core\Type\UrlType;
class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $inputClass = 'appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm 
               focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm';
$labelClass = 'block text-sm font-medium text-gray-700';

$builder
    ->add('title', null, [
        'label' => 'Event Title',
        'attr' => [
            'class' => $inputClass,
            'placeholder' => 'Enter event title'
        ],
        'label_attr' => ['class' => $labelClass],
    ])
    ->add('date', null, [
        'label' => 'Event Date',
        'attr' => [
            'class' => $inputClass,
            'type' => 'date' // HTML5 date picker
        ],
        'label_attr' => ['class' => $labelClass],
    ])
    ->add('description', null, [
        'label' => 'Description',
        'attr' => [
            'class' => $inputClass,
            'placeholder' => 'Describe your event',
            'rows' => 4 // if rendered as textarea
        ],
        'label_attr' => ['class' => $labelClass],
    ])
    ->add('category', EntityType::class, [
        'class' => Category::class,
        'choice_label' => 'name', // better than 'id'
        'label' => 'Category',
        'placeholder' => 'Select a category',
        'attr' => [
            'class' => $inputClass
        ],
        'label_attr' => ['class' => $labelClass],
    ])
    


    ->add('image', UrlType::class, [
        'label' => 'Image URL',
        'required' => false,
        'attr' => [
             'class' => $inputClass,
              'placeholder' => 'https://example.com/image.jpg',
        ],
        'label_attr' => ['class' => $labelClass],
    ]);

    
    ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
        ]);
    }
}