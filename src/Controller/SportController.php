<?php

namespace App\Controller;

use App\Entity\Sport;
use App\Form\SportType;
use App\Repository\SportRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Cocur\Slugify\Slugify;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sport')]
final class SportController extends AbstractController
{
    #[Route('', name: 'app_sport_index', methods: ['GET'])]
    public function index(SportRepository $sportRepo): Response
    {
        $sports = $sportRepo->findAll();

        // On appelle la vue en lui envoyant la variable 'sports'
        return $this->render('sport/index.html.twig', [
            'sports' => $sports,
        ]);
    }

    #[Route('/{id}', name: 'app_sport_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id, SportRepository $sportRepo): Response
    {
        $sport = $sportRepo->find($id);
       
        // On appelle la vue en lui envoyant la variable 'sport'
        return $this->render('sport/show.html.twig', [
            'sport' => $sport,
        ]);
    }

    #[Route('/new', name: 'app_sport_new', methods: ['GET', 'POST'])]
    public function new(Request $req, EntityManagerInterface $entitym): Response
    {
        $sport = new Sport();

        // On associe le formulaire créé à l'objet $sport
        $form = $this->createForm(SportType::class, $sport);
        //récupération des données du formulaire
        $form->handleRequest($req);

        //if formulaire soumis et valide
        if($form->isSubmitted() && $form->isValid()) {
            //on génère le slug
            $slugify = new Slugify();
            
            $slug = $slugify->slugify($sport->getDescription()); 
            $sport->setSlug($slug);

            $entitym->persist($sport);
            $entitym->flush();

            //On affiche le flashbag
            $this->addFlash('success', 'Le sport '. $sport->getNom() .' a été ajouté avec succès !');

            //on redirige l'utilisateur
            return $this->redirectToRoute('app_sport_index', [], Response::HTTP_SEE_OTHER);
        }

        // On appelle la vue en lui envoyant la variable 'sport'
        return $this->render('sport/new.html.twig', [
            'sport' => $sport,
            'form' => $form->createView(),
        ], new Response(null, $form->isSubmitted() ? 422 : 200));
    }

    #[Route('/{id}/edit', name: 'app_sport_edit', methods: ['GET', 'POST'])]
    public function edit(Request $req, EntityManagerInterface $entitym, Sport $sport): Response
    {
        // On associe le formulaire créé à l'objet $sport
        $form = $this->createForm(SportType::class, $sport);
        //récupération des données du formulaire
        $form->handleRequest($req);

        if($form->isSubmitted() && $form->isValid()) {
            $entitym->flush();

            //On affiche le flashbag
            $this->addFlash('success', 'Le sport '. $sport->getNom() .' a été modifié avec succès !');

            //on redirige l'utilisateur
            return $this->redirectToRoute('app_sport_show', ['id'=> $sport->getId()], Response::HTTP_SEE_OTHER);
        }

        // On appelle la vue en lui envoyant la variable 'sport'
        return $this->render('sport/edit.html.twig', [
            'sport' => $sport,
            'form' => $form->createView(),
        ], new Response(null, $form->isSubmitted() ? 422 : 200));    
    }

    #[Route('/{id}/delete', name: 'app_sport_delete')]
    public function delete(Sport $sport, EntityManagerInterface $entitym): Response
    {
        $entitym->remove($sport);
        $entitym->flush();
        //On affiche le flashbag
        $this->addFlash('success', 'Le sport '. $sport->getNom() .' a été supprimé avec succès !');
        return $this->redirectToRoute('app_sport_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/slug/{slug}', name: 'app_sport_slug', methods: ['GET'])]
    public function slug(string $slug, SportRepository $sportRepo): Response
    {
        // permet la recherche d'un sport grâce à son slug
        $sport = $sportRepo->findOneBySlug($slug);
       
        // On appelle la vue en lui envoyant la variable 'sport'
        return $this->render('sport/show.html.twig', [
            'sport' => $sport,
        ]);
    }
}