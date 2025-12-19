<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TestTwigController extends AbstractController
{
    #[Route('/testtwig', name: 'app_test_twig')]
    public function index(): Response {

        $users = [];

        $user = ['nom' => 'Adrien', 'age' => 20, 'image' => 'https://picsum.photos/200?image='. rand(1, 200), 'date' => date('1958-05-10')];
        $users[] = $user ;
        $user = ['nom' => 'Yassir', 'age' => 10, 'image' => 'https://picsum.photos/200?image='. rand(1, 200), 'date' => date('2012-12-14')];
        $users[] = $user ;
        $user = ['nom' => 'Alex', 'age' => 6, 'image' => 'https://picsum.photos/200?image='. rand(1, 200), 'date' => date('2004-02-21')];
        $users[] = $user ;
        $user = ['nom' => 'Alexian', 'age' => 16, 'image' => 'https://picsum.photos/200?image='. rand(1, 200), 'date' => date('1999-09-07')];
        $users[] = $user ;
        $user = ['nom' => 'Hugo', 'age' => 48, 'image' => 'https://picsum.photos/200?image='. rand(1, 200), 'date' => date('2015-06-19')];
        $users[] = $user ;
        $user = ['nom' => 'Adrian', 'age' => 24, 'image' => 'https://picsum.photos/200?image='. rand(1, 200), 'date' => date('2024-01-05')];
        $users[] = $user ;

        return $this->render('club/testtwig.html.twig', [
            'titre' => 'page accueil', 'users' => $users
            //on passe un tableau d'utilisateurs
        ]);
    }
}
