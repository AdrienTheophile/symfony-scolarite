<?php

namespace App\Form;

use App\Entity\Diplome;
use App\Entity\Etudiant;
use App\Entity\Promotion;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class EtudiantType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['required' => true, 'label' => 'Nom'])
            ->add('prenom')
            ->add('dateNaissance', DateTimeType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
                'required' => true,
                'data' => new \DateTimeImmutable()
            ])
            ->add('lieuNaissance')
            ->add('sexe')
            ->add('email')
            ->add('tph', TextType::class, ['label' => 'Téléphone'])
            ->add('nationalite')
            ->add('photo')
            ->add('createdAt', DateTimeType::class, [
                'label' => 'Date de création',
                'widget' => 'single_text',
                'required' => false,
                'data' => new \DateTimeImmutable()
            ])
            ->add('promotion', EntityType::class, [
                'class' => Promotion::class,
                'choice_label' => 'promo',
                'label' => 'Promotion'
            ])
            ->add('diplomes', EntityType::class, [
                'class' => Diplome::class,
                'choice_label' => 'titre',
                'multiple' => true,
                'label' => 'Diplômes obtenus',
                'required' => false
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Etudiant::class,
        ]);
    }
}
