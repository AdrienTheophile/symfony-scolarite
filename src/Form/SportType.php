<?php

namespace App\Form;

use App\Entity\Famille;
use App\Entity\Sport;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SportType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['required' => true, 'label' => 'Nom'])
            ->add('logo', UrlType::class, ['required' => true, 'label' => 'Logo (URL)'])
            ->add('description', TextType::class, ['required' => true, 'label' => 'Description'])
            ->add('createdAt', DateTimeType::class, [
                'label' => 'Date de création',
                'widget' => 'single_text',
                'required' => true,
                'data' => new \DateTimeImmutable()
            ])
            ->add('famille', EntityType::class, [
                'class' => Famille::class,
                'choice_label' => 'nom',
                'required' => true,
                'label' => 'Famille de Sport',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Sport::class,
        ]);
    }
}
