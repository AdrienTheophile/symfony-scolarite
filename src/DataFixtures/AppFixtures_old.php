<?php

namespace App\DataFixtures;

use App\Entity\Athlete;
use App\Entity\Famille;
use App\Entity\Profil;
use App\Entity\Sport;
use Cocur\Slugify\Slugify;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures_old extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Initialisation de Faker en fr
        $faker = Factory::create('fr_FR');
        $slugify = new Slugify();

        // création des 10 familles
        $familles = [];
        for ($i = 0; $i < 10; $i++) {
            $famille = new Famille();
            $famille->setNom($faker->word());

            $manager->persist($famille);
            $familles[] = $famille; // On stocke pour réutiliser plus tard
        }

        // création des 50 Sports
        $sports = [];
        for ($i = 0; $i < 50; $i++) {
            $sport = new Sport();
            $sport->setNom($faker->word());

            //on récupère la description
            $description = $faker->sentence(10);
            $sport->setDescription($description);

            // On génère le slug à partir de cette variable description
            $sport->setSlug($slugify->slugify($description));

            // URL aléatoire Picsum entre 100 et 300 px 
            $randomSize = $faker->numberBetween(100, 300);
            $sport->setLogo("https://picsum.photos/{$randomSize}");
            $sport->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-2 years', 'now')));
            
            // Affecter à une famille tirée au sort 
            $sport->setFamille($familles[array_rand($familles)]);

            $manager->persist($sport);
            $sports[] = $sport; // On stocke pour les athlètes
        }

        // création des 30 Athlètes et des Profils
        for ($i = 0; $i < 30; $i++) {
            $athlete = new Athlete();
            $athlete->setNom($faker->lastName())
                    ->setPrenom($faker->firstName())
                    ->setDtn($faker->dateTimeBetween('-40 years', '-18 years'))
                    ->setSexe($faker->randomElement(['M', 'F']))
                    ->setEmail($faker->email())
                    ->setTph($faker->phoneNumber())
                    ->setNationalite($faker->countryCode())
                    ->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-1 year', 'now')))
                    ->setUpdatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-6 months', 'now')));

            // Affecter 2 sports à chaque athlète (ManyToMany)
            // On prend 2 clés aléatoires distinctes dans le tableau $sports
            $randomSportKeys = array_rand($sports, 2);
            $athlete->addSport($sports[$randomSportKeys[0]]); 
            $athlete->addSport($sports[$randomSportKeys[1]]);

            // Affecter un profil à un athlète sur deux (OneToOne)
            // L'opérateur modulo (%) permet de le faire une fois sur deux (quand $i est pair)
            if ($i % 2 === 0) {
                $profil = new Profil();
                $profil->setDescription($faker->paragraph())
                       ->setCompteInstagram($faker->userName())
                       ->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-1 year', 'now')))
                       ->setUpdatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-6 months', 'now')));
                
                // Image aléatoire Picsum
                $randomSize = $faker->numberBetween(100, 300);
                $profil->setImage("https://picsum.photos/{$randomSize}");

                $manager->persist($profil);
                
                // On lie le profil à l'athlète
                $athlete->setProfil($profil);
            }

            $manager->persist($athlete);
        }

        // Enregistrement final en base de données
        $manager->flush();
    }
}