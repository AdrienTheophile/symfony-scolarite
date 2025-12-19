<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ClubController extends AbstractController
{
    #[Route('/club', name: 'app_club')]
    public function index(): Response
    {
        return $this->render('club/index.html.twig', [
            'club' => 'Club Sportif',
        ]);
    }

    #[Route('/testparam/{id}/{nom}', name: 'app_testparam', requirements: ['id' => '[0-9]{2,6}', 'nom' => '[a-zA-Z ]{3,26}'])]
    public function testparam( int $id, string $nom): Response
    {
        return $this->render('club/testparam.html.twig', [
            'id' => $id, 
            'nom' => $nom
        ]); 
    }

    #[Route('/bissextile/{annee}', name: 'app_bissextile')]
    public function bissextile( int $annee): Response
    {
        // Calcul pour affichage uniquement
        $date = $annee + 2025;

        $bissextile = false ;

        if ($date % 400 == 0) {
            $bissextile = true;
        } elseif ($date % 100 == 0) {
            $bissextile = false;
        } elseif ($date % 4 == 0) {
            $bissextile = true;
        }


        return $this->render('club/bissextile.html.twig', [
            'annee' => $annee, 'date' => $date, 'bissextile' => $bissextile
        ]);
    }
}
 