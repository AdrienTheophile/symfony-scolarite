<?php

namespace App\DataFixtures;

use App\Entity\Diplome;
use App\Entity\Etudiant;
use App\Entity\Promotion;
use Cocur\Slugify\Slugify;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $slugify = new Slugify();

        // création promos
        $promotions = [];
        $startYear = 2020;

        for ($i = 0; $i < 5; $i++) {
            $promo = new Promotion();
            $anneeDebut = $startYear + $i;
            $anneeFin = $anneeDebut + 1;
            $promo->setPromo("$anneeDebut-$anneeFin");

            $manager->persist($promo);
            $promotions[] = $promo; // On stocke pour donner aux étudiants
        }

        // Création diplomes
        $diplomes = [];
        $niveaux = ['BAC', 'BAC+2', 'BAC+3', 'Master', 'Doctorat'];

        for ($i = 0; $i < 10; $i++) {
            $diplome = new Diplome();

            $titre = $faker->sentence(2);
            if (strlen($titre) > 25) {
                $titre = substr($titre, 0, 25);
            }
            $diplome->setTitre($titre);

            // slug basé sur le titre
            $diplome->setSlug($slugify->slugify($titre));

            $diplome->setNiveau($faker->randomElement($niveaux));
            
            // image Picsum
            $randomSize = $faker->numberBetween(100, 300);
            $diplome->setPhoto("https://picsum.photos/{$randomSize}");

            $manager->persist($diplome);
            $diplomes[] = $diplome; // On stocke pour donner aux étudiants
        }


        // Création des étudiants 

        for ($i = 0; $i < 50; $i++) {
            $etudiant = new Etudiant();
            $etudiant->setNom($faker->lastName())
                     ->setPrenom($faker->firstName())
                     ->setEmail($faker->email())
                     ->setSexe($faker->randomElement(['M', 'F']))
                     ->setNationalite('FR')
                     ->setTph($faker->phoneNumber());

            // On génère une date de naissance comprise entre "il y a 35 ans" et "il y a 16 ans"
            $dateNaissance = $faker->dateTimeBetween('-35 years', '-16 years');
            $etudiant->setDateNaissance($dateNaissance); 

            // Image Picsum
            $randomSize = $faker->numberBetween(100, 300);
            $etudiant->setPhoto("https://picsum.photos/{$randomSize}");

            $etudiant->setCreatedAt(new \DateTimeImmutable());

            // Relation ManyToOne : Un étudiant a 1 Promotion
            $etudiant->setPromotion($promotions[array_rand($promotions)]);

            // Relation ManyToMany : Un étudiant a des diplômes (0, 1 ou 2 au hasard)
            $nbDiplomes = $faker->numberBetween(0, 2);
            
            // prendre X éléments aléatoires
            $randomDiplomes = $faker->randomElements($diplomes, $nbDiplomes);
            
            foreach ($randomDiplomes as $diplome) {
                $etudiant->addDiplome($diplome);
            }

            $manager->persist($etudiant);
        }

        // Enregistrement en base
        $manager->flush();
    }
}