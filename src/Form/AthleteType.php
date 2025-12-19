<?php

namespace App\Form;

use App\Entity\Athlete;
use App\Entity\Profil;
use App\Entity\Sport;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class AthleteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['required' => true, 'label' => 'Nom'])
            ->add('prenom')
            ->add('dtn', DateTimeType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
                'required' => true,
                'data' => new \DateTimeImmutable()
            ])
            ->add('sexe')
            ->add('email')
            ->add('tph', TextType::class, ['label' => 'Téléphone'])
            ->add('createdAt', DateTimeType::class, [
                'label' => 'Date de création',
                'widget' => 'single_text',
                'required' => true,
                'data' => new \DateTimeImmutable()
            ])
            ->add('nationalite')
            ->add('sports', EntityType::class, [
                'class' => Sport::class,
                'choice_label' => 'nom',
                'multiple' => true,
                'label' => 'Sports pratiqués'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Athlete::class,
        ]);
    }
}
